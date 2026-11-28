<?php

namespace App\Http\Controllers\Fellowship;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Testimony;
use App\Models\User;
use App\Support\TenantContext;
use Illuminate\Http\Request;

class TestimonyController extends Controller
{
    public function index()
    {
        $churchId = $this->churchId();
        $userId = auth()->id();
        $canApprove = $this->canApprove();

        $testimonies = Testimony::where('church_id', $churchId)
            ->where(function ($query) use ($userId): void {
                $query->where(function ($public): void {
                    $public->where('status', 'approved')
                        ->where('is_public', true);
                })->orWhere('user_id', $userId);
            })
            ->orderByDesc('approved_at')
            ->orderByDesc('created_at')
            ->paginate(12);

        $authorIds = $testimonies->pluck('user_id')->unique()->all();

        $authors = User::where('church_id', $churchId)
            ->whereIn('id', $authorIds)
            ->pluck('name', 'id')
            ->all();

        $counts = [
            'public' => Testimony::where('church_id', $churchId)
                ->where('status', 'approved')
                ->where('is_public', true)
                ->count(),
            'mine' => Testimony::where('church_id', $churchId)
                ->where('user_id', $userId)
                ->count(),
            'pending' => $canApprove
                ? Testimony::where('church_id', $churchId)->where('status', 'pending')->count()
                : 0,
        ];

        return view('testimonies.index', compact('testimonies', 'authors', 'counts', 'canApprove'));
    }

    public function create()
    {
        return view('testimonies.create');
    }

    public function store(Request $request)
    {
        $churchId = $this->churchId();

        $data = $request->validate([
            'title' => ['required', 'string', 'max:191'],
            'body' => ['required', 'string', 'max:20000'],
            'scripture_reference' => ['nullable', 'string', 'max:255'],
            'is_public' => ['nullable', 'boolean'],
        ]);

        $memberId = Member::where('church_id', $churchId)
            ->where('user_id', auth()->id())
            ->value('id');

        Testimony::create([
            'church_id' => $churchId,
            'member_id' => $memberId,
            'user_id' => auth()->id(),
            'title' => $data['title'],
            'body' => $data['body'],
            'scripture_reference' => $data['scripture_reference'] ?? null,
            'is_public' => (bool) ($data['is_public'] ?? false),
            'status' => 'pending',
        ]);

        return redirect()->back()->with('status', 'Testimony submitted for review.');
    }

    public function approve(Testimony $testimony)
    {
        $churchId = $this->churchId();
        abort_unless($this->canApprove(), 403);

        $testimony = $this->tenantTestimony($testimony->getKey(), $churchId);

        $testimony->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()->back()->with('status', 'Testimony approved.');
    }

    public function reject(Testimony $testimony)
    {
        $churchId = $this->churchId();
        abort_unless($this->canApprove(), 403);

        $testimony = $this->tenantTestimony($testimony->getKey(), $churchId);

        $testimony->update([
            'status' => 'rejected',
            'is_public' => false,
            'approved_by' => null,
            'approved_at' => null,
        ]);

        return redirect()->back()->with('status', 'Testimony returned to draft review.');
    }

    private function churchId(): int
    {
        $church = app(TenantContext::class)->current();
        abort_unless($church, 403);

        return (int) $church->id;
    }

    private function tenantTestimony(int|string $id, int $churchId): Testimony
    {
        $testimony = Testimony::where('church_id', $churchId)->where('id', $id)->first();
        abort_unless($testimony, 404);

        return $testimony;
    }

    private function canApprove(): bool
    {
        $user = auth()->user();

        if (! $user) {
            return false;
        }

        return $user->hasRole('senior_pastor')
            || $user->hasRole('pastor')
            || $user->hasRole('church_admin')
            || $user->hasRole('super_admin');
    }
}
