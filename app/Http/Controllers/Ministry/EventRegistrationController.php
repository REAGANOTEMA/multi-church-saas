<?php

namespace App\Http\Controllers\Ministry;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Member;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EventRegistrationController extends Controller
{
    public function index(TenantContext $context)
    {
        $churchId = $this->churchId($context);
        $this->authorizeEvents($churchId);

        $registrations = EventRegistration::query()
            ->where('church_id', $churchId)
            ->with(['event:id,title,starts_at'])
            ->latest('created_at')
            ->paginate(25);

        return view('ministry.registrations.index', [
            'registrations' => $registrations,
            'events' => Event::query()->where('church_id', $churchId)->orderByDesc('starts_at')->limit(100)->get(['id', 'title', 'starts_at']),
            'members' => Member::query()->where('church_id', $churchId)->orderBy('first_name')->orderBy('last_name')->get(['id', 'first_name', 'last_name', 'member_no']),
            'statuses' => ['registered' => 'Registered', 'confirmed' => 'Confirmed', 'cancelled' => 'Cancelled', 'waitlisted' => 'Waitlisted'],
            'paymentStatuses' => ['not_required' => 'Not required', 'pending' => 'Pending', 'paid' => 'Paid', 'waived' => 'Waived'],
        ]);
    }

    public function store(Request $request, TenantContext $context)
    {
        $churchId = $this->churchId($context);
        $this->authorizeEvents($churchId);

        $data = $request->validate([
            'event_id' => ['required', 'integer', Rule::exists('events', 'id')->where('church_id', $churchId)],
            'member_id' => ['nullable', 'integer', Rule::exists('members', 'id')->where('church_id', $churchId)],
            'name' => ['required', 'string', 'max:191'],
            'email' => ['nullable', 'email', 'max:191'],
            'phone' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'string', Rule::in(['registered', 'confirmed', 'cancelled', 'waitlisted'])],
            'payment_status' => ['required', 'string', Rule::in(['not_required', 'pending', 'paid', 'waived'])],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $member = !empty($data['member_id']) ? Member::query()->where('church_id', $churchId)->find($data['member_id']) : null;

        EventRegistration::query()->create([
            'church_id' => $churchId,
            'event_id' => $data['event_id'],
            'user_id' => $member?->user_id,
            'member_id' => $data['member_id'] ?? null,
            'name' => $data['name'],
            'email' => $data['email'] ?? $member?->email,
            'phone' => $data['phone'] ?? $member?->phone,
            'status' => $data['status'],
            'payment_status' => $data['payment_status'],
            'notes' => $data['notes'] ?? null,
        ]);

        return back()->with('status', 'Registration recorded.');
    }

    public function update(Request $request, TenantContext $context, int $registration)
    {
        $churchId = $this->churchId($context);
        $this->authorizeEvents($churchId);

        $record = EventRegistration::query()->where('church_id', $churchId)->findOrFail($registration);
        $data = $request->validate([
            'status' => ['required', 'string', Rule::in(['registered', 'confirmed', 'cancelled', 'waitlisted'])],
            'payment_status' => ['required', 'string', Rule::in(['not_required', 'pending', 'paid', 'waived'])],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $record->update($data);

        return back()->with('status', 'Registration updated.');
    }

    private function churchId(TenantContext $context): int
    {
        $churchId = $context->id() ?: auth()->user()?->church_id;
        abort_unless($churchId, 403, 'Church context required.');
        return (int) $churchId;
    }

    private function authorizeEvents(int $churchId): void
    {
        $user = auth()->user();
        abort_unless($user, 403);
        abort_unless($user->church_id === $churchId || $user->isSuperAdmin(), 403);
        abort_unless($user->hasPermission('events.manage') || $user->hasAnyRole(['senior_pastor', 'church_admin', 'church_secretary', 'ministry_leader']), 403);
    }
}
