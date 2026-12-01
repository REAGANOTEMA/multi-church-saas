<x-layouts.embed :title="'Upcoming Events'" :church="$church" :embedType="$embedType">
    <div class="space-y-4">
        @forelse($events as $event)
            <article class="rounded-[2px] border border-navy/10 p-4">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="font-display text-2xl text-navy">{{ $event->title }}</h2>
                        <p class="mt-1 text-xs uppercase tracking-[0.14em] text-gold">{{ optional($event->starts_at)->format('j M Y, g:i A') }}</p>
                        <p class="mt-2 text-sm leading-7 text-ink/70">{{ $event->is_online ? 'Online gathering' : ($event->location ?: 'Location to be announced') }}</p>
                    </div>
                    @if($event->is_paid)<span class="text-xs font-semibold uppercase tracking-[0.14em] text-navy">{{ $event->currency }} {{ number_format((float)$event->price, 2) }}</span>@endif
                </div>
                <details class="mt-3">
                    <summary class="cursor-pointer text-sm font-semibold text-navy hover:text-gold">Register</summary>
                    <form method="POST" action="{{ route('embed.event.register', $church) }}" class="mt-3 grid gap-3 sm:grid-cols-2">
                        @csrf
                        <input type="hidden" name="embed_token" value="{{ $embedToken }}">
                        <input type="hidden" name="event_id" value="{{ $event->id }}">
                        <div class="sr-only"><label>Leave empty<input name="website" type="text" tabindex="-1" autocomplete="off"></label></div>
                        <input name="name" required maxlength="191" placeholder="Full name" class="rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm sm:col-span-2">
                        <input name="email" type="email" maxlength="191" placeholder="Email" class="rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm">
                        <input name="phone" maxlength="50" placeholder="Phone" class="rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm">
                        <button type="submit" class="rounded-[2px] bg-navy px-4 py-2 text-sm font-semibold text-ivory sm:col-span-2">Register for this event</button>
                    </form>
                </details>
            </article>
        @empty
            <p class="rounded-[2px] border border-dashed border-navy/20 bg-parchment/40 px-5 py-8 text-sm text-ink/70">No upcoming events published.</p>
        @endforelse
    </div>
</x-layouts.embed>
