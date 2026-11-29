<?php

namespace App\Http\Controllers\Ministry;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\Event;
use App\Models\Member;
use App\Models\Visitor;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    public function index(TenantContext $context)
    {
        $churchId = $this->churchId($context);
        $this->authorizeAttendance($churchId);

        $records = AttendanceRecord::query()
            ->where('church_id', $churchId)
            ->with(['member:id,first_name,last_name,member_no'])
            ->latest('checked_in_at')
            ->paginate(25);

        $eventIds = $records->getCollection()->pluck('event_id')->filter()->unique()->values();
        $events = Event::query()->where('church_id', $churchId)->whereIn('id', $eventIds)->get(['id', 'title'])->keyBy('id');
        $visitorIds = $records->getCollection()->pluck('visitor_id')->filter()->unique()->values();
        $visitors = Visitor::query()->where('church_id', $churchId)->whereIn('id', $visitorIds)->get(['id', 'name'])->keyBy('id');

        return view('attendance.index', [
            'records' => $records,
            'events' => $events,
            'visitors' => $visitors,
            'memberOptions' => Member::query()->where('church_id', $churchId)->orderBy('first_name')->orderBy('last_name')->get(['id', 'first_name', 'last_name', 'member_no']),
            'eventOptions' => Event::query()->where('church_id', $churchId)->orderByDesc('starts_at')->limit(100)->get(['id', 'title', 'starts_at']),
            'visitorOptions' => Visitor::query()->where('church_id', $churchId)->latest('visited_at')->limit(100)->get(['id', 'name']),
            'methods' => ['manual' => 'Manual', 'qr' => 'QR', 'kiosk' => 'Kiosk'],
        ]);
    }

    public function store(Request $request, TenantContext $context)
    {
        $churchId = $this->churchId($context);
        $this->authorizeAttendance($churchId);

        $data = $request->validate([
            'event_id' => ['nullable', 'integer', Rule::exists('events', 'id')->where('church_id', $churchId)],
            'member_id' => ['nullable', 'integer', Rule::exists('members', 'id')->where('church_id', $churchId)],
            'visitor_id' => ['nullable', 'integer', Rule::exists('visitors', 'id')->where('church_id', $churchId)],
            'service_type' => ['nullable', 'string', 'max:100'],
            'checked_in_at' => ['required', 'date'],
            'method' => ['required', 'string', Rule::in(['manual', 'qr', 'kiosk'])],
        ]);

        abort_if(empty($data['member_id']) && empty($data['visitor_id']), 422, 'Member or visitor is required.');

        AttendanceRecord::query()->create([
            'church_id' => $churchId,
            'event_id' => $data['event_id'] ?? null,
            'member_id' => $data['member_id'] ?? null,
            'visitor_id' => $data['visitor_id'] ?? null,
            'service_type' => $data['service_type'] ?? null,
            'checked_in_at' => $data['checked_in_at'],
            'method' => $data['method'],
            'checked_in_by' => auth()->id(),
            'qr_code' => $data['method'] === 'qr' ? (string) Str::uuid() : null,
        ]);

        return back()->with('status', 'Attendance record added.');
    }

    private function churchId(TenantContext $context): int
    {
        $churchId = $context->id() ?: auth()->user()?->church_id;
        abort_unless($churchId, 403, 'Church context required.');
        return (int) $churchId;
    }

    private function authorizeAttendance(int $churchId): void
    {
        $user = auth()->user();
        abort_unless($user, 403);
        abort_unless($user->church_id === $churchId || $user->isSuperAdmin(), 403);
        abort_unless($user->hasPermission('events.manage') || $user->hasAnyRole(['senior_pastor', 'church_admin', 'church_secretary', 'ministry_leader']), 403);
    }
}
