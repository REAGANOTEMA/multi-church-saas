<?php

namespace App\Http\Controllers\Ministry;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Member;
use App\Models\Ministry;
use App\Models\VolunteerAssignment;
use App\Models\VolunteerProfile;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class VolunteerController extends Controller
{
    public function index(TenantContext $context)
    {
        $churchId = $this->churchId($context);
        $this->authorizeMinistry($churchId);

        $assignments = VolunteerAssignment::query()
            ->where('church_id', $churchId)
            ->with(['volunteer.member:id,first_name,last_name,member_no', 'event:id,title,starts_at', 'ministry:id,name'])
            ->latest('assigned_at')
            ->latest('id')
            ->paginate(20);

        $volunteerIds = $assignments->getCollection()->pluck('volunteer_id')->filter()->unique()->values();
        $volunteers = VolunteerProfile::query()
            ->where('church_id', $churchId)
            ->whereIn('id', $volunteerIds)
            ->with('member:id,first_name,last_name,member_no')
            ->get()
            ->keyBy('id');

        return view('ministry.volunteers.index', [
            'assignments' => $assignments,
            'volunteers' => $volunteers,
            'members' => Member::query()->where('church_id', $churchId)->orderBy('first_name')->orderBy('last_name')->get(['id', 'first_name', 'last_name', 'member_no']),
            'ministries' => Ministry::query()->where('church_id', $churchId)->orderBy('name')->get(['id', 'name']),
            'events' => Event::query()->where('church_id', $churchId)->orderByDesc('starts_at')->limit(100)->get(['id', 'title', 'starts_at']),
            'statuses' => ['assigned' => 'Assigned', 'confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled'],
        ]);
    }

    public function store(Request $request, TenantContext $context)
    {
        $churchId = $this->churchId($context);
        $this->authorizeMinistry($churchId);

        $data = $request->validate([
            'member_id' => ['required', 'integer', Rule::exists('members', 'id')->where('church_id', $churchId)],
            'ministry_id' => ['nullable', 'integer', Rule::exists('ministries', 'id')->where('church_id', $churchId)],
            'event_id' => ['nullable', 'integer', Rule::exists('events', 'id')->where('church_id', $churchId)],
            'role' => ['required', 'string', 'max:191'],
            'hours' => ['nullable', 'numeric', 'min:0', 'max:999.99'],
            'assigned_at' => ['nullable', 'date'],
            'status' => ['required', 'string', Rule::in(['assigned', 'confirmed', 'completed', 'cancelled'])],
        ]);

        $profile = VolunteerProfile::query()->firstOrCreate(
            ['church_id' => $churchId, 'member_id' => $data['member_id']],
            ['status' => 'active']
        );

        VolunteerAssignment::query()->create([
            'church_id' => $churchId,
            'volunteer_id' => $profile->id,
            'project_id' => null,
            'event_id' => $data['event_id'] ?? null,
            'ministry_id' => $data['ministry_id'] ?? null,
            'role' => $data['role'],
            'hours' => $data['hours'] ?? 0,
            'assigned_at' => $data['assigned_at'] ?? now(),
            'status' => $data['status'],
        ]);

        return back()->with('status', 'Volunteer assignment created.');
    }

    public function update(Request $request, TenantContext $context, int $assignment)
    {
        $churchId = $this->churchId($context);
        $this->authorizeMinistry($churchId);

        $record = VolunteerAssignment::query()->where('church_id', $churchId)->findOrFail($assignment);
        $data = $request->validate([
            'role' => ['required', 'string', 'max:191'],
            'hours' => ['nullable', 'numeric', 'min:0', 'max:999.99'],
            'assigned_at' => ['nullable', 'date'],
            'status' => ['required', 'string', Rule::in(['assigned', 'confirmed', 'completed', 'cancelled'])],
            'ministry_id' => ['nullable', 'integer', Rule::exists('ministries', 'id')->where('church_id', $churchId)],
            'event_id' => ['nullable', 'integer', Rule::exists('events', 'id')->where('church_id', $churchId)],
        ]);

        $record->update([
            'role' => $data['role'],
            'hours' => $data['hours'] ?? 0,
            'assigned_at' => $data['assigned_at'] ?? $record->assigned_at,
            'status' => $data['status'],
            'ministry_id' => $data['ministry_id'] ?? null,
            'event_id' => $data['event_id'] ?? null,
        ]);

        return back()->with('status', 'Volunteer assignment updated.');
    }

    public function destroy(TenantContext $context, int $assignment)
    {
        $churchId = $this->churchId($context);
        $this->authorizeMinistry($churchId);

        $record = VolunteerAssignment::query()->where('church_id', $churchId)->findOrFail($assignment);
        $record->delete();

        return back()->with('status', 'Volunteer assignment removed.');
    }

    private function churchId(TenantContext $context): int
    {
        $churchId = $context->id() ?: auth()->user()?->church_id;
        abort_unless($churchId, 403, 'Church context required.');
        return (int) $churchId;
    }

    private function authorizeMinistry(int $churchId): void
    {
        $user = auth()->user();
        abort_unless($user, 403);
        abort_unless($user->church_id === $churchId || $user->isSuperAdmin(), 403);
        abort_unless($user->hasPermission('ministries.manage') || $user->hasAnyRole(['senior_pastor', 'church_admin', 'ministry_leader']), 403);
    }
}
