<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use App\Support\TenantContext;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request, TenantContext $context)
    {
        $churchId = $this->churchId($context);
        $user = $this->user($request);

        $filters = $request->validate([
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
            'unread_only' => ['sometimes', 'boolean'],
        ]);

        $query = Notification::query()
            ->where('church_id', $churchId)
            ->where('user_id', $user->id);

        if ((bool) ($filters['unread_only'] ?? false)) {
            $query->whereNull('read_at');
        }

        $notifications = $query
            ->latest('created_at')
            ->paginate((int) ($filters['per_page'] ?? 20))
            ->withQueryString()
            ->through(fn (Notification $notification): array => $this->payload($notification));

        return response()->json($notifications);
    }

    public function markRead(Request $request, TenantContext $context, int $notification)
    {
        $churchId = $this->churchId($context);
        $user = $this->user($request);

        $record = Notification::query()
            ->where('id', $notification)
            ->where('user_id', $user->id)
            ->where('church_id', $churchId)
            ->firstOrFail();

        if (! $record->read_at) {
            $record->update(['read_at' => now()]);
        }

        return response()->json([
            'message' => 'Notification marked as read.',
            'notification' => $this->payload($record),
        ]);
    }

    public function markAllRead(Request $request, TenantContext $context)
    {
        $churchId = $this->churchId($context);
        $user = $this->user($request);

        $updated = Notification::query()
            ->where('user_id', $user->id)
            ->where('church_id', $churchId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $unread = Notification::query()
            ->where('user_id', $user->id)
            ->where('church_id', $churchId)
            ->whereNull('read_at')
            ->count();

        return response()->json([
            'message' => 'Notifications marked as read.',
            'updated' => (int) $updated,
            'unread_count' => (int) $unread,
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

    private function payload(Notification $notification): array
    {
        return [
            'id' => (int) $notification->id,
            'type' => $notification->type,
            'title' => $notification->title,
            'body' => $notification->body,
            'channels' => $notification->channels,
            'data' => $notification->data,
            'read_at' => optional($notification->read_at)->toISOString(),
            'sent_at' => optional($notification->sent_at)->toISOString(),
            'created_at' => optional($notification->created_at)->toISOString(),
        ];
    }
}
