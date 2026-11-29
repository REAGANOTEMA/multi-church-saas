@props(['title' => 'Welcome'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0B1F3A">
    <title>{{ $title }} — KINGDOM CONNECT</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-ivory paper-grain">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:bg-navy focus:px-4 focus:py-2 focus:text-ivory">Skip to content</a>

    <div class="grid min-h-screen lg:grid-cols-[minmax(0,1fr)_minmax(0,1.05fr)]">
        <div class="relative hidden overflow-hidden bg-navy px-12 py-14 text-ivory lg:flex lg:flex-col lg:justify-between">
            <div class="pointer-events-none absolute -right-32 -top-32 size-[30rem] rounded-full border border-gold/15" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -right-16 -top-16 size-[22rem] rounded-full border border-gold/10" aria-hidden="true"></div>

            <a href="{{ route('home') }}" class="relative flex items-center gap-3" aria-label="Back to KINGDOM CONNECT home">
                <span class="grid size-10 place-items-center rounded-[2px] bg-gold text-navy">
                    <svg viewBox="0 0 32 32" class="size-6" fill="none" aria-hidden="true">
                        <path d="M16 3.5c5.2 3.7 8.5 8.2 8.5 13.3A8.5 8.5 0 0 1 16 25.3a8.5 8.5 0 0 1-8.5-8.5C7.5 11.7 10.8 7.2 16 3.5Z" stroke="currentColor" stroke-width="1.4"/>
                        <path d="M16 9.5v13M10.8 15.6h10.4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                    </svg>
                </span>
                <span class="leading-tight">
                    <span class="block font-display text-lg">KINGDOM CONNECT</span>
                    <span class="block text-[10px] font-semibold uppercase tracking-[0.22em] text-gold-soft">Reagansoft</span>
                </span>
            </a>

            <div class="relative max-w-lg">
                <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-gold-soft">Built for ministry</p>
                <h2 class="mt-6 font-display text-5xl leading-[1.08] tracking-tight xl:text-6xl">
                    A quieter place to do sacred work.
                </h2>
                <p class="mt-7 text-base leading-8 text-ivory/70">
                    Membership, stewardship, sermons and pastoral care — held together in one considered workspace for your whole church.
                </p>
                <div class="rule-gold mt-10 pt-8 text-sm leading-7 text-ivory/60">
                    “And whatever you do, in word or deed, do everything in the name of the Lord Jesus, giving thanks to God the Father through him.” — Colossians 3:17 (ESV)
                </div>
            </div>

            <div class="relative text-xs text-ivory/45">
                <p class="font-semibold uppercase tracking-[0.16em] text-gold-soft">REAGANSOFT INNOVATION LIMITED</p>
                <p class="mt-2">
                    <a class="hover:text-ivory" href="https://reagansoftinnovation.com" target="_blank" rel="noopener noreferrer">reagansoftinnovation.com</a>
                    <span class="mx-2 text-ivory/25">|</span>
                    <a class="hover:text-ivory" href="tel:0772514889">0772514889</a>
                </p>
            </div>
        </div>

        <div class="flex flex-col">
            <div class="flex items-center justify-between px-6 py-6 sm:px-10 lg:justify-end">
                <a href="{{ route('home') }}" class="flex items-center gap-2 lg:hidden" aria-label="Back to home">
                    <span class="grid size-9 place-items-center rounded-[2px] bg-navy text-gold">
                        <svg viewBox="0 0 32 32" class="size-5" fill="none" aria-hidden="true">
                            <path d="M16 3.5c5.2 3.7 8.5 8.2 8.5 13.3A8.5 8.5 0 0 1 16 25.3a8.5 8.5 0 0 1-8.5-8.5C7.5 11.7 10.8 7.2 16 3.5Z" stroke="currentColor" stroke-width="1.4"/>
                            <path d="M16 9.5v13M10.8 15.6h10.4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span class="font-display text-base text-navy">KINGDOM CONNECT</span>
                </a>
                <a href="{{ route('home') }}" class="hidden text-sm text-ink/60 hover:text-navy lg:inline">Back to website</a>
            </div>

            <main id="main" class="mx-auto flex w-full max-w-xl flex-1 flex-col justify-center px-6 pb-16 sm:px-10">
                @if (session('status'))
                    <div class="mb-7"><x-alert type="success" :message="session('status')" /></div>
                @endif

                @if ($errors->any())
                    <div class="mb-7">
                        <x-alert type="error" title="Please review the highlighted fields">
                            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </x-alert>
                    </div>
                @endif

                {{ $slot }}
            </main>

            <p class="px-6 pb-8 text-center text-xs text-ink/45 lg:hidden">
                Built by REAGANSOFT INNOVATION LIMITED ·
                <a class="hover:text-gold" href="tel:0772514889">0772514889</a>
            </p>
        </div>
    </div>
</body>
</html>
