<x-public-layout title="Features">
    <section class="grid gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:items-end lg:gap-20">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-gold">The modules</p>
            <h1 class="mt-5 font-display text-5xl leading-[1.06] tracking-tight text-navy sm:text-6xl">Everything a church needs, nothing it doesn't.</h1>
        </div>
        <div>
            <p class="max-w-2xl text-base leading-8 text-ink/70">
                Each module is useful on its own and better together. Records stay connected, permissions stay clear, and your team keeps one quiet source of truth.
            </p>
            <div class="mt-7 flex flex-wrap gap-3">
                <x-button :href="route('register')">Start your trial</x-button>
                <x-button :href="route('pricing')" variant="secondary">See pricing</x-button>
            </div>
        </div>
    </section>

    @php
        $modules = [
            ['Members', 'A living directory with families, ministries, milestones and consent records.', ['Family links', 'Membership status', 'Pastoral notes'], 'M16 19v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 17.5V19', 'wide' => true],
            ['Giving', 'Tithes, offerings and project gifts recorded with receipts and clear categories.', ['Receipt numbers', 'Tithe estimator', 'Category reports'], 'M12 3v18M16 7.5c0-1.7-1.8-2.8-4-2.8S8 5.8 8 7.5s1.8 2.6 4 3 4 1.3 4 3.1-1.8 3-4 3-4-1.2-4-3'],
            ['Sermons', 'An archive of messages, notes and media that stays searchable for years.', ['Transcripts', 'Media uploads', 'Scripture tags'], 'M5 4h11a2 2 0 0 1 2 2v14H7a2 2 0 0 1-2-2V4Z'],
            ['Live', 'Plan services and gather live congregations with care and simplicity.', ['Service schedule', 'Attendance', 'Live chat ready'], 'M12 3v3M5.6 5.6l2.1 2.1M3 12h3M18 12h3M16.3 7.7l2.1-2.1M8 16a4 4 0 0 1 8 0v3H8v-3Z'],
            ['Events', 'Services, conferences and outreach with dates, locations and capacity.', ['Calendar ready', 'Online meetings', 'Ticket options'], 'M7 3v3M17 3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v14H4V6a1 1 0 0 1 1-1Z'],
            ['Projects', 'Building and mission goals with targets and transparent progress.', ['Target amounts', 'Progress tracking', 'Project updates'], 'M4 20h16M6 20V9l6-5 6 5v11'],
            ['Bookstore', 'A small ministry shop for books, ebooks and teaching materials.', ['Print & digital', 'Simple cart', 'Order history'], 'M4 5h6a2 2 0 0 1 2 2v13a2 2 0 0 0-2-2H4V5ZM20 5h-6a2 2 0 0 0-2 2v13a2 2 0 0 1 2-2h6V5Z'],
            ['Communication', 'Announcements and prayer requests with the right audience in mind.', ['Audience targeting', 'Emergency notices', 'Pastoral responses'], 'M4 6h16v11H8l-4 3V6ZM8 10h8M8 13h5'],
            ['Admin', 'Church settings, API tokens and platform oversight in one place.', ['Branding', 'Access tokens', 'Admin console'], 'M12 12a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7ZM5 20a7 7 0 0 1 14 0'],
        ];
    @endphp

    <section class="mt-16 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($modules as $index => $module)
            <article @class(['rounded-[2px] border border-navy/10 bg-white/90 p-7 folio-shadow paper-grain', 'lg:col-span-2' => ! empty($module['wide'])])>
                <div class="flex items-start justify-between gap-5">
                    <span class="grid size-11 place-items-center rounded-[2px] bg-navy text-gold">
                        <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                            <path d="{{ $module[3] }}" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span class="font-display text-sm text-gold/70">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                </div>
                <h2 class="mt-6 font-display text-2xl text-navy">{{ $module[0] }}</h2>
                <p class="mt-3 max-w-xl text-sm leading-7 text-ink/65">{{ $module[1] }}</p>
                <ul class="mt-6 flex flex-wrap gap-2">
                    @foreach ($module[2] as $detail)
                        <x-badge tone="parchment">{{ $detail }}</x-badge>
                    @endforeach
                </ul>
            </article>
        @endforeach
    </section>

    <section class="mt-24 grid items-center gap-10 rounded-[2px] border border-navy/10 bg-parchment/50 px-8 py-12 sm:px-12 lg:grid-cols-[1fr_auto]">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Built with care</p>
            <h2 class="mt-3 font-display text-3xl text-navy">A platform your whole church can grow into.</h2>
            <p class="mt-3 max-w-2xl text-sm leading-7 text-ink/65">
                Child-safety boundaries, role-based access and explicit consent are treated as foundations - not afterthoughts.
            </p>
        </div>
        <div class="flex flex-wrap gap-3">
            <x-button :href="route('about')" variant="secondary">Our story</x-button>
            <x-button :href="route('legal')" variant="ghost">Safety & legal</x-button>
        </div>
    </section>
</x-public-layout>
