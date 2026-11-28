<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Support\TenantContext;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index(TenantContext $context)
    {
        $churchId = $this->churchId($context);

        $query = $this->scopedQuery($churchId);
        $unread = (clone $query)->whereNull('read_at')->count();
        $notifications = $query->orderByDesc('created_at')->paginate(20);

        return view('notifications.index', [
            'notifications' => $notifications,
            'unread' => $unread,
        ]);
    }

    public function markAllRead(TenantContext $context)
    {
        $this->scopedQuery($this->churchId($context))
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('status', 'All notifications were marked as read.');
    }

    public function markRead(Notification $notification, TenantContext $context)
    {
        $churchId = $this->churchId($context);

        abort_unless((int) $notification->user_id === (int) Auth::id(), 404);

        if ($churchId && $notification->church_id && (int) $notification->church_id !== $churchId) {
            abort(404);
        }

        if (! $notification->read_at) {
            $notification->update(['read_at' => now()]);
        }

        return back()->with('status', 'Notification marked as read.');
    }

    protected function churchId(TenantContext $context): ?int
    {
        $churchId = $context->id() ?: Auth::user()?->church_id;

        return $churchId ? (int) $churchId : null;
    }

    protected function scopedQuery(?int $churchId)
    {
        return Notification::where('user_id', Auth::id())
            ->when($churchId, fn ($query) => $query->where(function ($inner) use ($churchId): void {
                $inner->where('church_id', $churchId)->orWhereNull('church_id');
            }));
    }
}
