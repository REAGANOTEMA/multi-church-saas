<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\PrayerRequest;
use App\Services\ChildSafetyService;
use App\Support\TenantContext;
use Illuminate\Http\Request;

class CommunicationController extends Controller
{
    public function announcements()
    {
        return view('tenant.communication.announcements', [
            'announcements' => Announcement::latest('published_at')->paginate(20),
        ]);
    }

    public function storeAnnouncement(Request $request, TenantContext $context)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:191'],
            'body' => ['required', 'string'],
            'audience' => ['nullable', 'string', 'max:50'],
            'department' => ['nullable', 'string', 'max:100'],
            'is_emergency' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after:published_at'],
        ]);

        Announcement::create($data + [
            'church_id' => $context->id(),
            'created_by' => auth()->id(),
            'published_at' => $data['published_at'] ?? now(),
        ]);

        return back()->with('status', 'Announcement published.');
    }

    public function prayerRequests()
    {
        return view('tenant.communication.prayer-requests', [
            'requests' => PrayerRequest::latest()->paginate(20),
        ]);
    }

    public function storePrayerRequest(Request $request, TenantContext $context, ChildSafetyService $safety)
    {
        $data = $request->validate([
            'member_id' => ['nullable', 'exists:members,id'],
            'title' => ['required', 'string', 'max:191'],
            'body' => ['required', 'string'],
            'is_confidential' => ['nullable', 'boolean'],
        ]);

        $member = isset($data['member_id']) ? \App\Models\Member::findOrFail($data['member_id']) : null;
        if ($member) {
            $safety->assertCanCommunicate($member, 'pastoral_care');
        }

        PrayerRequest::create($data + [
            'church_id' => $context->id(),
            'user_id' => auth()->id(),
        ]);

        return back()->with('status', 'Prayer request submitted.');
    }

    public function respondPrayerRequest(Request $request, PrayerRequest $prayerRequest)
    {
        $data = $request->validate(['response' => ['required', 'string']]);

        $prayerRequest->update([
            'response' => $data['response'],
            'status' => 'responded',
            'responded_at' => now(),
            'assigned_pastor_id' => \App\Models\Pastor::where('user_id', auth()->id())->value('id'),
        ]);

        return back()->with('status', 'Response saved.');
    }
}
