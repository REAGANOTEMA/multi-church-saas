@php
    $church = $church ?? null;
    $summary = $summary ?? [];
    $giving = $giving ?? ['labels' => [], 'values' => [], 'empty' => true, 'message' => 'No data available.'];
    $categories = $categories ?? ['rows' => [], 'empty' => true, 'message' => 'No data available.'];
    $currency = $church?->currency ?? 'UGX';
    $maxValue = ! $giving['empty'] ? max($giving['values']) : 0;
@endphp

<x-app-layout title="Finance report">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Reports</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Finance report</h2>
            <p class="mt-2 text-sm text-ink/55">Giving totals and category distribution from completed records.</p>
        </div>
        <x-button :href="url('/reports')" variant="secondary" size="sm">All reports</x-button>
    </div>

    <section class="mt-7 grid gap-4 sm:grid-cols-2">
        <x-stat-card label="Total giving" :value="number_format((float) ($summary['giving_total'] ?? 0), 0)" :hint="$currency.' · all completed gifts'" tone="dark" />
        <x-stat-card label="This month" :value="number_format((float) ($summary['giving_this_month'] ?? 0), 0)" :hint="$currency.' · current calendar month'" tone="gold" />
    </section>

    <section class="mt-8 grid gap-6 lg:grid-cols-[1.1fr_0.9fr] lg:items-start">
        <x-card title="Giving trend" eyebrow="12 months" description="Each month is calculated from giving_records for this church.">
            @if ($giving['empty'])
                <x-alert type="info" :message="$giving['message']" />
                <div class="mt-5">
                    <x-empty-state compact title="Zero values across all months" description="The table remains available with zeros until completed gifts are recorded." />
                </div>
            @endif
            <x-table :columns="['Month', 'Amount', 'Share']" caption="Monthly giving totals" dense>
                @foreach ($giving['labels'] as $index => $label)
                    <tr class="hover:bg-parchment/30">
                        <td class="px-3 py-3 text-ink/60">{{ \Illuminate\Support\Carbon::parse($label)->format('M Y') }}</td>
                        <td class="px-3 py-3 font-medium text-navy">{{ $currency }} {{ number_format((float) $giving['values'][$index], 2) }}</td>
                        <td class="px-3 py-3">
                            <div class="h-1.5 w-full bg-parchment">
                                <div class="h-full bg-gold" style="width: {{ $maxValue > 0 ? round(((float) $giving['values'][$index] / $maxValue) * 100) : 0 }}%"></div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>
        </x-card>

        <x-card title="By category" eyebrow="Stewardship" description="Completed gifts grouped by category.">
            @if ($categories['empty'])
                <x-empty-state compact :title="$categories['message']" description="Category totals remain zero until giving is recorded." />
            @else
                <x-table :columns="['Category', 'Gifts', 'Amount']" caption="Giving by category" dense>
                    @foreach ($categories['rows'] as $row)
                        <tr class="hover:bg-parchment/30">
                            <td class="px-3 py-3 font-medium capitalize text-navy">{{ $row['label'] }}</td>
                            <td class="px-3 py-3 text-ink/60">{{ number_format($row['count']) }}</td>
                            <td class="px-3 py-3 text-ink/70">{{ $currency }} {{ number_format($row['value'], 2) }}</td>
                        </tr>
                    @endforeach
                </x-table>
            @endif
        </x-card>
    </section>
</x-app-layout>
