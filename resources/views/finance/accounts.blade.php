@php
    $accounts = $accounts ?? collect();
    $search = $search ?? '';
@endphp

<x-app-layout title="Chart of accounts">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Finance</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Chart of accounts</h2>
        </div>
        <x-button :href="url('/finance')" variant="secondary" size="sm">Back to finance</x-button>
    </div>

    <x-card class="mt-7" :padded="false" title="Accounts" eyebrow="Ledger structure" description="Accounts are scoped to this church only.">
        <x-slot:actions>
            <form method="GET" action="{{ url('/finance/accounts') }}" class="flex flex-wrap gap-2" role="search">
                <label for="account-search" class="sr-only">Search accounts</label>
                <input id="account-search" type="search" name="search" value="{{ $search }}" placeholder="Code or name" class="w-48 rounded-[2px] border border-navy/15 bg-white px-3 py-2 text-sm focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15">
                <x-button type="submit" size="sm">Search</x-button>
            </form>
        </x-slot:actions>

        @if ($accounts->count())
            <x-table :columns="['Code', 'Account', 'Type', 'Parent', 'Status']" caption="Chart of accounts" dense>
                @foreach ($accounts as $account)
                    <tr class="hover:bg-parchment/30">
                        <td class="px-3 py-3 font-mono text-xs text-ink/60">{{ $account->code }}</td>
                        <td class="px-3 py-3 font-medium text-navy">{{ $account->name }}</td>
                        <td class="px-3 py-3 capitalize text-ink/60">{{ str_replace('_', ' ', $account->account_type ?? '-') }}</td>
                        <td class="px-3 py-3 text-ink/60">{{ $account->parent_id ?? '-' }}</td>
                        <td class="px-3 py-3"><x-badge :tone="$account->is_active ? 'emerald' : 'slate'">{{ $account->is_active ? 'Active' : 'Inactive' }}</x-badge></td>
                    </tr>
                @endforeach
            </x-table>
            <div class="border-t border-navy/10 px-5 py-4">{{ $accounts->withQueryString()->links() }}</div>
        @else
            <div class="p-6">
                <x-empty-state :title="$search !== '' ? 'No accounts match your search' : 'No accounts recorded'" :description="$search !== '' ? 'Try a different code or account name.' : 'Chart of accounts will appear here once finance setup is complete.'" />
            </div>
        @endif
    </x-card>
</x-app-layout>
