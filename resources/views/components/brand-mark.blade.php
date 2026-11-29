@props([
    'tone' => 'dark',
    'compact' => false,
    'size' => 'md',
    'showSubtext' => null,
    'showRecognition' => false,
    'label' => null,
])

@php
    $markSizes = ['xs' => 'size-7', 'sm' => 'size-9', 'md' => 'size-11', 'lg' => 'size-14', 'xl' => 'size-18'];
    $titleSizes = ['xs' => 'text-sm', 'sm' => 'text-base', 'md' => 'text-lg', 'lg' => 'text-2xl', 'xl' => 'text-3xl'];
    $sizeKey = array_key_exists($size, $markSizes) ? $size : 'md';
    $markClass = $compact && $size === 'md' ? $markSizes['sm'] : $markSizes[$sizeKey];
    $titleClass = $compact && $size === 'md' ? $titleSizes['sm'] : $titleSizes[$sizeKey];
    $subtext = $showSubtext ?? ! $compact;
    $titleTone = $tone === 'light' ? 'text-ivory' : 'text-navy';
    $accentTone = $tone === 'light' ? 'text-gold-soft' : 'text-gold';
    $quietTone = $tone === 'light' ? 'text-ivory/50' : 'text-ink/50';
    $name = $label ?: config('kingdom.name');
@endphp

<span class="inline-flex min-w-0 items-center gap-3">
    <svg viewBox="0 0 192 192" class="{{ $markClass }} shrink-0" fill="none" aria-hidden="true">
        <rect width="192" height="192" rx="24" class="fill-navy-deep" />
        <rect x="16" y="16" width="160" height="160" rx="16" class="stroke-gold" stroke-opacity="0.55" stroke-width="2" />
        <path d="M96 38c28 20 45 44 45 70a45 45 0 0 1-90 0c0-26 17-50 45-70Z" class="stroke-gold" stroke-width="5" stroke-linejoin="round" />
        <path d="M96 66v60M70 96h52" class="stroke-ivory" stroke-width="6" stroke-linecap="round" />
    </svg>
    <span class="min-w-0 leading-tight">
        <span class="block truncate font-display {{ $titleClass }} tracking-wide {{ $titleTone }}">{{ $name }}</span>
        @if ($subtext)
            <span class="block text-[10px] font-semibold uppercase tracking-[0.22em] {{ $accentTone }}">A {{ \Illuminate\Support\Str::replaceLast(' Limited', '', config('kingdom.developer')) }}</span>
        @endif
        @if ($showRecognition)
            <span class="mt-1 block text-[9px] uppercase tracking-[0.16em] {{ $quietTone }}">
                <a class="hover:text-gold" href="{{ config('kingdom.developer_url') }}" target="_blank" rel="noopener noreferrer">{{ config('kingdom.developer') }}</a>
                <span aria-hidden="true"> · </span>
                <a class="hover:text-gold" href="tel:{{ config('kingdom.developer_phone') }}">{{ config('kingdom.developer_phone') }}</a>
            </span>
        @endif
    </span>
</span>
