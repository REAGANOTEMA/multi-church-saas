<x-public-layout title="About">
    <section class="grid gap-12 lg:grid-cols-[1fr_0.85fr] lg:items-start lg:gap-20">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-gold">Our story</p>
            <h1 class="mt-5 font-display text-5xl leading-[1.06] tracking-tight text-navy sm:text-6xl">Built for the quiet work of faithfulness.</h1>
            <p class="mt-7 max-w-2xl text-base leading-8 text-ink/70">
                KINGDOM CONNECT began with a simple observation: church leaders were doing sacred work with scattered tools. Membership in one notebook, giving in another, sermons on a phone, prayer requests in a chat thread.
            </p>
            <p class="mt-5 max-w-2xl text-base leading-8 text-ink/70">
                We set out to make one considered home for that work — orderly enough for finance teams, gentle enough for pastoral care, and clear enough for a volunteer on their first Sunday.
            </p>
        </div>

        <aside class="rounded-[2px] border border-navy/12 bg-parchment/50 p-8 folio-shadow">
            <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">Our mission</p>
            <p class="mt-4 font-display text-2xl leading-relaxed text-navy">
                To give every ministry a trustworthy, calm place to care for its people and its purposes.
            </p>
            <div class="rule-gold mt-7 pt-6 text-sm leading-7 text-ink/65">
                <p>We measure success by records that can be trusted, leaders who feel supported, and people who are remembered.</p>
            </div>
        </aside>
    </section>

    <section class="mt-24 grid gap-10 sm:grid-cols-3">
        @foreach ([
            ['Clarity', 'Plain language, considered layouts and records that make sense at a glance.'],
            ['Care', 'Consent, child safety and confidentiality are built into the way information is handled.'],
            ['Continuity', 'An archive today becomes a history your church can lean on tomorrow.'],
        ] as $value)
            <article class="rule-gold pt-6">
                <h2 class="font-display text-2xl text-navy">{{ $value[0] }}</h2>
                <p class="mt-3 text-sm leading-7 text-ink/65">{{ $value[1] }}</p>
            </article>
        @endforeach
    </section>

    <section class="mt-24 overflow-hidden rounded-[2px] bg-navy px-8 py-14 text-ivory sm:px-14">
        <div class="grid gap-10 lg:grid-cols-[1fr_auto] lg:items-center">
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold-soft">Developer</p>
                <h2 class="mt-3 font-display text-3xl">{{ config('kingdom.developer') }}</h2>
                <p class="mt-4 max-w-2xl text-sm leading-7 text-ivory/70">
                    {{ config('kingdom.name') }} is designed, developed and supported by {{ config('kingdom.developer') }}. We build purposeful software for organisations where trust matters.
                </p>
                <p class="mt-6 text-sm text-ivory/70">
                    <a class="hover:text-gold-soft" href="{{ config('kingdom.developer_url') }}" target="_blank" rel="noopener noreferrer">{{ config('kingdom.developer_url') }}</a><br>
                    <a class="hover:text-gold-soft" href="tel:{{ config('kingdom.developer_phone') }}">{{ config('kingdom.developer_phone') }}</a>
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <x-button :href="route('contact')" variant="gold">Work with us</x-button>
                <x-button :href="route('features')" variant="ghost" class="text-ivory hover:bg-white/10">See the modules</x-button>
            </div>
        </div>
    </section>
</x-public-layout>
