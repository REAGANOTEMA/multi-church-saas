@props([
    'label' => '',
    'value' => '—',
    'hint' => null,
    'tone' => 'navy',
])

@php
    $tones = [
        'navy' => 'border-navy/10 bg-white/90 text-navy',
        'gold' => 'border-gold/35 bg-parchment/50 text-navy',
        'emerald' => 'border-emerald/20 bg-emerald/5 text-emerald',
        'dark' => 'border-navy bg-navy text-ivory',
    ];
    $toneClass = $tones[$tone] ?? $tones['navy'];
@endphp

<article {{ $attributes->merge(['class' => "rounded-[2px] border px-5 py-5 folio-shadow {$toneClass}"]) }}>
    <div class="flex items-start justify-between gap-3">
        <p class="text-[10px] font-semibold uppercase tracking-[0.18em] {{ $tone === 'dark' ? 'text-gold-soft' : 'text-ink/55' }}">{{ $label }}</p>
        @if (isset($icon))
            <span class="{{ $tone === 'dark' ? 'text-gold-soft' : 'text-gold' }}">{!! $icon !!}</span>
        @endif
    </div>
    <p class="mt-4 font-display text-3xl leading-none tracking-tight sm:text-[2rem]">{{ $value }}</p>
    @if ($hint)
        <p class="mt-3 text-xs leading-5 {{ $tone === 'dark' ? 'text-ivory/60' : 'text-ink/55' }}">{{ $hint }}</p>
    @endif
</article>
