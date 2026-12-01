@props(['label', 'value', 'hint' => null])

<div {{ $attributes->merge(['class' => 'folio-shadow relative overflow-hidden rounded-[2px] border border-navy/10 bg-white p-5']) }}>
    <div class="pointer-events-none absolute right-0 top-0 h-16 w-16 bg-gradient-to-bl from-gold/15 to-transparent"></div>
    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-navy/55">{{ $label }}</p>
    <p class="mt-2 font-display text-3xl text-navy">{{ $value }}</p>
    @if($hint)<p class="mt-2 text-xs leading-6 text-ink/60">{{ $hint }}</p>@endif
</div>
