<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\PlatformAnnouncement;
use App\Models\SupportMessage;
use App\Models\SupportTicket;
use Illuminate\Http\Request;

class PlatformOperationsController extends Controller
{
    public function announcements()
    {
        return view('admin.announcements', [
            'announcements' => PlatformAnnouncement::latest()->paginate(20),
        ]);
    }

    public function storeAnnouncement(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:191'],
            'body' => ['required', 'string'],
            'audience' => ['nullable', 'string', 'max:50'],
            'published_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after:published_at'],
        ]);

        PlatformAnnouncement::create($data + [
            'created_by' => auth()->id(),
            'published_at' => $data['published_at'] ?? now(),
            'audience' => $data['audience'] ?? 'all',
        ]);

        return back()->with('status', 'Platform announcement published.');
    }

    public function support()
    {
        return view('admin.support', [
            'tickets' => SupportTicket::with('messages')->latest()->paginate(20),
        ]);
    }

    public function replySupport(Request $request, SupportTicket $ticket)
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
            'status' => ['required', 'string', 'in:open,in_progress,resolved,closed'],
        ]);

        SupportMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'body' => $data['body'],
            'is_internal' => false,
        ]);
        $ticket->update([
            'status' => $data['status'],
            'assigned_to' => auth()->id(),
            'closed_at' => in_array($data['status'], ['resolved', 'closed'], true) ? now() : null,
        ]);

        return back()->with('status', 'Support reply sent.');
    }

    public function auditLogs(Request $request)
    {
        $query = AuditLog::query()->latest('created_at');
        if ($request->filled('action')) $query->where('action', 'like', '%'.$request->string('action').'%');
        if ($request->filled('church_id')) $query->where('church_id', $request->integer('church_id'));

        return view('admin.audit-logs', [
            'logs' => $query->paginate(30)->withQueryString(),
            'filters' => $request->only(['action', 'church_id']),
        ]);
    }
}
