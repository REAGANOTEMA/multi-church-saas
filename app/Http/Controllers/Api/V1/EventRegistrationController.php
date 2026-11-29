<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Member;
use App\Models\User;
use App\Services\ChildSafetyService;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EventRegistrationController extends Controller
{
    private const STATUSES = ['registered', 'confirmed', 'cancelled', 'waitlisted'];

    private const PAYMENT_STATUSES = ['not_required', 'pending', 'paid', 'waived'];

    public function index(Request $request, TenantContext $context, ChildSafetyService $safety, int $event)
    {
        $churchId = $this->churchId($context);
        $user = $this->user($request);
        $record = $this->event($churchId, $event);

        abort_unless($this->canManage($user, $record), 403);

        $filters = $request->validate([
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
            'status' => ['sometimes', 'string', Rule::in(self::STATUSES)],
            'payment_status' => ['sometimes', 'string', Rule::in(self::PAYMENT_STATUSES)],
        ]);

        $query = EventRegistration::forChurch($churchId)->where('event_id', $record->id);

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['payment_status'])) {
            $query->where('payment_status', $filters['payment_status']);
        }

        $registrations = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate((int) ($filters['per_page'] ?? 25))
            ->withQueryString();

        $users = [];
        foreach (User::where('church_id', $churchId)->whereIn('id', $registrations->pluck('user_id')->all())->get(['id', 'name', 'email']) as $account) {
            $users[(int) $account->id] = [
                'id' => (int) $account->id,
                'name' => $account->name,
                'email' => $account->email,
            ];
        }

        $members = [];
        foreach (Member::forChurch($churchId)->whereIn('id', $registrations->pluck('member_id')->all())->get() as $member) {
            $members[(int) $member->id] = $safety->visibleFields($member);
        }

        return response()->json($registrations->through(function (EventRegistration $registration) use ($record, $users, $members): array {
            return $this->payload($registration, $record, $users, $members);
        }));
    }

    public function store(Request $request, TenantContext $context, ChildSafetyService $safety, int $event)
    {
        $churchId = $this->churchId($context);
        $user = $this->user($request);
        $record = $this->event($churchId, $event);

        abort_if($record->status === 'cancelled', 422, 'Registration for this event is closed.');

        $data = $request->validate([
            'member_id' => ['nullable', 'integer', Rule::exists('members', 'id')->where('church_id', $churchId)],
            'email' => ['nullable', 'email', 'max:191'],
            'phone' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $member = null;
        if (isset($data['member_id'])) {
            $member = Member::forChurch($churchId)->whereKey($data['member_id'])->firstOrFail();
            abort_unless(
                (int) $member->user_id === (int) $user->id || $this->canManage($user, $record),
                403
            );
        }

        $safeMember = $member ? $safety->visibleFields($member) : null;
        $name = $safeMember
            ? trim($safeMember['first_name'].' '.$safeMember['last_name'])
            : $user->name;
        $email = $data['email'] ?? ($safeMember['email'] ?? $user->email);
        $phone = $data['phone'] ?? ($safeMember['phone'] ?? $user->phone);

        $registration = DB::transaction(function () use ($churchId, $record, $user, $member, $name, $email, $phone, $data): EventRegistration {
            $locked = Event::forChurch($churchId)
                ->whereKey($record->id)
                ->lockForUpdate()
                ->firstOrFail();

            $activeQuery = EventRegistration::forChurch($churchId)
                ->where('event_id', $locked->id)
                ->where('status', '!=', 'cancelled');

            $alreadyRegistered = (clone $activeQuery)->where('user_id', $user->id)->exists();
            abort_if($alreadyRegistered, 409, 'You are already registered for this event.');

            if ($locked->capacity !== null) {
                $taken = (clone $activeQuery)->count();
                abort_if($taken >= (int) $locked->capacity, 409, 'This event is full.');
            }

            return EventRegistration::create([
                'church_id' => $churchId,
                'event_id' => $locked->id,
                'user_id' => $user->id,
                'member_id' => $member ? $member->id : null,
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'status' => 'registered',
                'payment_status' => $locked->is_paid ? 'pending' : 'not_required',
                'notes' => $data['notes'] ?? null,
            ]);
        });

        return response()->json([
            'message' => 'Registration confirmed.',
            'registration' => $this->payload($registration, $record, [], []),
        ], 201);
    }

    public function destroy(Request $request, TenantContext $context, int $event, ?int $registration = null)
    {
        $churchId = $this->churchId($context);
        $user = $this->user($request);

        if ($registration === null) {
            $target = EventRegistration::forChurch($churchId)->whereKey($event)->firstOrFail();
            $record = $this->event($churchId, (int) $target->event_id);
        } else {
            $record = $this->event($churchId, $event);
            $target = EventRegistration::forChurch($churchId)
                ->whereKey($registration)
                ->where('event_id', $record->id)
                ->firstOrFail();
        }

        $isOwner = (int) $target->user_id === (int) $user->id;
        abort_unless($isOwner || $this->canManage($user, $record), 403);

        if ($target->status !== 'cancelled') {
            $target->update(['status' => 'cancelled']);
        }

        return response()->json([
            'message' => 'Registration cancelled.',
            'registration' => $this->payload($target, $record, [], []),
        ]);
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

    private function event(int $churchId, int $eventId): Event
    {
        return Event::forChurch($churchId)->whereKey($eventId)->firstOrFail();
    }

    private function canManage(User $user, Event $event): bool
    {
        return $user->hasPermission('events.manage')
            || (int) $event->created_by === (int) $user->id;
    }

    private function payload(EventRegistration $registration, Event $event, array $users, array $members): array
    {
        $userId = $registration->user_id === null ? null : (int) $registration->user_id;
        $memberId = $registration->member_id === null ? null : (int) $registration->member_id;

        return [
            'id' => (int) $registration->id,
            'event' => [
                'id' => (int) $event->id,
                'title' => $event->title,
                'starts_at' => optional($event->starts_at)->toISOString(),
            ],
            'user_id' => $userId,
            'member_id' => $memberId,
            'user' => $userId !== null ? ($users[$userId] ?? null) : null,
            'member' => $memberId !== null ? ($members[$memberId] ?? null) : null,
            'name' => $registration->name,
            'email' => $registration->email,
            'phone' => $registration->phone,
            'status' => $registration->status,
            'payment_status' => $registration->payment_status,
            'attended_at' => optional($registration->attended_at)->toISOString(),
            'created_at' => optional($registration->created_at)->toISOString(),
        ];
    }
}
