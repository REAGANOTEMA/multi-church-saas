<x-app-layout title="Event">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="flex items-center gap-5">
            <div class="grid size-16 shrink-0 place-items-center rounded-[2px] bg-navy text-center text-ivory">
                <div>
                    <p class="font-display text-2xl leading-none text-gold-soft">{{ $event->starts_at?->format('d') ?? '-' }}</p>
                    <p class="mt-1 text-[9px] uppercase tracking-[0.14em] text-ivory/60">{{ $event->starts_at?->format('M') ?? '' }}</p>
                </div>
            </div>
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Church calendar</p>
                <h2 class="mt-1 font-display text-3xl text-navy">{{ $event->title }}</h2>
                <p class="mt-1 text-sm text-ink/55">{{ $event->starts_at?->format('l, j F Y, H:i') ?? 'Date not set' }}{{ $event->ends_at ? ' – '.$event->ends_at->format('H:i') : '' }}</p>
            </div>
        </div>
        <div class="flex flex-wrap gap-3">
            <x-button :href="route('events.edit', $event)" variant="secondary" size="sm">Edit</x-button>
            <form method="POST" action="{{ route('events.destroy', $event) }}">
                @csrf
                @method('DELETE')
                <x-button type="submit" variant="danger" size="sm" onclick="return confirm('Archive this event?')">Archive</x-button>
            </form>
        </div>
    </div>

    <div class="mt-7 grid gap-6 lg:grid-cols-[1.3fr_0.7fr] lg:items-start">
        <x-card title="About this event" eyebrow="Details" description="{{ $event->description ?: 'No description recorded.' }}">
            <div class="space-y-3 text-sm leading-7 text-ink/70">
                <p><span class="font-semibold text-navy">Location:</span> {{ $event->is_online ? 'Online gathering' : ($event->location ?: 'Not set') }}</p>
                @if ($event->meeting_url)
                    <p><a class="font-semibold text-navy underline decoration-gold underline-offset-4 hover:text-gold" href="{{ $event->meeting_url }}" target="_blank" rel="noopener noreferrer">Join online meeting</a></p>
                @endif
                <p><span class="font-semibold text-navy">Category:</span> {{ $event->category ? ucfirst($event->category) : 'Not set' }}</p>
            </div>
        </x-card>

        <x-card title="Attendance" eyebrow="Planning">
            <dl class="space-y-4 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-ink/55">Status</dt><dd><x-badge :tone="$event->status === 'scheduled' ? 'emerald' : 'slate'">{{ ucfirst($event->status ?? 'scheduled') }}</x-badge></dd></div>
                <div class="flex justify-between gap-4"><dt class="text-ink/55">Capacity</dt><dd class="text-navy">{{ $event->capacity ? number_format($event->capacity) : 'Open' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-ink/55">Ticket</dt><dd class="text-navy">{{ $event->is_paid ? ($event->currency ?? 'UGX').' '.number_format((float) ($event->price ?? 0), 0) : 'Free' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-ink/55">Registrations</dt><dd class="text-navy">{{ number_format($event->registrations()->count()) }}</dd></div>
            </dl>
        </x-card>
    </div>

    <div class="mt-8"><x-button :href="route('events.index')" variant="ghost">← Back to all events</x-button></div>
</x-app-layout>
