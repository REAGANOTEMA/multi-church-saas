@php
    $transactions = $transactions ?? collect();
    $totals = $totals ?? null;
    $accounts = $accounts ?? collect();
@endphp

<x-app-layout title="Bank reconciliation">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Finance</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Bank transactions</h2>
            <p class="mt-2 text-sm text-ink/55">Review recorded bank activity and reconciliation status.</p>
        </div>
        <x-button :href="url('/finance')" variant="secondary" size="sm">Back to finance</x-button>
    </div>

    <section class="mt-7 grid gap-4 sm:grid-cols-3">
        <x-stat-card label="Money in" :value="number_format((float) ($totals->money_in ?? 0), 0)" hint="Recorded incoming bank transactions" tone="emerald" />
        <x-stat-card label="Money out" :value="number_format((float) ($totals->money_out ?? 0), 0)" hint="Recorded outgoing bank transactions" tone="gold" />
        <x-stat-card label="Unreconciled" :value="number_format(collect($transactions->items())->filter(fn ($row) => ! $row->reconciled_at)->count())" hint="On the current page" tone="dark" />
    </section>

    <x-card class="mt-8" :padded="false" title="Reconciliation list" eyebrow="Bank">
        @if ($transactions->count())
            <x-table :columns="['Date', 'Description', 'Account', 'Amount', 'Direction', 'Reference', 'Reconciled']" caption="Bank transactions" dense>
                @foreach ($transactions as $transaction)
                    <tr class="hover:bg-parchment/30">
                        <td class="px-3 py-3 text-ink/70">{{ $transaction->transaction_date ? \Illuminate\Support\Carbon::parse($transaction->transaction_date)->format('j M Y') : '—' }}</td>
                        <td class="px-3 py-3 font-medium text-navy">{{ $transaction->description }}</td>
                        <td class="px-3 py-3 text-ink/60">{{ $transaction->account_id ? ($accounts[$transaction->account_id] ?? 'Account '.$transaction->account_id) : '—' }}</td>
                        <td class="px-3 py-3 text-ink/70">{{ number_format((float) $transaction->amount, 2) }}</td>
                        <td class="px-3 py-3 capitalize text-ink/60">{{ $transaction->direction }}</td>
                        <td class="px-3 py-3 font-mono text-xs text-ink/50">{{ $transaction->reference ?: '—' }}</td>
                        <td class="px-3 py-3"><x-badge :tone="$transaction->reconciled_at ? 'emerald' : 'gold'">{{ $transaction->reconciled_at ? 'Reconciled' : 'Pending' }}</x-badge></td>
                    </tr>
                @endforeach
            </x-table>
            <div class="border-t border-navy/10 px-5 py-4">{{ $transactions->links() }}</div>
        @else
            <div class="p-6">
                <x-empty-state title="No bank transactions" description="Imported or recorded bank activity will appear here for reconciliation." />
            </div>
        @endif
    </x-card>
</x-app-layout>
