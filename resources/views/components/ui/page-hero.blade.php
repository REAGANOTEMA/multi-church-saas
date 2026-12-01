@props(['title', 'eyebrow' => null, 'subtitle' => null])

<div {{ $attributes->merge(['class' => 'relative overflow-hidden rounded-[2px] border border-navy/10 bg-white p-6 sm:p-8']) }}>
    <div class="pointer-events-none absolute -right-10 -top-10 size-36 rounded-full bg-gold/10 blur-2xl"></div>
    <div class="pointer-events-none absolute -bottom-8 left-10 size-24 rounded-full bg-navy/5 blur-xl"></div>
    <div class="relative">
        @if($eyebrow)<p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-gold">{{ $eyebrow }}</p>@endif
        <h2 class="mt-2 font-display text-3xl text-navy sm:text-4xl">{{ $title }}</h2>
        @if($subtitle)<p class="mt-3 max-w-3xl text-sm leading-7 text-ink/70">{{ $subtitle }}</p>@endif
        {{ $slot }}
    </div>
</div>
