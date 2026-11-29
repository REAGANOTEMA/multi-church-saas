<x-public-layout :title="$identity['name'].' — Church directory'">
    <section class="brand-cinema relative isolate -mx-5 overflow-hidden px-5 py-14 text-ivory sm:-mx-8 sm:px-8 sm:py-16 lg:-mx-10 lg:px-10 lg:py-24">
        <x-brand-seal size="lg" class="pointer-events-none absolute -right-10 -top-12 opacity-40 sm:size-56" />
        <div class="relative mx-auto max-w-6xl">
            <p class="text-[11px] font-semibold uppercase tracking-[0.32em] text-gold-soft">{{ $identity['name'] }}</p>
            <h1 class="mt-5 max-w-4xl font-display text-[2.25rem] leading-[1.05] sm:text-5xl lg:text-6xl">One Body, gathered in every place.</h1>
            <p class="mt-6 max-w-2xl text-lg leading-8 text-ivory/75">{{ $identity['tagline'] }}</p>
            <div class="rule-gold mt-10 max-w-xl pt-6">
                <p class="font-display text-2xl text-gold-soft">{{ $identity['scripture']['reference'] }}</p>
                <p class="mt-2 leading-7 text-ivory/70">{{ $identity['scripture']['text'] }}</p>
            </div>
        </div>
    </section>

    <section class="mt-14" aria-labelledby="discover-heading">
        <div class="flex flex-col gap-6 border-b border-navy/10 pb-8 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-gold">Discover</p>
                <h2 id="discover-heading" class="mt-2 font-display text-4xl text-navy">Churches connected in Christ</h2>
            </div>
            <form method="GET" action="{{ route('public-site.index') }}" class="w-full max-w-xl" role="search">
                <label for="q" class="sr-only">Search churches</label>
                <div class="flex gap-3">
                    <input id="q" name="q" type="search" value="{{ $search }}"
                           placeholder="Name, town, region or ministry description"
                           class="w-full rounded-[2px] border border-navy/20 bg-ivory px-4 py-3 text-sm text-navy placeholder:text-navy/40 focus:border-gold focus:outline-none">
                    <button type="submit" class="shrink-0 rounded-[2px] bg-navy px-6 py-3 text-sm font-semibold text-ivory transition-colors hover:bg-navy-soft">Search</button>
                </div>
            </form>
        </div>

        @if ($search !== '')
            <p class="mt-6 text-sm text-ink/70">Showing results for “{{ $search }}”.</p>
        @endif

        <div class="mt-10 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($churches as $listed)
                <article class="folio-shadow flex flex-col overflow-hidden rounded-[2px] border border-navy/10 bg-ivory">
                    @if ($banner = $listed->bannerUrl())
                        <img class="h-32 w-full object-cover" src="{{ $banner }}" alt="" loading="lazy">
                    @endif
                    <div class="flex flex-1 flex-col p-7">
                        @if ($logo = $listed->logoUrl())
                            <img class="mb-5 size-14 rounded-[2px] border border-navy/10 bg-white object-contain p-1" src="{{ $logo }}" alt="{{ $listed->name }} logo" loading="lazy">
                        @endif
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">{{ implode(', ', array_filter([$listed->city, $listed->region, $listed->country])) ?: 'Location not listed' }}</p>
                                <h3 class="mt-2 font-display text-3xl leading-tight text-navy">{{ $listed->name }}</h3>
                            </div>
                        @if ($listed->verified_at)
                            <span class="rounded-full border border-emerald/30 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.16em] text-emerald">Verified</span>
                        @endif
                    </div>

                    @if ($listed->tagline)
                        <p class="mt-4 font-display text-lg italic text-navy-soft">{{ $listed->tagline }}</p>
                    @endif

                    <p class="mt-4 flex-1 text-sm leading-7 text-ink/75">
                        {{ $listed->description ? \Illuminate\Support\Str::limit($listed->description, 220) : 'This church has not published a description yet.' }}
                    </p>

                    @if ($listed->service_times)
                        <p class="mt-5 border-t border-navy/10 pt-5 text-xs leading-6 text-ink/70">
                            <span class="font-semibold uppercase tracking-[0.16em] text-navy">Services</span><br>
                            {{ $listed->service_times }}
                        </p>
                    @endif

                    <a href="{{ route('public-site.church', $listed) }}"
                       class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-navy transition-colors hover:text-gold">
                        View church site
                        <svg viewBox="0 0 20 20" class="size-4" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path d="M4 10h11M11 6l4 4-4 4" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                    </div>
                </article>
            @empty
                <div class="md:col-span-2 xl:col-span-3">
                    <div class="rounded-[2px] border border-dashed border-navy/20 bg-parchment/40 px-8 py-16 text-center">
                        <p class="font-display text-2xl text-navy">No churches match this search.</p>
                        <p class="mx-auto mt-3 max-w-lg text-sm leading-7 text-ink/70">Try a different name, town, region or ministry description. Only verified churches with an active subscription appear here.</p>
                    </div>
                </div>
            @endforelse
        </div>

        @if ($churches->hasPages())
            <div class="mt-12">{{ $churches->links() }}</div>
        @endif
    </section>
</x-public-layout>
