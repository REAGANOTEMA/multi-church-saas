@props(['title' => null, 'church' => null, 'embedType' => 'widget'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <x-brand-head :title="$title ?: (($church?->name ?? 'KINGDOM CONNECT').' Widget')" description="Embeddable KINGDOM CONNECT church widget." />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        body { background: transparent; }
        .embed-shell { max-width: 760px; margin: 0 auto; padding: 12px; }
    </style>
</head>
<body class="min-h-dvh text-ink">
<div class="embed-shell">
    <div class="folio-shadow rounded-[2px] border border-navy/10 bg-ivory p-5 sm:p-6">
        <div class="flex items-start justify-between gap-4 border-b border-navy/10 pb-4">
            <div class="min-w-0">
                <p class="text-[10px] font-semibold uppercase tracking-[0.24em] text-gold">{{ $church?->name ?? config('kingdom.name') }}</p>
                <h1 class="mt-1 font-display text-3xl text-navy">{{ $title ?? 'Widget' }}</h1>
            </div>
            @if ($logo = $church?->logoUrl())
                <img src="{{ $logo }}" alt="" class="size-12 rounded-[2px] border border-gold/20 bg-white object-contain p-1" loading="lazy">
            @endif
        </div>

        @if (session('status'))
            <div class="mt-4"><x-alert type="success" :message="session('status')" /></div>
        @endif
        @if ($errors->any())
            <div class="mt-4">
                <x-alert type="error" title="Please review the form">
                    <ul class="mt-2 list-disc space-y-1 pl-5 text-sm">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </x-alert>
            </div>
        @endif

        <div class="mt-5">{{ $slot }}</div>

        <div class="mt-6 border-t border-navy/10 pt-4 text-[11px] uppercase tracking-[0.16em] text-navy/45">
            Powered by <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-gold hover:text-navy">{{ config('kingdom.name') }}</a>
        </div>
    </div>
</div>
</body>
</html>
