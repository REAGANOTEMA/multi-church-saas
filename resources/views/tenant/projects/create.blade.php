<x-app-layout title="New project">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Ministry goals</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Open a project</h2>
        </div>
        <x-button :href="route('projects.index')" variant="secondary" size="sm">Back to projects</x-button>
    </div>

    <x-card class="mt-7">
        <x-project-form :action="route('projects.store')" submit-label="Create project" />
    </x-card>
</x-app-layout>
