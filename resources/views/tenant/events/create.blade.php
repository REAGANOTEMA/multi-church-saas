<x-app-layout title="Create event">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Church calendar</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Create an event</h2>
        </div>
        <x-button :href="route('events.index')" variant="secondary" size="sm">Back to events</x-button>
    </div>

    <x-card class="mt-7">
        <x-event-form :action="route('events.store')" submit-label="Create event" />
    </x-card>
</x-app-layout>
