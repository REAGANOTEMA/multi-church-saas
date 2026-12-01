@php
    $events = $events ?? collect();
@endphp

<x-app-layout title="Events">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Church calendar</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Events</h2>
        </div>
        <x-button :href="route('events.create')">Create event</x-button>
    </div>

    <x-card class="mt-7" :padded="false">
        @if ($events->count())
            <x-table :columns="['Event', 'Starts', 'Location', 'Category', 'Status', '']" caption="Church events">
                @foreach ($events as $event)
                    <tr class="hover:bg-parchment/30">
                        <td class="px-3 py-4">
                            <a href="{{ route('events.show', $event) }}" class="font-medium text-navy hover:text-gold">{{ $event->title }}</a>
                            <span class="mt-0.5 block text-xs text-ink/50">{{ $event->is_online ? 'Online' : ($event->location ?: 'Location not set') }}</span>
                        </td>
                        <td class="px-3 py-4 text-ink/65">{{ $event->starts_at?->format('j M Y, H:i') ?? '-' }}</td>
                        <td class="px-3 py-4 text-ink/60">{{ $event->location ?? '-' }}</td>
                        <td class="px-3 py-4 capitalize text-ink/60">{{ $event->category ?? '-' }}</td>
                        <td class="px-3 py-4"><x-badge :tone="$event->status === 'scheduled' ? 'emerald' : 'slate'">{{ ucfirst($event->status ?? 'scheduled') }}</x-badge></td>
                        <td class="px-3 py-4">
                            <div class="flex flex-wrap gap-3 text-xs">
                                <a class="font-semibold text-navy hover:text-gold" href="{{ route('events.show', $event) }}">View</a>
                                <a class="font-semibold text-navy hover:text-gold" href="{{ route('events.edit', $event) }}">Edit</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>
            <div class="border-t border-navy/10 px-5 py-4">{{ $events->links() }}</div>
        @else
            <div class="p-6">
                <x-empty-state title="No events scheduled" description="Plan a service, conference or outreach and it will appear here.">
                    <x-slot:action><x-button :href="route('events.create')" size="sm">Create event</x-button></x-slot:action>
                </x-empty-state>
            </div>
        @endif
    </x-card>
</x-app-layout>
