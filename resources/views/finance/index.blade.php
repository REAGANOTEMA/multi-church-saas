@php
    $church = $church ?? null;
    $stats = $stats ?? [];
    $pledges = $pledges ?? collect();
    $recurringRuns = $recurringRuns ?? collect();
    $currency = $church?->currency ?? 'UGX';
@endphp

<x-app-layout title="Finance">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">{{ $church?->name ?? 'Church workspace' }}</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Finance & accounting</h2>
            <p class="mt-2 text-sm text-ink/55">Ledger, reconciliation and stewardship commitments drawn from your church records.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-button :href="url('/finance/accounts')" variant="secondary" size="sm">Chart of accounts</x-button>
            <x-button :href="url('/finance/journals')" variant="secondary" size="sm">Journals</x-button>
            <x-button :href="url('/finance/bank')" variant="secondary" size="sm">Bank</x-button>
            <x-button :href="url('/finance/refunds')" variant="secondary" size="sm">Refunds</x-button>
        </div>
    </div>

    @if (session('status'))
        <div class="mt-6"><x-alert type="success">{{ session('status') }}</x-alert></div>
    @endif

    <section class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Chart of accounts" :value="number_format($stats['accounts'] ?? 0)" :hint="number_format($stats['active_accounts'] ?? 0).' accounts active'" />
        <x-stat-card label="Posted journals" :value="number_format($stats['posted_journals'] ?? 0)" :hint="number_format($stats['draft_journals'] ?? 0).' drafts awaiting posting'" tone="gold" />
        <x-stat-card label="Unreconciled bank" :value="number_format($stats['unreconciled_bank'] ?? 0)" hint="Transactions without a reconciliation date" tone="emerald" />
        <x-stat-card label="Pledge balance" :value="number_format((float) ($stats['pledge_balance'] ?? 0), 0)" :hint="$currency.' · '.number_format((float) ($stats['pledge_total'] ?? 0), 0).' pledged'" tone="dark" />
    </section>

    <section class="mt-8 grid gap-6 xl:grid-cols-[1.15fr_0.85fr] xl:items-start">
        <x-card title="Pledges" eyebrow="Commitments" description="Pledges recorded for members of this church.">
            @if ($pledges->count())
                <x-table :columns="['Member', 'Category', 'Pledged', 'Balance', 'Status']" caption="Church pledges" dense>
                    @foreach ($pledges as $pledge)
                        <tr class="hover:bg-parchment/30">
                            <td class="px-3 py-3 font-medium text-navy">{{ $pledge->member?->fullName() ?? 'Member unavailable' }}</td>
                            <td class="px-3 py-3 capitalize text-ink/60">{{ $pledge->category ?? '—' }}</td>
                            <td class="px-3 py-3 text-ink/70">{{ $currency }} {{ number_format((float) $pledge->amount, 0) }}</td>
                            <td class="px-3 py-3 text-navy">{{ $currency }} {{ number_format((float) $pledge->balance, 0) }}</td>
                            <td class="px-3 py-3"><x-badge :tone="$pledge->status === 'fulfilled' ? 'emerald' : 'gold'">{{ ucfirst($pledge->status ?? 'outstanding') }}</x-badge></td>
                        </tr>
                    @endforeach
                </x-table>
            @else
                <x-empty-state compact title="No pledges recorded" description="Member pledges and their balances will appear here once added." />
            @endif
        </x-card>

        <div class="space-y-6">
            <x-card title="Recurring giving runs" eyebrow="Scheduled" description="The most recent runs from your recurring giving schedule.">
                @if ($recurringRuns->count())
                    <x-table :columns="['Due', 'Category', 'Amount', 'Status']" caption="Recurring giving runs" dense>
                        @foreach ($recurringRuns as $run)
                            <tr class="hover:bg-parchment/30">
                                <td class="px-3 py-3 text-ink/70">{{ $run->due_at ? \Illuminate\Support\Carbon::parse($run->due_at)->format('j M Y') : '—' }}</td>
                                <td class="px-3 py-3 capitalize text-navy">{{ $run->category ?? '—' }}</td>
                                <td class="px-3 py-3 text-ink/70">{{ $run->currency ?? 'UGX' }} {{ number_format((float) $run->amount, 0) }}</td>
                                <td class="px-3 py-3"><x-badge :tone="$run->status === 'completed' ? 'emerald' : 'gold'">{{ ucfirst($run->status ?? 'pending') }}</x-badge></td>
                            </tr>
                        @endforeach
                    </x-table>
                @else
                    <x-empty-state compact title="No recurring runs" description="Scheduled giving runs will appear here after they are created." />
                @endif
            </x-card>

            <x-card title="Accounting control" eyebrow="Overview" description="Active recurring mandates currently on file.">
                <p class="font-display text-4xl text-navy">{{ number_format($stats['active_recurring'] ?? 0) }}</p>
                <p class="mt-2 text-sm text-ink/55">Active recurring giving mandates</p>
                <p class="mt-4 text-sm text-ink/55">{{ number_format($stats['pending_refunds'] ?? 0) }} refunds awaiting processing.</p>
            </x-card>
        </div>
    </section>
</x-app-layout>
