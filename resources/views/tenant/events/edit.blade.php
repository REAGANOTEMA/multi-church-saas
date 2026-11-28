<x-app-layout title="Edit event">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Church calendar</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Edit {{ $event->title }}</h2>
        </div>
        <x-button :href="route('events.show', $event)" variant="secondary" size="sm">View event</x-button>
    </div>

    <x-card class="mt-7">
        <x-event-form :action="route('events.update', $event)" method="PUT" :event="$event" submit-label="Update event" />
    </x-card>
</x-app-layout>
