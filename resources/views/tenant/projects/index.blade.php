@php
    $projects = $projects ?? collect();
@endphp

<x-app-layout title="Projects">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Ministry goals</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Projects</h2>
        </div>
        <x-button :href="route('projects.create')">New project</x-button>
    </div>

    @if ($projects->count())
        <div class="mt-7 grid gap-5 lg:grid-cols-2">
            @foreach ($projects as $project)
                <article class="rounded-[2px] border border-navy/10 bg-white/90 p-6 folio-shadow paper-grain">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-gold">{{ $project->category ? ucfirst($project->category) : 'Ministry project' }}</p>
                            <h3 class="mt-2 font-display text-xl"><a class="text-navy hover:text-gold" href="{{ route('projects.show', $project) }}">{{ $project->title }}</a></h3>
                        </div>
                        <x-badge :tone="$project->status === 'active' ? 'emerald' : 'slate'">{{ ucfirst($project->status ?? 'planning') }}</x-badge>
                    </div>
                    <p class="mt-3 line-clamp-2 text-sm leading-6 text-ink/60">{{ $project->description ?: 'No description recorded.' }}</p>
                    <div class="mt-6">
                        <div class="flex items-baseline justify-between text-xs">
                            <span class="text-ink/55">Progress</span>
                            <span class="font-semibold text-navy">{{ $project->progressPercentage() }}%</span>
                        </div>
                        <div class="mt-2 h-2 w-full bg-parchment"><div class="h-full bg-emerald" style="width: {{ $project->progressPercentage() }}%"></div></div>
                        <div class="mt-3 flex flex-wrap justify-between gap-2 text-xs text-ink/55">
                            <span>{{ $project->currency ?? 'UGX' }} {{ number_format((float) ($project->raised_amount ?? 0), 0) }} raised</span>
                            <span>{{ $project->currency ?? 'UGX' }} {{ number_format((float) ($project->target_amount ?? 0), 0) }} target</span>
                        </div>
                    </div>
                    <div class="mt-6 flex gap-4 border-t border-navy/10 pt-4 text-xs">
                        <a class="font-semibold text-navy hover:text-gold" href="{{ route('projects.show', $project) }}">View</a>
                        <a class="font-semibold text-navy hover:text-gold" href="{{ route('projects.edit', $project) }}">Edit</a>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-6">{{ $projects->links() }}</div>
    @else
        <div class="mt-7">
            <x-empty-state title="No projects yet" description="Open a building, mission or outreach project and track its progress here.">
                <x-slot:action><x-button :href="route('projects.create')" size="sm">New project</x-button></x-slot:action>
            </x-empty-state>
        </div>
    @endif
</x-app-layout>
