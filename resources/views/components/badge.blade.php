@props(['tone' => 'navy'])

@php
    $tones = [
        'navy' => 'border-navy/15 bg-navy/5 text-navy',
        'gold' => 'border-gold/30 bg-gold/10 text-[#8a6a10]',
        'emerald' => 'border-emerald/25 bg-emerald/10 text-emerald',
        'parchment' => 'border-navy/10 bg-parchment text-navy',
        'rose' => 'border-red-200 bg-red-50 text-red-700',
        'slate' => 'border-navy/10 bg-white text-ink/60',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-[2px] border px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.14em] '.($tones[$tone] ?? $tones['navy'])]) }}>
    {{ $slot }}
</span>
