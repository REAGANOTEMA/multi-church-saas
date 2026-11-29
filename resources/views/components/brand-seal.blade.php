@props(['size' => 'md'])

@php
    $sizes = ['sm' => 'size-20', 'md' => 'size-28', 'lg' => 'size-40', 'xl' => 'size-56'];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
@endphp

<span class="brand-seal {{ $sizeClass }} {{ $attributes->get('class') }}" aria-hidden="true">
    <svg viewBox="0 0 192 192" class="size-full" fill="none">
        <rect width="192" height="192" rx="24" class="fill-navy-deep" />
        <rect x="16" y="16" width="160" height="160" rx="16" class="stroke-gold" stroke-opacity="0.55" stroke-width="2" />
        <path d="M96 38c28 20 45 44 45 70a45 45 0 0 1-90 0c0-26 17-50 45-70Z" class="stroke-gold" stroke-width="5" stroke-linejoin="round" />
        <path d="M96 66v60M70 96h52" class="stroke-ivory" stroke-width="6" stroke-linecap="round" />
    </svg>
</span>
