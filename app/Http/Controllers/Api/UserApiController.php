<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class UserApiController extends Controller
{
    public function me(Request $request)
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'locale' => $user->locale,
            'timezone' => $user->timezone,
            'status' => $user->status,
            'email_verified_at' => optional($user->email_verified_at)->toISOString(),
            'church_id' => $user->church_id,
            'roles' => $user->roleSlugs(),
            'primary_role' => $user->primaryRole(),
        ]);
    }

    public function notifications(Request $request)
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $perPage = min(50, max(1, (int) $request->query('per_page', 20)));

        $notifications = Notification::query()
            ->where('user_id', $user->id)
            ->select(['id', 'user_id', 'type', 'title', 'body', 'read_at', 'sent_at', 'created_at'])
            ->latest('created_at')
            ->paginate($perPage)
            ->through(fn (Notification $notification): array => [
                'id' => $notification->id,
                'type' => $notification->type,
                'title' => $notification->title,
                'body' => $notification->body,
                'read_at' => optional($notification->read_at)->toISOString(),
                'sent_at' => optional($notification->sent_at)->toISOString(),
                'created_at' => optional($notification->created_at)->toISOString(),
            ]);

        return response()->json($notifications);
    }
}
