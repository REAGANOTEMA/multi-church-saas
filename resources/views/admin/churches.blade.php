@php
    $churches = $churches ?? collect();
    $search = $search ?? '';
@endphp

<x-app-layout title="Churches">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Platform admin</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Churches</h2>
        </div>
        <p class="text-sm text-ink/55">{{ $churches->total() }} workspace{{ $churches->total() === 1 ? '' : 's' }} found</p>
    </div>

    <x-card :padded="false" class="mt-7">
        <x-slot:actions>
            <form method="GET" action="{{ route('admin.churches') }}" class="flex flex-wrap gap-2" role="search">
                <label for="search" class="sr-only">Search churches</label>
                <input id="search" type="search" name="search" value="{{ $search }}" placeholder="Search name or email" class="w-56 rounded-[2px] border border-navy/15 bg-white px-3 py-2 text-sm focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15">
                <x-button type="submit" size="sm">Search</x-button>
                @if ($search !== '')
                    <x-button :href="route('admin.churches')" variant="ghost" size="sm">Clear</x-button>
                @endif
            </form>
        </x-slot:actions>

        @if ($churches->count())
            <x-table :columns="['Church', 'Email', 'Status', 'Plan', 'Registered', 'Actions']" caption="Church workspaces">
                @foreach ($churches as $church)
                    <tr class="hover:bg-parchment/30">
                        <td class="px-3 py-4">
                            <span class="block font-medium text-navy">{{ $church->name }}</span>
                            <span class="mt-0.5 block text-xs text-ink/50">{{ $church->city ?: '-' }}{{ $church->country ? ', '.$church->country : '' }}</span>
                        </td>
                        <td class="px-3 py-4 text-ink/65">{{ $church->email }}</td>
                        <td class="px-3 py-4">
                            <x-badge :tone="match ($church->status) { 'active' => 'emerald', 'pending' => 'gold', 'suspended' => 'rose', default => 'slate' }">{{ ucfirst($church->status ?? 'unknown') }}</x-badge>
                        </td>
                        <td class="px-3 py-4 text-ink/65">{{ $church->activeSubscription?->plan?->name ?? 'No active plan' }}</td>
                        <td class="px-3 py-4 text-ink/60">{{ $church->created_at?->format('j M Y') ?? '-' }}</td>
                        <td class="px-3 py-4">
                            <div class="flex flex-wrap gap-2">
                                @if ($church->status !== 'active')
                                    <form method="POST" action="{{ route('admin.churches.approve', $church) }}">
                                        @csrf
                                        <x-button type="submit" variant="emerald" size="sm">Approve</x-button>
                                    </form>
                                @endif
                                @if ($church->status !== 'suspended')
                                    <form method="POST" action="{{ route('admin.churches.suspend', $church) }}">
                                        @csrf
                                        <x-button type="submit" variant="danger" size="sm" onclick="return confirm('Suspend this church?')">Suspend</x-button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            <div class="border-t border-navy/10 px-5 py-4">
                {{ $churches->withQueryString()->links() }}
            </div>
        @else
            <div class="p-6">
                <x-empty-state title="No churches found" description="Try a different search term, or check back once a new church has registered." />
            </div>
        @endif
    </x-card>
</x-app-layout>
