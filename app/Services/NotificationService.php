<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\NotificationPreference;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    public function send(User $user, string $event, string $type, string $title, string $body, array $data = [], array $defaultChannels = ['database']): Notification
    {
        $channels = $this->channelsFor($user, $event, $defaultChannels);

        $notification = Notification::create([
            'church_id' => $user->church_id,
            'user_id' => $user->id,
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'channels' => $channels,
            'data' => $data,
            'sent_at' => now(),
            'created_at' => now(),
        ]);

        foreach ($channels as $channel) {
            if ($channel === 'database') {
                continue;
            }

            Log::info('Notification dispatched', [
                'channel' => $channel,
                'user_id' => $user->id,
                'event' => $event,
                'title' => $title,
            ]);
        }

        return $notification;
    }

    public function markRead(Notification $notification): void
    {
        if (! $notification->read_at) {
            $notification->update(['read_at' => now()]);
        }
    }

    protected function channelsFor(User $user, string $event, array $defaults): array
    {
        $preferences = NotificationPreference::where('user_id', $user->id)
            ->where('event', $event)
            ->where('enabled', true)
            ->pluck('channel')
            ->all();

        return $preferences ?: $defaults;
    }
}
