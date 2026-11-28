@php
    $progress = $project->progressPercentage();
@endphp

<x-app-layout title="Project">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Ministry goals</p>
            <h2 class="mt-1 font-display text-3xl text-navy">{{ $project->title }}</h2>
            <p class="mt-2 text-sm text-ink/55">{{ $project->category ? ucfirst($project->category) : 'Ministry project' }} · {{ $project->location ?: 'Location not set' }}</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <x-button :href="route('projects.edit', $project)" variant="secondary" size="sm">Edit</x-button>
            <form method="POST" action="{{ route('projects.destroy', $project) }}">
                @csrf
                @method('DELETE')
                <x-button type="submit" variant="danger" size="sm" onclick="return confirm('Archive this project?')">Archive</x-button>
            </form>
        </div>
    </div>

    <x-card class="mt-7" title="Progress" eyebrow="Project giving">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <div>
                <p class="font-display text-4xl text-navy">{{ $progress }}%</p>
                <p class="mt-2 text-sm text-ink/55">{{ $project->currency ?? 'UGX' }} {{ number_format((float) ($project->raised_amount ?? 0), 0) }} of {{ number_format((float) ($project->target_amount ?? 0), 0) }} raised</p>
            </div>
            <x-badge :tone="$project->status === 'active' ? 'emerald' : 'slate'">{{ ucfirst($project->status ?? 'planning') }}</x-badge>
        </div>
        <div class="mt-6 h-3 w-full bg-parchment"><div class="h-full bg-emerald" style="width: {{ $progress }}%"></div></div>
        <div class="mt-4 flex flex-wrap justify-between gap-3 text-xs text-ink/55">
            <span>Started {{ $project->starts_at?->format('j M Y') ?? '—' }}</span>
            <span>Target date {{ $project->ends_at?->format('j M Y') ?? '—' }}</span>
        </div>
    </x-card>

    <div class="mt-6 grid gap-6 lg:grid-cols-[1.2fr_0.8fr] lg:items-start">
        <x-card title="About" eyebrow="Description">
            <p class="whitespace-pre-line text-sm leading-8 text-ink/70">{{ $project->description ?: 'No description recorded.' }}</p>
            @if ($project->video_url)
                <p class="mt-5"><a class="font-semibold text-navy underline decoration-gold underline-offset-4 hover:text-gold" href="{{ $project->video_url }}" target="_blank" rel="noopener noreferrer">Watch project video</a></p>
            @endif
        </x-card>

        <x-card title="Updates" eyebrow="Field notes" description="The latest notes from your team.">
            @if ($project->updates->count())
                <ol class="space-y-4">
                    @foreach ($project->updates->take(5) as $update)
                        <li class="border-l-2 border-gold/40 pl-4">
                            <p class="text-sm font-semibold text-navy">{{ $update->title }}</p>
                            <p class="mt-1 text-xs text-ink/50">{{ $update->published_at?->format('j M Y') ?? 'Draft' }}</p>
                            <p class="mt-2 line-clamp-3 text-xs leading-6 text-ink/65">{{ $update->body }}</p>
                        </li>
                    @endforeach
                </ol>
            @else
                <x-empty-state compact title="No updates yet" description="Progress notes will appear here as your team shares them." />
            @endif
        </x-card>
    </div>

    <div class="mt-8 flex flex-wrap gap-3">
        <x-button :href="route('projects.index')" variant="ghost">← Back to projects</x-button>
        <x-button :href="route('giving.create')" variant="secondary">Record project giving</x-button>
    </div>
</x-app-layout>
