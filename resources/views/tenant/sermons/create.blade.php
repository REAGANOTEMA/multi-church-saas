<x-app-layout title="Add sermon">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Message archive</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Add a sermon</h2>
        </div>
        <x-button :href="route('sermons.index')" variant="secondary" size="sm">Back to sermons</x-button>
    </div>

    <x-card class="mt-7">
        <x-sermon-form :action="route('sermons.store')" submit-label="Save sermon" />
    </x-card>
</x-app-layout>
