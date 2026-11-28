@php
    $church = $church ?? null;
    $summary = $summary ?? [];
    $giving = $giving ?? ['labels' => [], 'values' => [], 'empty' => true, 'message' => 'No data available.'];
    $membership = $membership ?? ['labels' => [], 'values' => [], 'empty' => true, 'message' => 'No data available.'];
    $subscriptions = $subscriptions ?? ['labels' => [], 'values' => [], 'empty' => true, 'message' => 'No data available.'];
    $currency = $church?->currency ?? 'UGX';
@endphp

<x-app-layout title="Reports">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">{{ $church?->name ?? 'Church workspace' }}</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Reports</h2>
            <p class="mt-2 text-sm text-ink/55">Totals are calculated from records in this church workspace.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-button :href="url('/reports/finance')" variant="secondary" size="sm">Finance report</x-button>
            <x-button :href="url('/reports/membership')" variant="secondary" size="sm">Church report</x-button>
        </div>
    </div>

    <section class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Members" :value="number_format($summary['members'] ?? 0)" hint="Directory records" />
        <x-stat-card label="Total giving" :value="number_format((float) ($summary['giving_total'] ?? 0), 0)" :hint="$currency.' · completed gifts'" tone="gold" />
        <x-stat-card label="Attendance this month" :value="number_format($summary['attendance_this_month'] ?? 0)" hint="Check-ins recorded" tone="emerald" />
        <x-stat-card label="Open invoices" :value="number_format($summary['open_invoices'] ?? 0)" hint="Subscription invoices not paid" tone="dark" />
    </section>

    <section class="mt-8 grid gap-6 lg:grid-cols-2 xl:grid-cols-3 xl:items-start">
        <x-card title="Giving trend" eyebrow="12 months" description="Completed giving by month.">
            @if ($giving['empty'])
                <x-empty-state compact :title="$giving['message']" description="Monthly values are shown as zero until gifts are recorded." />
            @else
                <div class="space-y-3">
                    @foreach ($giving['labels'] as $index => $label)
                        <div class="flex items-center justify-between gap-4 text-sm">
                            <span class="text-ink/55">{{ \Illuminate\Support\Carbon::parse($label)->format('M Y') }}</span>
                            <span class="font-medium text-navy">{{ $currency }} {{ number_format((float) $giving['values'][$index], 0) }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-card>

        <x-card title="Membership growth" eyebrow="12 months" description="New member records by join month.">
            @if ($membership['empty'])
                <x-empty-state compact :title="$membership['message']" description="Monthly values are shown as zero until members are added." />
            @else
                <div class="space-y-3">
                    @foreach ($membership['labels'] as $index => $label)
                        <div class="flex items-center justify-between gap-4 text-sm">
                            <span class="text-ink/55">{{ \Illuminate\Support\Carbon::parse($label)->format('M Y') }}</span>
                            <span class="font-medium text-navy">{{ number_format($membership['values'][$index]) }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-card>

        <x-card title="Subscription health" eyebrow="Billing" description="Current subscription statuses for this church.">
            @if ($subscriptions['empty'])
                <x-empty-state compact :title="$subscriptions['message']" description="Status counts are shown as zero until billing records exist." />
            @else
                <div class="space-y-3">
                    @foreach ($subscriptions['labels'] as $index => $label)
                        <div class="flex items-center justify-between gap-4 text-sm">
                            <span class="capitalize text-ink/55">{{ str_replace('_', ' ', $label) }}</span>
                            <span class="font-medium text-navy">{{ number_format($subscriptions['values'][$index]) }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-card>
    </section>
</x-app-layout>
