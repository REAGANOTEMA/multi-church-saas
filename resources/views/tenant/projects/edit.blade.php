<x-app-layout title="Edit project">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Ministry goals</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Edit {{ $project->title }}</h2>
        </div>
        <x-button :href="route('projects.show', $project)" variant="secondary" size="sm">View project</x-button>
    </div>

    <x-card class="mt-7">
        <x-project-form :action="route('projects.update', $project)" method="PUT" :project="$project" submit-label="Update project" />
    </x-card>
</x-app-layout>
