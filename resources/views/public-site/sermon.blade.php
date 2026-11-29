<x-public-layout :title="$sermon->title.' — '.$church->name">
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
                    <span class="text-ivory/70">Sermon</span>
                </nav>

                @if ($logo = $church->logoUrl())
                    <a href="{{ route('public-site.church', $church) }}" class="mt-8 block w-fit">
                        <img class="size-14 rounded-[2px] border border-gold/30 bg-white object-contain p-1" src="{{ $logo }}" alt="{{ $church->name }} logo" loading="lazy">
                    </a>
                @endif
                <p class="mt-10 text-[11px] font-semibold uppercase tracking-[0.28em] text-gold-soft">{{ $identity['name'] }}</p>
                <h1 class="mt-3 font-display text-5xl leading-[1.05] sm:text-6xl">{{ $sermon->title }}</h1>

                <div class="mt-6 flex flex-wrap gap-x-8 gap-y-2 text-sm text-ivory/70">
                    @if ($sermon->scripture_reference)
                        <p><span class="font-semibold uppercase tracking-[0.14em] text-gold-soft">Scripture</span> {{ $sermon->scripture_reference }}</p>
                    @endif
                    @if ($sermon->published_at)
                        <p><span class="font-semibold uppercase tracking-[0.14em] text-gold-soft">Published</span> {{ $sermon->published_at->format('j M Y') }}</p>
                    @endif
                    @if ($sermon->duration_minutes)
                        <p><span class="font-semibold uppercase tracking-[0.14em] text-gold-soft">Length</span> {{ $sermon->duration_minutes }} minutes</p>
                    @endif
                </div>
            </div>
        </header>

        <div class="mx-auto mt-14 grid max-w-6xl gap-12 lg:grid-cols-[1fr_300px]">
            <div class="kc-prose max-w-3xl text-base">
                @if ($sermon->summary)
                    <p class="font-display text-2xl italic text-navy-soft">{{ $sermon->summary }}</p>
                @endif

                @if ($sermon->body)
                    <div class="mt-8 whitespace-pre-line">{{ $sermon->body }}</div>
                @else
                    <p class="mt-8 rounded-[2px] border border-dashed border-navy/20 bg-parchment/40 px-6 py-8 text-sm not-italic leading-7 text-ink/70">No written notes have been published for this message.</p>
                @endif

                @if ($sermon->media_url && \Illuminate\Support\Str::startsWith($sermon->media_url, ['http://', 'https://', '/']))
                    <p class="mt-10 not-italic">
                        <a href="{{ $sermon->media_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-[2px] border border-navy px-5 py-3 text-sm font-semibold text-navy transition-colors hover:bg-navy hover:text-ivory">Open the message media</a>
                    </p>
                @endif
            </div>

            <aside class="space-y-10">
                <section aria-labelledby="related-heading">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.26em] text-gold">Continue</p>
                    <h2 id="related-heading" class="mt-2 font-display text-3xl text-navy">Other messages</h2>
                    <div class="mt-5 space-y-5">
                        @forelse ($sermons as $other)
                            <article class="border-b border-navy/10 pb-5">
                                <h3 class="font-display text-xl leading-snug text-navy">
                                    <a class="hover:text-gold" href="{{ route('public-site.sermon', [$church, $other]) }}">{{ $other->title }}</a>
                                </h3>
                                @if ($other->scripture_reference)
                                    <p class="mt-1 text-xs text-gold">{{ $other->scripture_reference }}</p>
                                @endif
                            </article>
                        @empty
                            <p class="text-sm leading-7 text-ink/70">No other sermons are published yet.</p>
                        @endforelse
                    </div>
                </section>

                <section class="rule-gold pt-6">
                    <p class="font-display text-xl text-navy">{{ $identity['scripture']['reference'] }}</p>
                    <p class="mt-2 text-sm leading-7 text-ink/70">{{ $identity['scripture']['text'] }}</p>
                    <a href="{{ route('public-site.church', $church) }}" class="mt-5 inline-block text-sm font-semibold text-navy hover:text-gold">Return to {{ $church->name }}</a>
                </section>
            </aside>
        </div>
    </article>
</x-public-layout>
