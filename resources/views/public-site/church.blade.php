<x-public-layout :title="$church->name">
    <section class="brand-cinema relative isolate -mx-5 overflow-hidden px-5 py-14 text-ivory sm:-mx-8 sm:px-8 sm:py-16 lg:-mx-10 lg:px-10 lg:py-20">
        @if ($banner = $church->bannerUrl())
            <img class="pointer-events-none absolute inset-0 -z-10 size-full object-cover opacity-20" src="{{ $banner }}" alt="" loading="lazy">
        @endif
        <x-brand-seal size="md" class="pointer-events-none absolute -right-12 top-8 hidden opacity-40 lg:block" />
        <div class="relative mx-auto grid max-w-6xl gap-10 lg:grid-cols-[1fr_320px] lg:items-end">
            <div class="min-w-0">
                <a href="{{ route('public-site.index') }}" class="text-[11px] font-semibold uppercase tracking-[0.26em] text-gold-soft hover:text-ivory">Back to church directory</a>
                @if ($logo = $church->logoUrl())
                    <img class="mt-8 size-16 rounded-[2px] border border-gold/30 bg-white object-contain p-1" src="{{ $logo }}" alt="{{ $church->name }} logo" loading="lazy">
                @endif
                <p class="mt-8 text-[11px] font-semibold uppercase tracking-[0.3em] text-gold-soft">{{ $identity['name'] }}</p>
                <h1 class="mt-3 font-display text-[2.25rem] leading-[1.05] sm:text-5xl lg:text-6xl">{{ $church->name }}</h1>
                @if ($church->tagline)
                    <p class="mt-5 max-w-2xl font-display text-2xl italic text-gold-soft">{{ $church->tagline }}</p>
                @endif
                @if ($church->description)
                    <p class="mt-6 max-w-2xl leading-8 text-ivory/70">{{ $church->description }}</p>
                @endif
            </div>

            <aside class="rounded-[2px] border border-gold/25 bg-navy-deep/60 p-7">
                <p class="text-[10px] font-semibold uppercase tracking-[0.24em] text-gold-soft">Gather with us</p>
                @if ($church->service_times)
                    <p class="mt-4 whitespace-pre-line text-sm leading-7 text-ivory/80">{{ $church->service_times }}</p>
                @else
                    <p class="mt-4 text-sm leading-7 text-ivory/60">Service times have not been published yet.</p>
                @endif
                <div class="rule-gold mt-6 pt-5 text-sm leading-7 text-ivory/70">
                    <p>{{ implode(', ', array_filter([$church->city, $church->region, $church->country])) ?: 'Location not listed' }}</p>
                    @if ($church->address)
                        <p class="mt-1">{{ $church->address }}</p>
                    @endif
                    @if ($church->email)
                        <p class="mt-1 break-all"><a class="hover:text-gold-soft" href="mailto:{{ $church->email }}">{{ $church->email }}</a></p>
                    @endif
                    @if ($church->phone)
                        <p class="mt-1"><a class="hover:text-gold-soft" href="tel:{{ $church->phone }}">{{ $church->phone }}</a></p>
                    @endif
                </div>
            </aside>
        </div>
    </section>

    <section class="mt-16 grid gap-12 lg:grid-cols-[1fr_360px]">
        <div class="space-y-16">
            <section aria-labelledby="sermons-heading">
                <div class="flex items-end justify-between gap-6 border-b border-navy/10 pb-5">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-gold">Proclaimed</p>
                        <h2 id="sermons-heading" class="mt-2 font-display text-4xl text-navy">Recent sermons</h2>
                    </div>
                </div>
                @forelse ($sermons as $message)
                    <article class="flex flex-col gap-2 border-b border-navy/10 py-6 sm:flex-row sm:items-baseline sm:justify-between">
                        <div>
                            <h3 class="font-display text-2xl text-navy">
                                <a class="hover:text-gold" href="{{ route('public-site.sermon', [$church, $message]) }}">{{ $message->title }}</a>
                            </h3>
                            @if ($message->scripture_reference)
                                <p class="mt-1 text-xs font-semibold uppercase tracking-[0.16em] text-gold">{{ $message->scripture_reference }}</p>
                            @endif
                            @if ($message->summary)
                                <p class="mt-2 max-w-2xl text-sm leading-7 text-ink/70">{{ $message->summary }}</p>
                            @endif
                        </div>
                        <p class="shrink-0 text-xs uppercase tracking-[0.14em] text-navy/50">{{ optional($message->published_at)->format('j M Y') }}</p>
                    </article>
                @empty
                    <p class="mt-6 rounded-[2px] border border-dashed border-navy/20 bg-parchment/40 px-6 py-10 text-sm leading-7 text-ink/70">No sermons have been published by this church yet.</p>
                @endforelse
            </section>

            <section aria-labelledby="events-heading">
                <div class="border-b border-navy/10 pb-5">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-gold">Gathering</p>
                    <h2 id="events-heading" class="mt-2 font-display text-4xl text-navy">Upcoming events</h2>
                </div>
                @forelse ($events as $event)
                    <article class="grid gap-4 border-b border-navy/10 py-6 sm:grid-cols-[110px_1fr]">
                        <div class="text-navy">
                            <p class="font-display text-3xl leading-none">{{ optional($event->starts_at)->format('j') }}</p>
                            <p class="mt-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-gold">{{ optional($event->starts_at)->format('M Y') }}</p>
                        </div>
                        <div>
                            <h3 class="font-display text-2xl text-navy">
                                <a class="hover:text-gold" href="{{ route('public-site.event', [$church, $event]) }}">{{ $event->title }}</a>
                            </h3>
                            <p class="mt-2 text-sm leading-7 text-ink/70">
                                {{ $event->is_online ? 'Online gathering' : ($event->location ?: 'Location to be announced') }}
                            </p>
                        </div>
                    </article>
                @empty
                    <p class="mt-6 rounded-[2px] border border-dashed border-navy/20 bg-parchment/40 px-6 py-10 text-sm leading-7 text-ink/70">No upcoming events have been published by this church yet.</p>
                @endforelse
            </section>

            <section aria-labelledby="testimonies-heading">
                <div class="border-b border-navy/10 pb-5">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-gold">Witness</p>
                    <h2 id="testimonies-heading" class="mt-2 font-display text-4xl text-navy">Testimonies</h2>
                </div>
                @forelse ($testimonies as $testimony)
                    <article class="border-b border-navy/10 py-7">
                        <h3 class="font-display text-2xl text-navy">{{ $testimony->title }}</h3>
                        @if ($testimony->scripture_reference)
                            <p class="mt-1 text-xs font-semibold uppercase tracking-[0.16em] text-gold">{{ $testimony->scripture_reference }}</p>
                        @endif
                        <p class="mt-4 whitespace-pre-line text-sm leading-8 text-ink/75">{{ $testimony->body }}</p>
                    </article>
                @empty
                    <p class="mt-6 rounded-[2px] border border-dashed border-navy/20 bg-parchment/40 px-6 py-10 text-sm leading-7 text-ink/70">No public testimonies have been approved for display yet.</p>
                @endforelse
            </section>
        </div>

        <aside class="space-y-8">
            <section class="folio-shadow rounded-[2px] border border-navy/10 bg-ivory p-7" aria-labelledby="prayer-heading">
                <p class="text-[10px] font-semibold uppercase tracking-[0.24em] text-gold">Prayer</p>
                <h2 id="prayer-heading" class="mt-2 font-display text-3xl text-navy">Share a request</h2>
                <p class="mt-3 text-sm leading-7 text-ink/70">Requests are received privately by the church.</p>

                <form method="POST" action="{{ route('public-site.prayer.store', $church) }}" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label for="prayer-name" class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Your name</label>
                        <input id="prayer-name" name="name" type="text" required maxlength="120" value="{{ old('name') }}" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm focus:border-gold focus:outline-none">
                        @error('name')<p class="mt-1 text-xs text-crimson">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="prayer-email" class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Email</label>
                        <input id="prayer-email" name="email" type="email" required maxlength="191" value="{{ old('email') }}" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm focus:border-gold focus:outline-none">
                        @error('email')<p class="mt-1 text-xs text-crimson">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="prayer-phone" class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Phone (optional)</label>
                        <input id="prayer-phone" name="phone" type="text" maxlength="50" value="{{ old('phone') }}" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm focus:border-gold focus:outline-none">
                    </div>
                    <div>
                        <label for="prayer-title" class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Title</label>
                        <input id="prayer-title" name="title" type="text" required maxlength="191" value="{{ old('title') }}" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm focus:border-gold focus:outline-none">
                        @error('title')<p class="mt-1 text-xs text-crimson">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="prayer-body" class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Request</label>
                        <textarea id="prayer-body" name="body" rows="4" required maxlength="3000" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm focus:border-gold focus:outline-none">{{ old('body') }}</textarea>
                        @error('body')<p class="mt-1 text-xs text-crimson">{{ $message }}</p>@enderror
                    </div>
                    <div class="sr-only">
                        <label for="prayer-website">Leave this field empty</label>
                        <input id="prayer-website" name="website" type="text" tabindex="-1" autocomplete="off">
                    </div>
                    <button type="submit" class="w-full rounded-[2px] bg-navy px-5 py-3 text-sm font-semibold text-ivory transition-colors hover:bg-navy-soft">Send prayer request</button>
                </form>
            </section>

            <section class="folio-shadow rounded-[2px] border border-navy/10 bg-ivory p-7" aria-labelledby="contact-heading">
                <p class="text-[10px] font-semibold uppercase tracking-[0.24em] text-gold">Contact</p>
                <h2 id="contact-heading" class="mt-2 font-display text-3xl text-navy">Write to the church</h2>

                <form method="POST" action="{{ route('public-site.contact.store', $church) }}" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label for="contact-name" class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Your name</label>
                        <input id="contact-name" name="name" type="text" required maxlength="120" value="{{ old('name') }}" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm focus:border-gold focus:outline-none">
                        @error('name')<p class="mt-1 text-xs text-crimson">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="contact-email" class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Email</label>
                        <input id="contact-email" name="email" type="email" required maxlength="191" value="{{ old('email') }}" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm focus:border-gold focus:outline-none">
                        @error('email')<p class="mt-1 text-xs text-crimson">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="contact-phone" class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Phone (optional)</label>
                        <input id="contact-phone" name="phone" type="text" maxlength="50" value="{{ old('phone') }}" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm focus:border-gold focus:outline-none">
                    </div>
                    <div>
                        <label for="contact-subject" class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Subject</label>
                        <input id="contact-subject" name="subject" type="text" required maxlength="191" value="{{ old('subject') }}" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm focus:border-gold focus:outline-none">
                        @error('subject')<p class="mt-1 text-xs text-crimson">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="contact-message" class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Message</label>
                        <textarea id="contact-message" name="message" rows="4" required maxlength="5000" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm focus:border-gold focus:outline-none">{{ old('message') }}</textarea>
                        @error('message')<p class="mt-1 text-xs text-crimson">{{ $message }}</p>@enderror
                    </div>
                    <div class="sr-only">
                        <label for="contact-website">Leave this field empty</label>
                        <input id="contact-website" name="website" type="text" tabindex="-1" autocomplete="off">
                    </div>
                    <button type="submit" class="w-full rounded-[2px] border border-navy px-5 py-3 text-sm font-semibold text-navy transition-colors hover:bg-navy hover:text-ivory">Send message</button>
                </form>
            </section>

            <section class="rule-gold pt-6">
                <p class="font-display text-xl text-navy">{{ $identity['scripture']['reference'] }}</p>
                <p class="mt-2 text-sm leading-7 text-ink/70">{{ $identity['scripture']['text'] }}</p>
            </section>
        </aside>
    </section>
</x-public-layout>
