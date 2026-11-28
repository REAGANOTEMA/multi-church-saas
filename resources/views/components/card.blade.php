@props([
    'title' => null,
    'eyebrow' => null,
    'description' => null,
    'padded' => true,
    'dark' => false,
])

@php
    $surface = $dark
        ? 'border-navy/10 bg-navy text-ivory'
        : 'border-navy/10 bg-white/90 text-ink';
@endphp

<article {{ $attributes->merge(['class' => "relative rounded-[2px] border {$surface} folio-shadow paper-grain"]) }}>
    @if ($eyebrow || $title || $description || isset($actions))
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-navy/10 px-6 py-5">
            <div class="min-w-0">
                @if ($eyebrow)
                    <p class="text-[10px] font-semibold uppercase tracking-[0.22em] {{ $dark ? 'text-gold-soft' : 'text-gold' }}">{{ $eyebrow }}</p>
                @endif
                @if ($title)
                    <h2 class="mt-1 font-display text-xl {{ $dark ? 'text-ivory' : 'text-navy' }}">{{ $title }}</h2>
                @endif
                @if ($description)
                    <p class="mt-2 text-sm leading-6 {{ $dark ? 'text-ivory/65' : 'text-ink/60' }}">{{ $description }}</p>
                @endif
            </div>
            @if (isset($actions))
                <div class="shrink-0">{{ $actions }}</div>
            @endif
        </div>
    @endif

    <div class="{{ $padded ? 'p-6' : '' }}">{{ $slot }}</div>
</article>
