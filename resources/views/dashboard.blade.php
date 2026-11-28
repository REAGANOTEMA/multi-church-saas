@php
    $report = $report ?? [];
    $categories = $report['giving_by_category'] ?? [];
    $maxCategory = $categories ? max($categories) : 0;
    $subscription = $report['subscription'] ?? null;
    $quickActions = [
        ['route' => 'members.create', 'label' => 'Add a member', 'description' => 'Grow your church directory.', 'paths' => ['M16 19v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 17.5V19', 'M10 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Z', 'M17 8h4M19 6v4']],
        ['route' => 'giving.create', 'label' => 'Record giving', 'description' => 'Tithes, offerings and projects.', 'paths' => ['M12 3v18', 'M16 7.5c0-1.7-1.8-2.8-4-2.8S8 5.8 8 7.5s1.8 2.6 4 3 4 1.3 4 3.1-1.8 3-4 3-4-1.2-4-3']],
        ['route' => 'sermons.create', 'label' => 'Add a sermon', 'description' => 'Archive the message and notes.', 'paths' => ['M5 4h11a2 2 0 0 1 2 2v14H7a2 2 0 0 1-2-2V4Z', 'M9 8h6M9 12h6M9 16h4']],
        ['route' => 'events.create', 'label' => 'Plan an event', 'description' => 'Services, meetings and outreach.', 'paths' => ['M7 3v3M17 3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v14H4V6a1 1 0 0 1 1-1Z']],
        ['route' => 'projects.create', 'label' => 'Open a project', 'description' => 'Track a ministry goal.', 'paths' => ['M4 20h16M6 20V9l6-5 6 5v11']],
        ['route' => 'bookstore.index', 'label' => 'Visit bookstore', 'description' => 'Books and teaching materials.', 'paths' => ['M4 5h6a2 2 0 0 1 2 2v13a2 2 0 0 0-2-2H4V5ZM20 5h-6a2 2 0 0 0-2 2v13a2 2 0 0 1 2-2h6V5Z']],
    ];
@endphp

<x-app-layout title="Dashboard">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-gold">{{ $church?->name ?? 'Church workspace' }}</p>
            <h2 class="mt-2 font-display text-3xl text-navy sm:text-4xl">A clear view of your ministry.</h2>
        </div>
        <p class="text-sm text-ink/55">{{ now()->format('l, j F Y') }}</p>
    </div>

    <section class="mt-9 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Members" :value="number_format($report['members'] ?? 0)" hint="People in your church directory">
            <x-slot:icon><svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M16 19v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 17.5V19M10 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Z"/></svg></x-slot:icon>
        </x-stat-card>
        <x-stat-card label="Sermons" :value="number_format($report['sermons'] ?? 0)" hint="Messages in your archive" tone="gold">
            <x-slot:icon><svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M5 4h11a2 2 0 0 1 2 2v14H7a2 2 0 0 1-2-2V4Z"/></svg></x-slot:icon>
        </x-stat-card>
        <x-stat-card label="Upcoming events" :value="number_format($report['upcoming_events'] ?? 0)" hint="Scheduled ahead" tone="emerald">
            <x-slot:icon><svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M7 3v3M17 3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v14H4V6a1 1 0 0 1 1-1Z"/></svg></x-slot:icon>
        </x-stat-card>
        <x-stat-card label="Giving this month" :value="number_format((float) ($report['giving_this_month'] ?? 0), 0)" :hint="($church?->currency ?? 'UGX').' · completed gifts'" tone="dark">
            <x-slot:icon><svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M12 3v18M16 7.5c0-1.7-1.8-2.8-4-2.8S8 5.8 8 7.5s1.8 2.6 4 3 4 1.3 4 3.1-1.8 3-4 3-4-1.2-4-3"/></svg></x-slot:icon>
        </x-stat-card>
    </section>

    <section class="mt-8 grid gap-6 lg:grid-cols-[1.15fr_0.85fr]">
        <x-card title="Giving by category" eyebrow="Stewardship" description="A simple view of completed gifts across your church.">
            @if (count($categories))
                <div class="space-y-5">
                    @foreach ($categories as $category => $amount)
                        <div>
                            <div class="flex items-baseline justify-between gap-4 text-sm">
                                <span class="font-medium capitalize text-navy">{{ $category ?: 'Uncategorised' }}</span>
                                <span class="text-ink/60">{{ number_format((float) $amount, 0) }} {{ $church?->currency ?? 'UGX' }}</span>
                            </div>
                            <div class="mt-2 h-2 w-full overflow-hidden rounded-[1px] bg-parchment">
                                <div class="h-full bg-emerald" style="width: {{ $maxCategory > 0 ? round(((float) $amount / $maxCategory) * 100) : 0 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="rule-gold mt-7 flex items-center justify-between pt-5 text-sm">
                    <span class="text-ink/60">Total recorded</span>
                    <span class="font-display text-xl text-navy">{{ number_format((float) ($report['giving_total'] ?? 0), 0) }} {{ $church?->currency ?? 'UGX' }}</span>
                </div>
            @else
                <x-empty-state compact title="No giving recorded yet" description="Once gifts are recorded they will appear here, grouped by category.">
                    <x-slot:action><x-button :href="route('giving.create')" size="sm">Record giving</x-button></x-slot:action>
                </x-empty-state>
            @endif
        </x-card>

        <x-card title="Your subscription" eyebrow="Plan" description="Currently active on this workspace.">
            @if ($subscription)
                <div class="space-y-4 text-sm">
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-ink/55">Plan</span>
                        <span class="font-semibold text-navy">{{ $subscription->plan?->name ?? '—' }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-ink/55">Status</span>
                        <x-badge :tone="in_array($subscription->status, ['active', 'trial', 'grace']) ? 'emerald' : 'rose'">{{ ucfirst($subscription->status) }}</x-badge>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-ink/55">Cycle</span>
                        <span class="capitalize text-navy">{{ $subscription->billing_cycle }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-ink/55">Ends</span>
                        <span class="text-navy">{{ $subscription->ends_at?->format('j M Y') ?? '—' }}</span>
                    </div>
                </div>
            @else
                <x-empty-state compact title="No active subscription" description="Choose a plan to unlock all ministry modules.">
                    <x-slot:action><x-button :href="route('subscribe')" size="sm">View plans</x-button></x-slot:action>
                </x-empty-state>
            @endif
        </x-card>
    </section>

    <section class="mt-10">
        <x-section-heading eyebrow="Quick actions" title="What would you like to do?" />
        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($quickActions as $action)
                <a href="{{ route($action['route']) }}" class="group flex items-start gap-4 rounded-[2px] border border-navy/10 bg-white/85 p-5 folio-shadow transition-colors hover:border-gold/60 hover:bg-white">
                    <span class="grid size-10 shrink-0 place-items-center rounded-[2px] bg-parchment text-navy transition-colors group-hover:bg-navy group-hover:text-gold">
                        <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                            @foreach ($action['paths'] as $path)
                                <path d="{{ $path }}" stroke-linecap="round" stroke-linejoin="round"/>
                            @endforeach
                        </svg>
                    </span>
                    <span>
                        <span class="block font-display text-lg text-navy">{{ $action['label'] }}</span>
                        <span class="mt-1 block text-xs text-ink/55">{{ $action['description'] }}</span>
                    </span>
                </a>
            @endforeach
        </div>
    </section>
</x-app-layout>
