@php
    $church = $church ?? null;
    $membership = $membership ?? ['labels' => [], 'values' => [], 'empty' => true, 'message' => 'No data available.', 'total' => 0, 'active' => 0];
    $attendance = $attendance ?? ['labels' => [], 'values' => [], 'empty' => true, 'message' => 'No data available.', 'total' => 0];
    $events = $events ?? ['rows' => [], 'empty' => true, 'message' => 'No data available.'];
    $projects = $projects ?? ['rows' => [], 'empty' => true, 'message' => 'No data available.'];
    $subscriptions = $subscriptions ?? ['labels' => [], 'values' => [], 'empty' => true, 'message' => 'No data available.', 'invoices' => []];
@endphp

<x-app-layout title="Church report">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Reports</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Membership & ministry report</h2>
            <p class="mt-2 text-sm text-ink/55">Growth, attendance, participation, projects and billing health for this church.</p>
        </div>
        <x-button :href="url('/reports')" variant="secondary" size="sm">All reports</x-button>
    </div>

    <section class="mt-7 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Members" :value="number_format($membership['total'] ?? 0)" hint="Records in the directory" />
        <x-stat-card label="Active members" :value="number_format($membership['active'] ?? 0)" hint="Membership status active" tone="emerald" />
        <x-stat-card label="Attendance" :value="number_format($attendance['total'] ?? 0)" hint="Check-ins recorded" tone="gold" />
        <x-stat-card label="Paid invoices" :value="number_format(collect($subscriptions['invoices'] ?? [])->where('status', 'paid')->sum('count'))" hint="Subscription invoices paid" tone="dark" />
    </section>

    <section class="mt-8 grid gap-6 lg:grid-cols-2 lg:items-start">
        <x-card title="Membership growth" eyebrow="12 months" description="New member records by join month.">
            @if ($membership['empty'])
                <x-alert type="info" :message="$membership['message']" />
            @endif
            <x-table :columns="['Month', 'New members']" caption="Monthly membership growth" dense>
                @foreach ($membership['labels'] as $index => $label)
                    <tr class="hover:bg-parchment/30">
                        <td class="px-3 py-3 text-ink/60">{{ \Illuminate\Support\Carbon::parse($label)->format('M Y') }}</td>
                        <td class="px-3 py-3 font-medium text-navy">{{ number_format($membership['values'][$index]) }}</td>
                    </tr>
                @endforeach
            </x-table>
        </x-card>

        <x-card title="Attendance" eyebrow="12 months" description="Check-ins recorded each month.">
            @if ($attendance['empty'])
                <x-alert type="info" :message="$attendance['message']" />
            @endif
            <x-table :columns="['Month', 'Check-ins']" caption="Monthly attendance" dense>
                @foreach ($attendance['labels'] as $index => $label)
                    <tr class="hover:bg-parchment/30">
                        <td class="px-3 py-3 text-ink/60">{{ \Illuminate\Support\Carbon::parse($label)->format('M Y') }}</td>
                        <td class="px-3 py-3 font-medium text-navy">{{ number_format($attendance['values'][$index]) }}</td>
                    </tr>
                @endforeach
            </x-table>
        </x-card>
    </section>

    <section class="mt-8 grid gap-6 lg:grid-cols-2 lg:items-start">
        <x-card title="Event participation" eyebrow="Events" description="Registrations and check-ins by event.">
            @if ($events['empty'])
                <x-empty-state compact :title="$events['message']" description="Event participation will appear here after registrations are recorded." />
            @else
                <x-table :columns="['Event', 'Registered', 'Attended']" caption="Event participation" dense>
                    @foreach ($events['rows'] as $row)
                        <tr class="hover:bg-parchment/30">
                            <td class="px-3 py-3 font-medium text-navy">{{ $row['title'] }}</td>
                            <td class="px-3 py-3 text-ink/60">{{ number_format($row['registrations']) }}</td>
                            <td class="px-3 py-3 text-ink/70">{{ number_format($row['attended']) }}</td>
                        </tr>
                    @endforeach
                </x-table>
            @endif
        </x-card>

        <x-card title="Project funding" eyebrow="Projects" description="Raised amounts compared with recorded targets.">
            @if ($projects['empty'])
                <x-empty-state compact :title="$projects['message']" description="Project funding will appear here after projects are created." />
            @else
                <x-table :columns="['Project', 'Target', 'Raised', 'Progress']" caption="Project funding" dense>
                    @foreach ($projects['rows'] as $row)
                        <tr class="hover:bg-parchment/30">
                            <td class="px-3 py-3 font-medium text-navy">{{ $row['title'] }}</td>
                            <td class="px-3 py-3 text-ink/60">{{ $row['currency'] }} {{ number_format($row['target'], 0) }}</td>
                            <td class="px-3 py-3 text-ink/70">{{ $row['currency'] }} {{ number_format($row['raised'], 0) }}</td>
                            <td class="px-3 py-3 text-navy">{{ number_format($row['percent'], 1) }}%</td>
                        </tr>
                    @endforeach
                </x-table>
            @endif
        </x-card>
    </section>

    <x-card class="mt-8" title="Subscription health" eyebrow="Billing" description="Subscription and invoice status counts from the billing tables.">
        @if ($subscriptions['empty'])
            <x-alert type="info" :message="$subscriptions['message']" />
        @endif
        <x-table :columns="['Status', 'Subscriptions', 'Invoices', 'Invoice amount']" caption="Subscription health" dense>
            @foreach ($subscriptions['labels'] as $index => $label)
                @php
                    $invoiceRow = collect($subscriptions['invoices'] ?? [])->firstWhere('status', $label);
                @endphp
                <tr class="hover:bg-parchment/30">
                    <td class="px-3 py-3 font-medium capitalize text-navy">{{ str_replace('_', ' ', $label) }}</td>
                    <td class="px-3 py-3 text-ink/60">{{ number_format($subscriptions['values'][$index]) }}</td>
                    <td class="px-3 py-3 text-ink/60">{{ number_format($invoiceRow['count'] ?? 0) }}</td>
                    <td class="px-3 py-3 text-ink/70">{{ number_format((float) ($invoiceRow['amount'] ?? 0), 2) }}</td>
                </tr>
            @endforeach
        </x-table>
    </x-card>
</x-app-layout>
