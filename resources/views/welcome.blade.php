<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <x-brand-head description="{{ config('kingdom.tagline') }}" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-dvh bg-ivory paper-grain">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-[2px] focus:bg-navy focus:px-4 focus:py-2 focus:text-ivory">Skip to content</a>

    <header class="mx-auto flex w-full max-w-7xl items-center justify-between gap-4 px-5 py-5 sm:px-8 lg:px-10">
        <x-brand-mark size="sm" />
        <nav class="flex items-center gap-4 text-sm font-medium" aria-label="Primary">
            @if (Route::has('login'))
                <a class="text-navy hover:text-gold" href="{{ route('login') }}">Sign in</a>
            @endif
            @if (Route::has('register'))
                <x-button :href="route('register')" size="sm">Start free trial</x-button>
            @endif
        </nav>
    </header>

    <main id="main">
        <section class="brand-cinema relative isolate overflow-hidden">
            <div class="brand-glow pointer-events-none absolute -right-24 top-10 size-[28rem]" aria-hidden="true"></div>
            <x-brand-seal size="xl" class="pointer-events-none absolute -right-12 top-16 hidden opacity-70 sm:block" />
            <div class="relative mx-auto grid w-full max-w-7xl gap-12 px-5 py-20 sm:px-8 sm:py-28 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)] lg:px-10">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-gold-soft">{{ config('kingdom.name') }}</p>
                    <h1 class="mt-6 max-w-3xl text-balance font-display text-[2.25rem] leading-[1.1] text-ivory sm:text-[3.25rem]">
                        {{ config('kingdom.tagline') }}
                    </h1>
                    <p class="mt-7 max-w-xl text-base leading-8 text-ivory/70">
                        A calm, connected workspace for membership, stewardship, teaching and pastoral care — designed for churches of every size.
                    </p>
                    <div class="mt-10 flex flex-wrap items-center gap-4">
                        @if (Route::has('register'))
                            <x-button :href="route('register')">Begin your 14-day trial</x-button>
                        @endif
                        @if (Route::has('home'))
                            <a class="text-sm font-semibold text-ivory underline decoration-gold/60 underline-offset-4 hover:text-gold-soft" href="{{ route('home') }}">Explore KINGDOM CONNECT</a>
                        @endif
                    </div>
                    <p class="rule-gold mt-14 max-w-xl pt-6 text-sm leading-7 text-ivory/60">
                        {{ config('kingdom.scriptures.unity.0') }} — {{ config('kingdom.scriptures.unity.1') }} ({{ config('kingdom.bible_translation') }})
                    </p>
                </div>
                <div class="hidden self-center rounded-[2px] border border-gold/20 bg-navy/60 p-8 shadow-folio lg:block">
                    <x-brand-mark tone="light" size="lg" :showRecognition="true" />
                    <p class="mt-8 font-display text-2xl leading-snug text-ivory">Built for stewardship with clarity and care with intention.</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-navy/10 bg-ivory/70">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-5 py-8 text-xs text-ink/55 sm:flex-row sm:items-center sm:justify-between sm:px-8 lg:px-10">
            <p>&copy; {{ date('Y') }} {{ config('kingdom.developer') }}</p>
            <p>
                <a class="hover:text-gold" href="{{ config('kingdom.developer_url') }}" target="_blank" rel="noopener noreferrer">{{ parse_url(config('kingdom.developer_url'), PHP_URL_HOST) }}</a>
                <span class="mx-2 text-navy/20">|</span>
                <a class="hover:text-gold" href="tel:{{ config('kingdom.developer_phone') }}">{{ config('kingdom.developer_phone') }}</a>
            </p>
        </div>
    </footer>
</body>
</html>
