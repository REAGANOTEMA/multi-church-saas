@php
    $members = $members ?? collect();
    $search = $search ?? '';
@endphp

<x-app-layout title="Members">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Church directory</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Members</h2>
        </div>
        <div class="flex flex-wrap gap-3">
            <x-button :href="route('members.import.form')" variant="secondary">Import CSV</x-button>
            <x-button :href="route('members.create')">Add member</x-button>
        </div>
    </div>

    <x-card class="mt-7" :padded="false">
        <x-slot:actions>
            <form method="GET" action="{{ route('members.index') }}" class="flex flex-wrap gap-2" role="search">
                <label for="search" class="sr-only">Search members</label>
                <input id="search" type="search" name="search" value="{{ $search }}" placeholder="Name or phone" class="w-56 rounded-[2px] border border-navy/15 bg-white px-3 py-2 text-sm focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15">
                <x-button type="submit" size="sm">Search</x-button>
            </form>
        </x-slot:actions>

        @if ($members->count())
            <x-table :columns="['Member', 'Contact', 'Status', 'Joined', 'Actions']" caption="Church members">
                @foreach ($members as $member)
                    <tr class="hover:bg-parchment/30">
                        <td class="px-3 py-4">
                            <a href="{{ route('members.show', $member) }}" class="font-medium text-navy hover:text-gold">{{ $member->fullName() }}</a>
                            <span class="mt-0.5 block text-xs text-ink/50">{{ $member->member_no ?? '-' }}</span>
                        </td>
                        <td class="px-3 py-4 text-ink/65">
                            <span class="block">{{ $member->email ?? '-' }}</span>
                            <span class="block text-xs text-ink/50">{{ $member->phone ?? '' }}</span>
                        </td>
                        <td class="px-3 py-4">
                            <x-badge :tone="($member->membership_status ?? '') === 'active' ? 'emerald' : 'slate'">{{ ucfirst($member->membership_status ?? 'unknown') }}</x-badge>
                        </td>
                        <td class="px-3 py-4 text-ink/60">{{ $member->joined_at?->format('j M Y') ?? '-' }}</td>
                        <td class="px-3 py-4">
                            <div class="flex flex-wrap gap-3 text-xs">
                                <a class="font-semibold text-navy hover:text-gold" href="{{ route('members.show', $member) }}">View</a>
                                <a class="font-semibold text-navy hover:text-gold" href="{{ route('members.edit', $member) }}">Edit</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            <div class="border-t border-navy/10 px-5 py-4">
                {{ $members->withQueryString()->links() }}
            </div>
        @else
            <div class="p-6">
                <x-empty-state :title="$search !== '' ? 'No members match your search' : 'Your directory is empty'" :description="$search !== '' ? 'Try another name or phone number.' : 'Add your first member or import an existing list to begin.'">
                    <x-slot:action>
                        <div class="flex flex-wrap justify-center gap-3">
                            <x-button :href="route('members.create')" size="sm">Add member</x-button>
                            <x-button :href="route('members.import.form')" variant="secondary" size="sm">Import CSV</x-button>
                        </div>
                    </x-slot:action>
                </x-empty-state>
            </div>
        @endif
    </x-card>
</x-app-layout>
