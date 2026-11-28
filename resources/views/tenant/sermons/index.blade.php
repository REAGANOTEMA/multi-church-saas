@php
    $sermons = $sermons ?? collect();
@endphp

<x-app-layout title="Sermons">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Message archive</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Sermons</h2>
        </div>
        <x-button :href="route('sermons.create')">Add sermon</x-button>
    </div>

    <x-card class="mt-7" :padded="false">
        @if ($sermons->count())
            <x-table :columns="['Title', 'Scripture', 'Format', 'Status', 'Published', '']" caption="Sermon archive">
                @foreach ($sermons as $sermon)
                    <tr class="hover:bg-parchment/30">
                        <td class="px-3 py-4">
                            <a href="{{ route('sermons.show', $sermon) }}" class="font-medium text-navy hover:text-gold">{{ $sermon->title }}</a>
                            <span class="mt-0.5 block text-xs text-ink/50">{{ $sermon->category ? ucfirst($sermon->category) : 'Uncategorised' }}</span>
                        </td>
                        <td class="px-3 py-4 text-ink/65">{{ $sermon->scripture_reference ?? '—' }}</td>
                        <td class="px-3 py-4 capitalize text-ink/60">{{ $sermon->format ?? '—' }}</td>
                        <td class="px-3 py-4">
                            <x-badge :tone="$sermon->status === 'published' ? 'emerald' : 'slate'">{{ ucfirst($sermon->status ?? 'draft') }}</x-badge>
                        </td>
                        <td class="px-3 py-4 text-ink/60">{{ $sermon->published_at?->format('j M Y') ?? '—' }}</td>
                        <td class="px-3 py-4">
                            <div class="flex flex-wrap gap-3 text-xs">
                                <a class="font-semibold text-navy hover:text-gold" href="{{ route('sermons.show', $sermon) }}">View</a>
                                <a class="font-semibold text-navy hover:text-gold" href="{{ route('sermons.edit', $sermon) }}">Edit</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>
            <div class="border-t border-navy/10 px-5 py-4">{{ $sermons->links() }}</div>
        @else
            <div class="p-6">
                <x-empty-state title="No sermons archived yet" description="Add a message with notes and media so your church can revisit it later.">
                    <x-slot:action><x-button :href="route('sermons.create')" size="sm">Add sermon</x-button></x-slot:action>
                </x-empty-state>
            </div>
        @endif
    </x-card>
</x-app-layout>
