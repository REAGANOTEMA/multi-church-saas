@props([
    'title' => 'Nothing here yet',
    'description' => null,
    'compact' => false,
])

<div {{ $attributes->merge(['class' => 'rounded-[2px] border border-dashed border-navy/20 bg-white/60 text-center '.($compact ? 'px-5 py-8' : 'px-6 py-14')]) }}>
    <svg viewBox="0 0 48 48" class="mx-auto size-10 text-gold" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
        <path d="M24 5c8.3 5.9 13.5 13 13.5 21A13.5 13.5 0 0 1 24 39.5 13.5 13.5 0 0 1 10.5 26C10.5 18 15.7 10.9 24 5Z"/>
        <path d="M24 14v20M15 24h18" stroke-linecap="round"/>
    </svg>
    <p class="mt-4 font-display text-lg text-navy">{{ $title }}</p>
    @if ($description)
        <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-ink/60">{{ $description }}</p>
    @endif
    @if (isset($action))
        <div class="mt-6">{{ $action }}</div>
    @endif
</div>
