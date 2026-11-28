<?php

namespace App\Http\Controllers\Ministry;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Member;
use App\Models\Pastor;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AppointmentController extends Controller
{
    public function index(TenantContext $context)
    {
        $churchId = $this->churchId($context);
        $this->authorizeAppointments($churchId);

        $appointments = Appointment::query()
            ->where('church_id', $churchId)
            ->with(['pastor.user:id,name', 'pastor:id,user_id,title'])
            ->latest('scheduled_at')
            ->paginate(20);

        $memberIds = $appointments->getCollection()->pluck('member_id')->filter()->unique()->values();
        $members = Member::query()->where('church_id', $churchId)->whereIn('id', $memberIds)->get(['id', 'first_name', 'last_name', 'member_no'])->keyBy('id');

        return view('appointments.index', [
            'appointments' => $appointments,
            'members' => $members,
        ]);
    }

    public function create(TenantContext $context)
    {
        $churchId = $this->churchId($context);
        $this->authorizeAppointments($churchId);

        return view('appointments.create', [
            'members' => Member::query()->where('church_id', $churchId)->orderBy('first_name')->orderBy('last_name')->get(['id', 'first_name', 'last_name', 'member_no']),
            'pastors' => Pastor::query()->where('church_id', $churchId)->where('is_active', true)->with('user:id,name')->get(['id', 'user_id', 'title']),
            'statuses' => ['pending' => 'Pending', 'confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled'],
        ]);
    }

    public function store(Request $request, TenantContext $context)
    {
        $churchId = $this->churchId($context);
        $this->authorizeAppointments($churchId);

        $data = $request->validate([
            'member_id' => ['required', 'integer', Rule::exists('members', 'id')->where('church_id', $churchId)],
            'pastor_id' => ['required', 'integer', Rule::exists('pastors', 'id')->where('church_id', $churchId)],
            'type' => ['required', 'string', 'max:100'],
            'title' => ['nullable', 'string', 'max:191'],
            'description' => ['nullable', 'string', 'max:5000'],
            'requested_at' => ['nullable', 'date'],
            'scheduled_at' => ['required', 'date'],
            'duration_minutes' => ['required', 'integer', 'min:15', 'max:480'],
            'status' => ['required', 'string', Rule::in(['pending', 'confirmed', 'completed', 'cancelled'])],
            'meeting_url' => ['nullable', 'url', 'max:500'],
            'phone' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        Appointment::query()->create($data + [
            'church_id' => $churchId,
            'created_by' => auth()->id(),
            'cancelled_at' => $data['status'] === 'cancelled' ? now() : null,
        ]);

        return redirect()->route('appointments.index')->with('status', 'Appointment scheduled.');
    }

    public function update(Request $request, TenantContext $context, int $appointment)
    {
        $churchId = $this->churchId($context);
        $this->authorizeAppointments($churchId);

        $record = Appointment::query()->where('church_id', $churchId)->findOrFail($appointment);
        $data = $request->validate([
            'status' => ['required', 'string', Rule::in(['pending', 'confirmed', 'completed', 'cancelled'])],
            'notes' => ['nullable', 'string', 'max:5000'],
            'scheduled_at' => ['required', 'date'],
        ]);

        $record->update([
            'status' => $data['status'],
            'notes' => $data['notes'] ?? null,
            'scheduled_at' => $data['scheduled_at'],
            'cancelled_at' => $data['status'] === 'cancelled' ? ($record->cancelled_at ?? now()) : null,
        ]);

        return back()->with('status', 'Appointment updated.');
    }

    private function churchId(TenantContext $context): int
    {
        $churchId = $context->id() ?: auth()->user()?->church_id;
        abort_unless($churchId, 403, 'Church context required.');
        return (int) $churchId;
    }

    private function authorizeAppointments(int $churchId): void
    {
        $user = auth()->user();
        abort_unless($user, 403);
        abort_unless($user->church_id === $churchId || $user->isSuperAdmin(), 403);
        abort_unless($user->hasPermission('pastoral.manage') || $user->hasAnyRole(['senior_pastor', 'pastor', 'associate_pastor', 'church_admin', 'church_secretary']), 403);
    }
}
