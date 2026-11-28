@php
    $users = $users ?? collect();
@endphp

<x-app-layout title="New message">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Communication</p>
            <h2 class="mt-1 font-display text-3xl text-navy">New message</h2>
        </div>
        <x-button :href="route('messages.index')" variant="secondary">Back to messages</x-button>
    </div>

    <x-card class="mt-7 max-w-3xl" title="Compose message" eyebrow="Direct message">
        <form method="POST" action="{{ route('messages.store') }}" class="space-y-5">
            @csrf
            <x-form-select name="recipient_id" label="Recipient" :options="$users->mapWithKeys(fn ($u) => [$u->id => $u->name . ($u->email ? ' ('.$u->email.')' : '')])->all()" :value="old('recipient_id')" required />
            <x-form-input name="subject" label="Subject" :value="old('subject')" />
            <x-form-input name="body" type="textarea" :rows="6" label="Message" :value="old('body')" required />
            <div class="flex gap-3">
                <x-button type="submit">Send message</x-button>
                <x-button :href="route('messages.index')" variant="secondary">Cancel</x-button>
            </div>
        </form>
    </x-card>
</x-app-layout>
