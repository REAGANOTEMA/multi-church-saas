@php
    $plans = $plans ?? collect();
    $days = $days ?? collect();
    $completedOn = $completedOn ?? [];
    $summary = $summary ?? [];
    $totalCompleted = $totalCompleted ?? 0;
    $totalDays = $plans->sum(fn ($plan) => $days->get($plan->id, collect())->count());
@endphp

<x-app-layout :title="'Devotionals'">
    <div class="flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.24em] text-gold">Kingdom Connect</p>
            <h2 class="mt-2 font-display text-3xl text-navy sm:text-4xl">A rule of life for reading.</h2>
            <p class="mt-3 max-w-2xl text-sm leading-7 text-ink/60">Follow the church reading plans and keep a simple, honest record of each day.</p>
        </div>
        <x-button :href="route('fellowship.index')" variant="secondary" size="sm">Fellowship feed</x-button>
    </div>

    <section class="mt-8 grid gap-4 sm:grid-cols-3">
        <x-stat-card label="Reading plans" :value="number_format($plans->total())" hint="Available in this church" />
        <x-stat-card label="Your completed days" :value="number_format($totalCompleted)" hint="Recorded progress" tone="gold" />
        <x-stat-card label="Days provided" :value="number_format($totalDays)" hint="Across displayed plans" tone="emerald" />
    </section>

    <div class="mt-8 space-y-6">
        @forelse ($plans as $plan)
            @php
                $planDays = $days->get($plan->id, collect());
                $planSummary = $summary[$plan->id] ?? ['completed' => 0, 'total' => $planDays->count()];
                $percentage = $planSummary['total'] > 0 ? min(100, round(($planSummary['completed'] / $planSummary['total']) * 100)) : 0;
            @endphp
            <x-card :title="$plan->title" eyebrow="Reading plan" :description="$plan->description ?: 'No description recorded.'">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-navy/10 pb-5">
                    <p class="text-sm text-ink/60">
                        {{ $planSummary['completed'] }} of {{ $planSummary['total'] }} days complete
                        <span class="mx-2 text-navy/20">·</span>
                        {{ $plan->start_date?->format('j M Y') ?? 'No start date' }}
                    </p>
                    <p class="font-display text-2xl text-navy">{{ $percentage }}%</p>
                </div>

                <div class="mt-5 h-1.5 w-full overflow-hidden rounded-[1px] bg-parchment" role="progressbar" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
                    <div class="h-full bg-gold" style="width: {{ $percentage }}%"></div>
                </div>

                @if ($planDays->count())
                    <div class="mt-6 grid gap-3 sm:grid-cols-2">
                        @foreach ($planDays as $day)
                            @php
                                $completedKey = $plan->id.':'.$day->day_number;
                                $isComplete = isset($completedOn[$completedKey]);
                            @endphp
                            <div class="rounded-[2px] border border-navy/10 bg-white/70 p-4">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-gold">Day {{ $day->day_number }}</p>
                                        <p class="mt-1 font-display text-lg text-navy">{{ $day->reading }}</p>
                                    </div>
                                    @if ($isComplete)
                                        <x-badge tone="emerald">{{ $completedOn[$completedKey] }}</x-badge>
                                    @endif
                                </div>

                                @if ($day->reflection)
                                    <p class="mt-3 text-sm leading-6 text-ink/65">{{ $day->reflection }}</p>
                                @endif

                                <div class="mt-4">
                                    @if ($isComplete)
                                        <x-button type="button" variant="secondary" size="sm" disabled>Completed</x-button>
                                    @else
                                        <form method="POST" action="{{ route('devotionals.complete', [$plan, $day]) }}">
                                            @csrf
                                            <x-button type="submit" size="sm">Mark complete</x-button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="mt-6">
                        <x-empty-state compact title="No daily readings added" description="Add days to this plan to begin tracking progress." />
                    </div>
                @endif
            </x-card>
        @empty
            <x-card>
                <x-empty-state title="No reading plans yet" description="Reading plans published for this church will appear here with your progress." />
            </x-card>
        @endforelse
    </div>

    @if ($plans->hasPages())
        <div class="mt-6">{{ $plans->links() }}</div>
    @endif
</x-app-layout>
