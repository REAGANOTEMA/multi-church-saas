@php
    $entries = $entries ?? collect();
    $accountNames = $accountNames ?? collect();
@endphp

<x-app-layout title="Journals">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Finance</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Journal entries</h2>
            <p class="mt-2 text-sm text-ink/55">Recorded entries and their posted lines for this church.</p>
        </div>
        <x-button :href="url('/finance')" variant="secondary" size="sm">Back to finance</x-button>
    </div>

    <div class="mt-7 space-y-6">
        @forelse ($entries as $entry)
            @php
                $debitTotal = $entry->lines->sum(fn ($line) => (float) $line->debit);
                $creditTotal = $entry->lines->sum(fn ($line) => (float) $line->credit);
            @endphp
            <x-card :title="$entry->description" :eyebrow="$entry->entry_no" :description="$entry->entry_date?->format('j M Y')">
                <x-slot:actions>
                    <x-badge :tone="$entry->status === 'posted' ? 'emerald' : 'gold'">{{ ucfirst($entry->status ?? 'draft') }}</x-badge>
                </x-slot:actions>

                @if ($entry->lines->count())
                    <x-table :columns="['Account', 'Memo', 'Debit', 'Credit']" caption="Journal lines for {{ $entry->entry_no }}" dense>
                        @foreach ($entry->lines as $line)
                            <tr class="hover:bg-parchment/30">
                                <td class="px-3 py-3 font-medium text-navy">{{ $accountNames[$line->account_id] ?? 'Account '.$line->account_id }}</td>
                                <td class="px-3 py-3 text-ink/60">{{ $line->memo ?: '-' }}</td>
                                <td class="px-3 py-3 text-ink/70">{{ number_format((float) $line->debit, 2) }}</td>
                                <td class="px-3 py-3 text-ink/70">{{ number_format((float) $line->credit, 2) }}</td>
                            </tr>
                        @endforeach
                        <x-slot:footer>
                            <tr class="text-sm font-semibold text-navy">
                                <td class="px-3 py-3" colspan="2">Totals</td>
                                <td class="px-3 py-3">{{ number_format($debitTotal, 2) }}</td>
                                <td class="px-3 py-3">{{ number_format($creditTotal, 2) }}</td>
                            </tr>
                        </x-slot:footer>
                    </x-table>
                @else
                    <x-empty-state compact title="No lines recorded" description="This journal entry has no lines in the database." />
                @endif
            </x-card>
        @empty
            <x-card title="No journal entries" eyebrow="Ledger">
                <x-empty-state title="Nothing posted yet" description="Journal entries and their lines will appear here once recorded." />
            </x-card>
        @endforelse

        @if ($entries->hasPages())
            <x-card :padded="false">{{ $entries->links() }}</x-card>
        @endif
    </div>
</x-app-layout>
