@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
    'full' => false,
])

@php
    $base = 'inline-flex items-center justify-center gap-2 rounded-[2px] font-semibold tracking-[0.01em] transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold/70 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50';
    $sizes = [
        'sm' => 'px-3.5 py-2 text-xs',
        'md' => 'px-5 py-2.5 text-sm',
        'lg' => 'px-6 py-3 text-sm',
    ];
    $variants = [
        'primary' => 'bg-navy text-ivory hover:bg-navy-soft',
        'secondary' => 'border border-navy/20 bg-white text-navy hover:border-gold hover:bg-parchment/40',
        'gold' => 'bg-gold text-navy hover:bg-gold-soft',
        'ghost' => 'text-navy hover:bg-parchment/60',
        'danger' => 'border border-red-200 bg-white text-red-700 hover:bg-red-50',
        'emerald' => 'bg-emerald text-white hover:bg-[#0b6654]',
    ];
    $classes = $base.' '.($sizes[$size] ?? $sizes['md']).' '.($variants[$variant] ?? $variants['primary']).($full ? ' w-full' : '');
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
