@props(['title' => 'Welcome'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <x-brand-head :title="$title" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-dvh bg-ivory paper-grain">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:bg-navy focus:px-4 focus:py-2 focus:text-ivory">Skip to content</a>

    <div class="grid min-h-dvh lg:grid-cols-[minmax(0,1fr)_minmax(0,1.05fr)]">
        <div class="brand-cinema relative hidden overflow-hidden px-12 py-14 text-ivory lg:flex lg:flex-col lg:justify-between">
            <div class="brand-glow pointer-events-none absolute -right-24 -top-24 size-[30rem]" aria-hidden="true"></div>
            <x-brand-seal size="lg" class="pointer-events-none absolute -right-10 bottom-10 opacity-50" />
            <div class="relative hidden lg:block">
                <a href="{{ route('home') }}" aria-label="Back to {{ config('kingdom.name') }} home">
                    <x-brand-mark tone="light" size="md" :showRecognition="true" />
                </a>
            </div>

            <div class="relative max-w-lg">
                <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-gold-soft">Built for ministry</p>
                <h2 class="mt-6 font-display text-5xl leading-[1.08] tracking-tight xl:text-6xl">
                    A quieter place to do sacred work.
                </h2>
                <p class="mt-7 text-base leading-8 text-ivory/70">
                    Membership, stewardship, sermons and pastoral care — held together in one considered workspace for your whole church.
                </p>
                <div class="rule-gold mt-10 pt-8 text-sm leading-7 text-ivory/60">
                    {{ config('kingdom.scriptures.colossians.0') }} — {{ config('kingdom.scriptures.colossians.1') }} ({{ config('kingdom.bible_translation') }})
                </div>
            </div>

            <div class="relative text-xs text-ivory/45">
                <p class="font-semibold uppercase tracking-[0.16em] text-gold-soft">{{ config('kingdom.developer') }}</p>
                <p class="mt-2">
                    <a class="hover:text-ivory" href="{{ config('kingdom.developer_url') }}" target="_blank" rel="noopener noreferrer">{{ parse_url(config('kingdom.developer_url'), PHP_URL_HOST) }}</a>
                    <span class="mx-2 text-ivory/25">|</span>
                    <a class="hover:text-ivory" href="tel:{{ config('kingdom.developer_phone') }}">{{ config('kingdom.developer_phone') }}</a>
                </p>
            </div>
        </div>

        <div class="flex flex-col">
            <div class="flex items-center justify-between px-6 py-6 sm:px-10 lg:justify-end">
                <a href="{{ route('home') }}" class="min-w-0 lg:hidden" aria-label="Back to home">
                    <x-brand-mark size="sm" />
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

            <p class="px-6 pb-8 text-center text-xs leading-6 text-ink/45 lg:hidden">
                {{ config('kingdom.name') }} · {{ config('kingdom.developer') }} ·
                <a class="hover:text-gold" href="{{ config('kingdom.developer_url') }}" target="_blank" rel="noopener noreferrer">{{ parse_url(config('kingdom.developer_url'), PHP_URL_HOST) }}</a> ·
                <a class="hover:text-gold" href="tel:{{ config('kingdom.developer_phone') }}">{{ config('kingdom.developer_phone') }}</a>
            </p>
        </div>
    </div>
</body>
</html>
