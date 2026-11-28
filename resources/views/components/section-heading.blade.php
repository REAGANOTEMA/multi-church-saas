@props([
    'eyebrow' => null,
    'title' => '',
    'description' => null,
    'align' => 'left',
    'dark' => false,
    'as' => 'h2',
])

@php
    $alignment = $align === 'center' ? 'mx-auto max-w-3xl text-center' : 'max-w-3xl';
@endphp

<div {{ $attributes->merge(['class' => $alignment]) }}>
    @if ($eyebrow)
        <p class="text-[11px] font-semibold uppercase tracking-[0.24em] {{ $dark ? 'text-gold-soft' : 'text-gold' }}">{{ $eyebrow }}</p>
    @endif
    <{{ $as }} class="mt-3 font-display text-3xl leading-[1.15] tracking-tight sm:text-4xl lg:text-[2.75rem] {{ $dark ? 'text-ivory' : 'text-navy' }}">{{ $title }}</{{ $as }}>
    @if ($description)
        <p class="mt-4 text-base leading-8 {{ $dark ? 'text-ivory/70' : 'text-ink/65' }}">{{ $description }}</p>
    @endif
    @if (isset($action))
        <div class="mt-6">{{ $action }}</div>
    @endif
</div>
