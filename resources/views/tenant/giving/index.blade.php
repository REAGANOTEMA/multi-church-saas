@php
    $records = $records ?? collect();
    $summary = $summary ?? [];
    $search = $search ?? '';
    $categories = $summary['giving_by_category'] ?? [];
    $maxCategory = $categories ? max($categories) : 0;
@endphp

<x-app-layout title="Giving">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Stewardship</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Giving records</h2>
        </div>
        <x-button :href="route('giving.create')">Record giving</x-button>
    </div>

    <section class="mt-7 grid gap-4 sm:grid-cols-3">
        <x-stat-card label="This month" :value="number_format((float) ($summary['giving_this_month'] ?? 0), 0)" hint="UGX · completed gifts" />
        <x-stat-card label="All time" :value="number_format((float) ($summary['giving_total'] ?? 0), 0)" hint="Total recorded giving" tone="gold" />
        <x-stat-card label="Members" :value="number_format($summary['members'] ?? 0)" hint="In your church directory" tone="emerald" />
    </section>

    <section class="mt-8 grid gap-6 lg:grid-cols-[1.25fr_0.75fr] lg:items-start">
        <x-card title="Recent records" eyebrow="Ledger" :padded="false">
            <x-slot:actions>
                <form method="GET" action="{{ route('giving.index') }}" class="flex flex-wrap gap-2" role="search">
                    <label for="search" class="sr-only">Search giving records</label>
                    <input id="search" type="search" name="search" value="{{ $search }}" placeholder="Donor or receipt no." class="w-48 rounded-[2px] border border-navy/15 bg-white px-3 py-2 text-sm focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15">
                    <x-button type="submit" size="sm">Search</x-button>
                </form>
            </x-slot:actions>

            @if ($records->count())
                <x-table :columns="['Donor', 'Category', 'Amount', 'Given at', 'Status', '']" caption="Giving records" dense>
                    @foreach ($records as $record)
                        <tr class="hover:bg-parchment/30">
                            <td class="px-3 py-4">
                                <span class="block font-medium text-navy">{{ $record->is_anonymous ? 'Anonymous' : ($record->donor_name ?? $record->member?->fullName() ?? 'Unknown donor') }}</span>
                                <span class="mt-0.5 block font-mono text-xs text-ink/50">{{ $record->receipt_no ?? '—' }}</span>
                            </td>
                            <td class="px-3 py-4 capitalize text-ink/65">{{ $record->category ?? '—' }}</td>
                            <td class="px-3 py-4 font-medium text-navy">{{ $record->currency ?? 'UGX' }} {{ number_format((float) $record->amount, 0) }}</td>
                            <td class="px-3 py-4 text-ink/60">{{ $record->given_at?->format('j M Y') ?? '—' }}</td>
                            <td class="px-3 py-4">
                                <x-badge :tone="$record->status === 'completed' ? 'emerald' : 'gold'">{{ ucfirst($record->status ?? 'pending') }}</x-badge>
                            </td>
                            <td class="px-3 py-4 text-right">
                                <a class="text-xs font-semibold text-navy hover:text-gold" href="{{ route('giving.receipt', $record) }}">Receipt</a>
                            </td>
                        </tr>
                    @endforeach
                </x-table>
                <div class="border-t border-navy/10 px-5 py-4">
                    {{ $records->withQueryString()->links() }}
                </div>
            @else
                <div class="p-6">
                    <x-empty-state :title="$search !== '' ? 'No records match your search' : 'No giving recorded yet'" :description="$search !== '' ? 'Try a different donor name or receipt number.' : 'Record your first gift to start building a clear stewardship ledger.'">
                        <x-slot:action><x-button :href="route('giving.create')" size="sm">Record giving</x-button></x-slot:action>
                    </x-empty-state>
                </div>
            @endif
        </x-card>

        <div class="space-y-6">
            <x-card title="By category" eyebrow="Overview">
                @if ($categories)
                    <div class="space-y-4">
                        @foreach ($categories as $category => $amount)
                            <div>
                                <div class="flex justify-between text-xs"><span class="capitalize text-navy">{{ $category ?: 'Uncategorised' }}</span><span class="text-ink/55">{{ number_format((float) $amount, 0) }}</span></div>
                                <div class="mt-2 h-1.5 bg-parchment"><div class="h-full bg-gold" style="width: {{ $maxCategory > 0 ? round(((float) $amount / $maxCategory) * 100) : 0 }}%"></div></div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-ink/55">Category totals will appear once giving is recorded.</p>
                @endif
            </x-card>

            <x-card title="Tithe estimator" eyebrow="Optional" description="A voluntary guide based on your declared income.">
                <form data-estimator class="space-y-4">
                    @csrf
                    <x-form-input name="amount" type="number" label="Income amount" :value="old('amount')" min="0" step="0.01" required />
                    <x-form-select name="frequency" label="Frequency" :options="['weekly' => 'Weekly', 'biweekly' => 'Bi-weekly', 'monthly' => 'Monthly', 'quarterly' => 'Quarterly', 'annual' => 'Annual']" :value="old('frequency', 'monthly')" required />
                    <x-button type="submit" size="sm">Estimate</x-button>
                    <p data-estimator-loading hidden class="text-xs text-ink/50">Calculating…</p>
                </form>
                <div data-estimator-result class="mt-5 hidden rounded-[2px] border border-emerald/20 bg-emerald/5 p-4 text-sm">
                    <p class="font-semibold text-emerald">Estimated tithe: <span data-estimator-tithe></span></p>
                    <p class="mt-2 text-xs leading-6 text-ink/60" data-estimator-note></p>
                </div>
                <p data-estimator-error class="mt-4 hidden text-xs text-red-700">We could not calculate an estimate. Please try again.</p>
            </x-card>
        </div>
    </section>

    <script>
        (function () {
            var form = document.querySelector('form[data-estimator]');
            if (!form) return;
            var loading = form.querySelector('[data-estimator-loading]');
            var result = document.querySelector('[data-estimator-result]');
            var error = document.querySelector('[data-estimator-error]');
            var tithe = document.querySelector('[data-estimator-tithe]');
            var note = document.querySelector('[data-estimator-note]');

            form.addEventListener('submit', function (event) {
                event.preventDefault();
                loading.hidden = false;
                error.classList.add('hidden');
                var token = form.querySelector('input[name="_token"]').value;
                var amount = form.querySelector('[name="amount"]').value;
                var frequency = form.querySelector('[name="frequency"]').value;

                fetch('{{ route('giving.estimate') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    body: JSON.stringify({ amount: amount, frequency: frequency })
                })
                .then(function (response) {
                    if (!response.ok) throw new Error('Estimate failed');
                    return response.json();
                })
                .then(function (data) {
                    tithe.textContent = (data.currency || '') + ' ' + Number(data.expected_tithe || 0).toLocaleString();
                    note.textContent = data.note || '';
                    result.classList.remove('hidden');
                })
                .catch(function () {
                    result.classList.add('hidden');
                    error.classList.remove('hidden');
                })
                .finally(function () {
                    loading.hidden = true;
                });
            });
        })();
    </script>
</x-app-layout>
