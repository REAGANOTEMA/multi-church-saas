<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\SupportMessage;
use App\Models\SupportTicket;
use App\Support\TenantContext;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function index(TenantContext $context)
    {
        $churchId = $context->id() ?: auth()->user()?->church_id;
        abort_unless($churchId, 403);

        return view('tenant.support.index', [
            'tickets' => SupportTicket::with('messages')->where('church_id', $churchId)->latest()->paginate(20),
        ]);
    }

    public function store(Request $request, TenantContext $context)
    {
        $churchId = $context->id() ?: auth()->user()?->church_id;
        abort_unless($churchId, 403);
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:191'],
            'body' => ['required', 'string', 'max:5000'],
            'priority' => ['nullable', 'string', 'in:low,normal,high,urgent'],
        ]);

        $ticket = SupportTicket::create([
            'church_id' => $churchId,
            'user_id' => auth()->id(),
            'subject' => $data['subject'],
            'body' => $data['body'],
            'status' => 'open',
            'priority' => $data['priority'] ?? 'normal',
        ]);

        SupportMessage::create(['ticket_id' => $ticket->id, 'user_id' => auth()->id(), 'body' => $data['body'], 'is_internal' => false]);

        AuditLog::create([
            'church_id' => $churchId,
            'user_id' => auth()->id(),
            'action' => 'support.ticket.created',
            'subject_type' => SupportTicket::class,
            'subject_id' => $ticket->id,
            'after_state' => json_encode(['subject' => $ticket->subject]),
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 1000),
            'created_at' => now(),
        ]);

        return back()->with('status', 'Support ticket submitted.');
    }
}
