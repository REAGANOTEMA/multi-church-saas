@php
    $refunds = $refunds ?? collect();
    $summary = $summary ?? [];
@endphp

<x-app-layout title="Refunds">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Finance</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Refunds</h2>
            <p class="mt-2 text-sm text-ink/55">Refunds linked to recorded payment transactions for this church.</p>
        </div>
        <x-button :href="url('/finance')" variant="secondary" size="sm">Back to finance</x-button>
    </div>

    <section class="mt-7 grid gap-4 sm:grid-cols-2">
        <x-stat-card label="Pending refunds" :value="number_format((float) ($summary['pending'] ?? 0), 0)" hint="Amount awaiting processing" tone="gold" />
        <x-stat-card label="Completed refunds" :value="number_format((float) ($summary['completed'] ?? 0), 0)" hint="Amount already returned" tone="emerald" />
    </section>

    <x-card class="mt-8" :padded="false" title="Refund register" eyebrow="Payments">
        @if ($refunds->count())
            <x-table :columns="['Transaction', 'Type', 'Amount', 'Reason', 'Provider reference', 'Status']" caption="Refund register" dense>
                @foreach ($refunds as $refund)
                    <tr class="hover:bg-parchment/30">
                        <td class="px-3 py-3 font-mono text-xs text-ink/60">{{ $refund->transaction_reference ?: 'Transaction '.$refund->id }}</td>
                        <td class="px-3 py-3 capitalize text-ink/60">{{ $refund->transaction_type ?? '—' }}</td>
                        <td class="px-3 py-3 font-medium text-navy">{{ $refund->currency ?? 'UGX' }} {{ number_format((float) $refund->amount, 2) }}</td>
                        <td class="px-3 py-3 text-ink/60">{{ $refund->reason ?: '—' }}</td>
                        <td class="px-3 py-3 font-mono text-xs text-ink/50">{{ $refund->provider_reference ?: '—' }}</td>
                        <td class="px-3 py-3"><x-badge :tone="$refund->status === 'completed' ? 'emerald' : ($refund->status === 'failed' ? 'rose' : 'gold')">{{ ucfirst($refund->status ?? 'pending') }}</x-badge></td>
                    </tr>
                @endforeach
            </x-table>
            <div class="border-t border-navy/10 px-5 py-4">{{ $refunds->links() }}</div>
        @else
            <div class="p-6">
                <x-empty-state title="No refunds recorded" description="Refunds will appear here when linked to a payment transaction." />
            </div>
        @endif
    </x-card>
</x-app-layout>
