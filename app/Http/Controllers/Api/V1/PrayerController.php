<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\PrayerParticipation;
use App\Models\PrayerRequest;
use App\Models\Testimony;
use App\Models\User;
use App\Services\ChildSafetyService;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PrayerController extends Controller
{
    private const STATUSES = ['open', 'responded', 'pastoral_follow_up', 'closed'];

    private const PUBLIC_STATUSES = ['open', 'responded', 'pastoral_follow_up'];

    public function index(Request $request, TenantContext $context)
    {
        $churchId = $this->churchId($context);
        $user = $this->user($request);

        $filters = $request->validate([
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
            'scope' => ['sometimes', 'string', Rule::in(['all', 'public', 'mine'])],
            'status' => ['sometimes', 'string', Rule::in(self::STATUSES)],
        ]);

        $scope = $filters['scope'] ?? 'all';
        $perPage = (int) ($filters['per_page'] ?? 15);

        $query = PrayerRequest::forChurch($churchId);

        if (! $this->pastoral($user)) {
            $query->where(function ($inner) use ($user): void {
                $inner->where(function ($public): void {
                    $public->where('is_confidential', false)
                        ->whereIn('status', self::PUBLIC_STATUSES);
                })->orWhere('user_id', $user->id);
            });
        }

        if ($scope === 'mine') {
            $query->where('user_id', $user->id);
        }

        if ($scope === 'public') {
            $query->where('is_confidential', false)
                ->whereIn('status', self::PUBLIC_STATUSES);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $requests = $query->orderByDesc('created_at')->orderByDesc('id')->paginate($perPage)->withQueryString();
        $ids = $requests->pluck('id')->map(fn ($id) => (int) $id)->all();
        $authors = $this->authors($churchId, $requests->pluck('user_id')->all());
        $counts = $this->participationCounts($churchId, $ids);
        $mine = PrayerParticipation::forChurch($churchId)
            ->where('user_id', $user->id)
            ->whereIn('prayer_request_id', $ids)
            ->pluck('prayer_request_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        return response()->json($requests->through(function (PrayerRequest $prayer) use ($authors, $counts, $mine): array {
            $id = (int) $prayer->id;

            return $this->prayerPayload(
                $prayer,
                $authors[(int) $prayer->user_id] ?? null,
                (int) ($counts[$id] ?? 0),
                in_array($id, $mine, true)
            );
        }));
    }

    public function store(Request $request, TenantContext $context, ChildSafetyService $safety)
    {
        $churchId = $this->churchId($context);
        $user = $this->user($request);

        $data = $request->validate([
            'member_id' => ['nullable', 'integer', Rule::exists('members', 'id')->where('church_id', $churchId)],
            'title' => ['required', 'string', 'max:191'],
            'body' => ['required', 'string', 'max:20000'],
            'is_public' => ['nullable', 'boolean'],
            'pastoral_follow_up' => ['nullable', 'boolean'],
        ]);

        $member = $this->resolveMember($churchId, $user, $data['member_id'] ?? null);
        if ($member) {
            $safety->assertCanCommunicate($member, 'pastoral_care');
        }

        $isPublic = (bool) ($data['is_public'] ?? false);
        $followUp = (bool) ($data['pastoral_follow_up'] ?? false);

        $prayer = PrayerRequest::create([
            'church_id' => $churchId,
            'member_id' => $member ? $member->id : null,
            'user_id' => $user->id,
            'title' => $data['title'],
            'body' => $data['body'],
            'is_confidential' => ! $isPublic,
            'status' => $followUp ? 'pastoral_follow_up' : 'open',
        ]);

        return response()->json([
            'message' => 'Prayer request submitted.',
            'request' => $this->prayerPayload($prayer, $this->authorSummary($user), 0, false),
        ], 201);
    }

    public function participate(Request $request, TenantContext $context, int $prayer)
    {
        $churchId = $this->churchId($context);
        $user = $this->user($request);
        $record = $this->visiblePrayer($churchId, $prayer, $user);

        abort_if($record->status === 'closed', 422, 'This prayer request is closed.');

        $result = DB::transaction(function () use ($churchId, $record, $user): array {
            $existing = PrayerParticipation::forChurch($churchId)
                ->where('prayer_request_id', $record->id)
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if ($existing) {
                $existing->delete();

                return ['participating' => false];
            }

            PrayerParticipation::create([
                'church_id' => $churchId,
                'prayer_request_id' => $record->id,
                'user_id' => $user->id,
            ]);

            return ['participating' => true];
        });

        $count = PrayerParticipation::forChurch($churchId)
            ->where('prayer_request_id', $record->id)
            ->count();

        return response()->json([
            'prayer_request_id' => (int) $record->id,
            'participating' => $result['participating'],
            'participant_count' => (int) $count,
        ], $result['participating'] ? 201 : 200);
    }

    public function testimonies(Request $request, TenantContext $context)
    {
        $churchId = $this->churchId($context);

        $filters = $request->validate([
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
            'search' => ['sometimes', 'string', 'max:120'],
        ]);

        $search = trim((string) ($filters['search'] ?? ''));
        $perPage = (int) ($filters['per_page'] ?? 15);

        $testimonies = Testimony::forChurch($churchId)
            ->where('status', 'approved')
            ->where('is_public', true)
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($inner) use ($search): void {
                    $inner->where('title', 'like', "%{$search}%")
                        ->orWhere('body', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('approved_at')
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();

        $authors = $this->authors($churchId, $testimonies->pluck('user_id')->all());

        return response()->json($testimonies->through(function (Testimony $testimony) use ($authors): array {
            return [
                'id' => (int) $testimony->id,
                'title' => $testimony->title,
                'body' => $testimony->body,
                'scripture_reference' => $testimony->scripture_reference,
                'author' => $authors[(int) $testimony->user_id] ?? null,
                'approved_at' => optional($testimony->approved_at)->toISOString(),
                'created_at' => optional($testimony->created_at)->toISOString(),
            ];
        }));
    }

    public function storeTestimony(Request $request, TenantContext $context, ChildSafetyService $safety)
    {
        $churchId = $this->churchId($context);
        $user = $this->user($request);

        $data = $request->validate([
            'member_id' => ['nullable', 'integer', Rule::exists('members', 'id')->where('church_id', $churchId)],
            'title' => ['required', 'string', 'max:191'],
            'body' => ['required', 'string', 'max:20000'],
            'scripture_reference' => ['nullable', 'string', 'max:255'],
            'is_public' => ['nullable', 'boolean'],
        ]);

        $member = $this->resolveMember($churchId, $user, $data['member_id'] ?? null);
        $isPublic = (bool) ($data['is_public'] ?? false);

        if ($member && $isPublic) {
            $safety->assertCanCommunicate($member, 'messaging');
        }

        $testimony = Testimony::create([
            'church_id' => $churchId,
            'member_id' => $member ? $member->id : null,
            'user_id' => $user->id,
            'title' => $data['title'],
            'body' => $data['body'],
            'scripture_reference' => $data['scripture_reference'] ?? null,
            'is_public' => $isPublic,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Testimony submitted for moderation.',
            'testimony' => [
                'id' => (int) $testimony->id,
                'title' => $testimony->title,
                'body' => $testimony->body,
                'scripture_reference' => $testimony->scripture_reference,
                'is_public' => (bool) $testimony->is_public,
                'status' => $testimony->status,
                'author' => $this->authorSummary($user),
                'created_at' => optional($testimony->created_at)->toISOString(),
            ],
        ], 201);
    }

    private function churchId(TenantContext $context): int
    {
        $churchId = $context->trustedId();
        abort_unless($churchId, 403, 'Church context required.');

        return (int) $churchId;
    }

    private function user(Request $request): User
    {
        $user = $request->user();
        abort_unless($user, 401);

        return $user;
    }

    private function pastoral(User $user): bool
    {
        return $user->hasPermission('pastoral.manage')
            || $user->hasAnyRole(['senior_pastor', 'pastor', 'associate_pastor']);
    }

    private function resolveMember(int $churchId, User $user, ?int $memberId): ?Member
    {
        if ($memberId !== null) {
            $member = Member::forChurch($churchId)->whereKey($memberId)->firstOrFail();
            abort_unless(
                (int) $member->user_id === (int) $user->id || $this->pastoral($user),
                403
            );

            return $member;
        }

        return Member::forChurch($churchId)->where('user_id', $user->id)->first();
    }

    private function visiblePrayer(int $churchId, int $prayerId, User $user): PrayerRequest
    {
        $prayer = PrayerRequest::forChurch($churchId)->whereKey($prayerId)->first();
        abort_unless($prayer, 404);

        $isOwner = (int) $prayer->user_id === (int) $user->id;
        $isPrivate = (bool) $prayer->is_confidential;

        abort_unless(! $isPrivate || $isOwner || $this->pastoral($user), 404);

        return $prayer;
    }

    private function authors(int $churchId, array $ids): array
    {
        $authors = [];

        foreach (User::where('church_id', $churchId)->whereIn('id', $ids)->get(['id', 'name', 'avatar_path']) as $user) {
            $authors[(int) $user->id] = $this->authorSummary($user);
        }

        return $authors;
    }

    private function authorSummary(User $user): array
    {
        return [
            'id' => (int) $user->id,
            'name' => $user->name,
            'avatar_path' => $user->avatar_path,
        ];
    }

    private function participationCounts(int $churchId, array $prayerIds): array
    {
        return PrayerParticipation::forChurch($churchId)
            ->whereIn('prayer_request_id', $prayerIds)
            ->selectRaw('prayer_request_id, COUNT(*) as total')
            ->groupBy('prayer_request_id')
            ->pluck('total', 'prayer_request_id')
            ->map(fn ($total) => (int) $total)
            ->all();
    }

    private function prayerPayload(
        PrayerRequest $prayer,
        ?array $author,
        int $participantCount,
        bool $participating
    ): array {
        return [
            'id' => (int) $prayer->id,
            'title' => $prayer->title,
            'body' => $prayer->body,
            'author' => $author,
            'member_id' => $prayer->member_id === null ? null : (int) $prayer->member_id,
            'is_public' => ! (bool) $prayer->is_confidential,
            'pastoral_follow_up' => $prayer->status === 'pastoral_follow_up',
            'status' => $prayer->status,
            'response' => $prayer->response,
            'participant_count' => $participantCount,
            'participating' => $participating,
            'created_at' => optional($prayer->created_at)->toISOString(),
            'responded_at' => optional($prayer->responded_at)->toISOString(),
        ];
    }
}
