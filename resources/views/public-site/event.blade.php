<x-public-layout :title="$event->title.' — '.$church->name">
    <article>
        <header class="brand-cinema relative isolate -mx-5 overflow-hidden px-5 py-14 text-ivory sm:-mx-8 sm:px-8 lg:-mx-10 lg:px-10 lg:py-18">
            @if ($banner = $church->bannerUrl())
                <img class="pointer-events-none absolute inset-0 -z-10 size-full object-cover opacity-20" src="{{ $banner }}" alt="" loading="lazy">
            @endif
            <x-brand-seal size="sm" class="pointer-events-none absolute -right-8 top-6 hidden opacity-40 sm:block" />
            <div class="relative mx-auto max-w-5xl">
                <nav aria-label="Breadcrumb" class="text-[11px] font-semibold uppercase tracking-[0.22em] text-gold-soft">
                    <a class="hover:text-ivory" href="{{ route('public-site.index') }}">Churches</a>
                    <span class="px-2 text-ivory/40">/</span>
                    <a class="hover:text-ivory" href="{{ route('public-site.church', $church) }}">{{ $church->name }}</a>
                    <span class="px-2 text-ivory/40">/</span>
                    <span class="text-ivory/70">Event</span>
                </nav>

                @if ($logo = $church->logoUrl())
                    <a href="{{ route('public-site.church', $church) }}" class="mt-8 block w-fit">
                        <img class="size-14 rounded-[2px] border border-gold/30 bg-white object-contain p-1" src="{{ $logo }}" alt="{{ $church->name }} logo" loading="lazy">
                    </a>
                @endif

                <div class="mt-10 flex flex-wrap items-end gap-8">
                    <div class="grid size-24 place-items-center rounded-[2px] border border-gold/40 bg-navy-deep/60 px-3 text-center">
                        <div>
                            <p class="font-display text-5xl leading-none text-gold-soft">{{ optional($event->starts_at)->format('j') }}</p>
                            <p class="mt-1 text-[11px] font-semibold uppercase tracking-[0.2em] text-ivory/70">{{ optional($event->starts_at)->format('M Y') }}</p>
                        </div>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-gold-soft">{{ $identity['name'] }}</p>
                        <h1 class="mt-3 font-display text-5xl leading-[1.05] sm:text-6xl">{{ $event->title }}</h1>
                    </div>
                </div>

                <dl class="mt-8 flex flex-wrap gap-x-10 gap-y-3 text-sm text-ivory/70">
                    @if ($event->starts_at)
                        <div>
                            <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-gold-soft">Begins</dt>
                            <dd class="mt-1">{{ $event->starts_at->format('D j M Y, H:i') }}</dd>
                        </div>
                    @endif
                    @if ($event->ends_at)
                        <div>
                            <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-gold-soft">Ends</dt>
                            <dd class="mt-1">{{ $event->ends_at->format('D j M Y, H:i') }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-gold-soft">Format</dt>
                        <dd class="mt-1">{{ $event->is_online ? 'Online gathering' : 'In person' }}</dd>
                    </div>
                    @if (! $event->is_online && $event->location)
                        <div>
                            <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-gold-soft">Location</dt>
                            <dd class="mt-1">{{ $event->location }}</dd>
                        </div>
                    @endif
                </dl>
            </div>
        </header>

        <div class="mx-auto mt-14 grid max-w-6xl gap-12 lg:grid-cols-[1fr_300px]">
            <div class="kc-prose max-w-3xl">
                @if ($event->description)
                    <div class="whitespace-pre-line">{{ $event->description }}</div>
                @else
                    <p class="rounded-[2px] border border-dashed border-navy/20 bg-parchment/40 px-6 py-8 text-sm leading-7 text-ink/70">No additional details have been published for this event.</p>
                @endif
                <p class="mt-10 text-sm">Registration details are available directly from {{ $church->name }}.</p>
            </div>

            <aside class="space-y-10">
                @if ($church->service_times)
                    <section class="folio-shadow rounded-[2px] border border-navy/10 bg-ivory p-7">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.24em] text-gold">Hosted by</p>
                        <h2 class="mt-2 font-display text-2xl text-navy">{{ $church->name }}</h2>
                        <p class="mt-4 whitespace-pre-line text-sm leading-7 text-ink/70">{{ $church->service_times }}</p>
                    </section>
                @endif

                <section class="rule-gold pt-6">
                    <p class="font-display text-xl text-navy">{{ $identity['scripture']['reference'] }}</p>
                    <p class="mt-2 text-sm leading-7 text-ink/70">{{ $identity['scripture']['text'] }}</p>
                    <a href="{{ route('public-site.church', $church) }}" class="mt-5 inline-block text-sm font-semibold text-navy hover:text-gold">Return to {{ $church->name }}</a>
                </section>
            </aside>
        </div>
    </article>
</x-public-layout>
