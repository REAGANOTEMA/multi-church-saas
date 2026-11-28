<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Requests\StorePublicContactMessage;
use App\Http\Requests\StorePublicPrayerRequest;
use App\Models\Church;
use App\Models\Message;
use App\Models\PrayerRequest;

class PublicContactController extends PublicSiteController
{
    public function storePrayer(StorePublicPrayerRequest $request, Church|string $church)
    {
        $target = $this->resolveChurch($church);
        $data = $request->validated();
        $inbox = $this->publicInbox($target);

        $body = sprintf(
            "Requested by: %s\nEmail: %s\nPhone: %s\n\n%s",
            $this->clean($data['name']),
            $this->clean($data['email']),
            $data['phone'] ? $this->clean($data['phone']) : 'Not provided',
            $this->clean($data['body'])
        );

        PrayerRequest::withoutGlobalScope('church')->create([
            'church_id' => $target->id,
            'user_id' => $inbox->id,
            'member_id' => null,
            'title' => $this->clean($data['title']),
            'body' => $body,
            'is_confidential' => true,
            'status' => 'open',
        ]);

        return back()->with('status', 'Your prayer request has been received and will be handled confidentially.');
    }

    public function storeContact(StorePublicContactMessage $request, Church|string $church)
    {
        $target = $this->resolveChurch($church);
        $data = $request->validated();
        $inbox = $this->publicInbox($target);
        $conversation = $this->contactConversation($target, $inbox);

        $body = sprintf(
            "Name: %s\nEmail: %s\nPhone: %s\nSubject: %s\n\n%s",
            $this->clean($data['name']),
            $this->clean($data['email']),
            $data['phone'] ? $this->clean($data['phone']) : 'Not provided',
            $this->clean($data['subject']),
            $this->clean($data['message'])
        );

        Message::withoutGlobalScope('church')->create([
            'church_id' => $target->id,
            'conversation_id' => $conversation->id,
            'sender_id' => $inbox->id,
            'body' => $body,
        ]);

        return back()->with('status', 'Your message has been sent to the church.');
    }

    public function prayer(StorePublicPrayerRequest $request, Church|string $church)
    {
        return $this->storePrayer($request, $church);
    }

    public function contact(StorePublicContactMessage $request, Church|string $church)
    {
        return $this->storeContact($request, $church);
    }
}
