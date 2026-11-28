@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0B1F3A">
    <meta name="description" content="A calm, connected workspace for church administration, giving, discipleship and communication.">
    <title>{{ $title ? $title.' — ' : '' }}Reagansoft Church Cloud</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-ivory paper-grain">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:bg-navy focus:px-4 focus:py-2 focus:text-sm focus:text-ivory">Skip to content</a>

    <header class="border-b border-navy/10 bg-ivory/95">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-5 py-4 sm:px-8 lg:px-10">
            <a href="{{ route('home') }}" class="group flex items-center gap-3" aria-label="Reagansoft Church Cloud home">
                <span class="grid size-10 place-items-center rounded-[2px] bg-navy text-gold shadow-sm transition-colors group-hover:bg-navy-soft">
                    <svg viewBox="0 0 32 32" class="size-6" fill="none" aria-hidden="true">
                        <path d="M16 3.5c5.2 3.7 8.5 8.2 8.5 13.3A8.5 8.5 0 0 1 16 25.3a8.5 8.5 0 0 1-8.5-8.5C7.5 11.7 10.8 7.2 16 3.5Z" stroke="currentColor" stroke-width="1.2"/>
                        <path d="M16 9.5v13M10.8 15.6h10.4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                    </svg>
                </span>
                <span class="leading-tight">
                    <span class="block font-display text-lg text-navy">Church Cloud</span>
                    <span class="block text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Reagansoft</span>
                </span>
            </a>

            <nav aria-label="Primary" class="hidden items-center gap-7 md:flex">
                @foreach ([
                    'home' => 'Home',
                    'features' => 'Features',
                    'pricing' => 'Pricing',
                    'about' => 'About',
                    'contact' => 'Contact',
                ] as $route => $label)
                    <a href="{{ route($route) }}"
                       @class(['relative py-1 text-sm font-medium transition-colors', 'text-navy' => request()->routeIs($route), 'text-ink/70 hover:text-navy' => ! request()->routeIs($route)])>
                        {{ $label }}
                        @if (request()->routeIs($route))
                            <span class="absolute -bottom-1 left-0 h-px w-full bg-gold" aria-hidden="true"></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="hidden items-center gap-4 md:flex">
                <a href="{{ route('login') }}" class="text-sm font-medium text-navy hover:text-gold">Sign in</a>
                <x-button :href="route('register')" size="sm">Start free trial</x-button>
            </div>

            <button type="button"
                    class="grid size-10 place-items-center rounded-[2px] border border-navy/20 text-navy md:hidden"
                    aria-label="Open navigation menu"
                    aria-expanded="false"
                    aria-controls="public-navigation"
                    data-menu-toggle>
                <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round"/>
                </svg>
            </button>
        </div>

        <div id="public-navigation" data-menu-panel hidden class="border-t border-navy/10 bg-ivory md:hidden">
            <nav aria-label="Mobile" class="mx-auto flex max-w-7xl flex-col gap-1 px-5 py-4 sm:px-8">
                @foreach ([
                    'home' => 'Home',
                    'features' => 'Features',
                    'pricing' => 'Pricing',
                    'about' => 'About',
                    'contact' => 'Contact',
                ] as $route => $label)
                    <a href="{{ route($route) }}" class="border-b border-navy/5 py-3 text-sm font-medium text-navy">{{ $label }}</a>
                @endforeach
                <div class="mt-4 flex items-center gap-4">
                    <x-button :href="route('register')" size="sm">Start free trial</x-button>
                    <a href="{{ route('login') }}" class="text-sm font-medium text-navy">Sign in</a>
                </div>
            </nav>
        </div>
    </header>

    <main id="main" class="mx-auto w-full max-w-7xl px-5 pb-20 pt-10 sm:px-8 lg:px-10 lg:pt-14">
        @if (session('status'))
            <div class="mb-8"><x-alert type="success" :message="session('status')" /></div>
        @endif

        @if ($errors->any())
            <div class="mb-8">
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

    <footer class="border-t border-navy/10 bg-navy text-ivory">
        <div class="mx-auto max-w-7xl px-5 py-14 sm:px-8 lg:px-10">
            <div class="grid gap-10 md:grid-cols-12">
                <div class="md:col-span-5">
                    <p class="font-display text-2xl">Church Cloud</p>
                    <p class="mt-3 max-w-sm text-sm leading-7 text-ivory/65">
                        One quiet place for membership, stewardship, sermons and pastoral care — built for ministries of every size.
                    </p>
                </div>
                <div class="md:col-span-3">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-gold-soft">Explore</p>
                    <ul class="mt-4 space-y-3 text-sm text-ivory/70">
                        <li><a class="hover:text-gold-soft" href="{{ route('features') }}">Features</a></li>
                        <li><a class="hover:text-gold-soft" href="{{ route('pricing') }}">Pricing</a></li>
                        <li><a class="hover:text-gold-soft" href="{{ route('about') }}">About</a></li>
                        <li><a class="hover:text-gold-soft" href="{{ route('legal') }}">Legal & child safety</a></li>
                    </ul>
                </div>
                <div class="md:col-span-4">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-gold-soft">Developer</p>
                    <p class="mt-4 text-sm text-ivory/70">
                        Designed and built by<br>
                        <span class="font-semibold text-ivory">REAGANSOFT INNOVATION LIMITED</span>
                    </p>
                    <p class="mt-3 text-sm text-ivory/70">
                        <a class="hover:text-gold-soft" href="https://reagansoftinnovation.com" target="_blank" rel="noopener noreferrer">reagansoftinnovation.com</a><br>
                        <a class="hover:text-gold-soft" href="tel:0772514889">0772514889</a>
                    </p>
                </div>
            </div>
            <div class="rule-gold mt-12 flex flex-col gap-2 pt-6 text-xs text-ivory/50 sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ date('Y') }} REAGANSOFT INNOVATION LIMITED. All rights reserved.</p>
                <p>Sacred modern software, made with care.</p>
            </div>
        </div>
    </footer>

    <script>
        document.querySelectorAll('[data-menu-toggle]').forEach(function (button) {
            button.addEventListener('click', function () {
                var panel = document.getElementById(button.getAttribute('aria-controls'));
                if (!panel) return;
                var open = !panel.hidden;
                panel.hidden = open;
                button.setAttribute('aria-expanded', String(!open));
                button.setAttribute('aria-label', open ? 'Open navigation menu' : 'Close navigation menu');
            });
        });
        document.addEventListener('keydown', function (event) {
            if (event.key !== 'Escape') return;
            document.querySelectorAll('[data-menu-panel]').forEach(function (panel) {
                panel.hidden = true;
            });
            document.querySelectorAll('[data-menu-toggle]').forEach(function (button) {
                button.setAttribute('aria-expanded', 'false');
            });
        });
    </script>
</body>
</html>
