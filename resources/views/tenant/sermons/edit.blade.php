<x-app-layout title="Edit sermon">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Message archive</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Edit {{ $sermon->title }}</h2>
        </div>
        <x-button :href="route('sermons.show', $sermon)" variant="secondary" size="sm">View sermon</x-button>
    </div>

    <x-card class="mt-7">
        <x-sermon-form :action="route('sermons.update', $sermon)" method="PUT" :sermon="$sermon" submit-label="Update sermon" />
    </x-card>
</x-app-layout>
