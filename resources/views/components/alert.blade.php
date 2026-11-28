@props([
    'type' => 'success',
    'message' => null,
    'title' => null,
])

@php
    $styles = [
        'success' => ['border' => 'border-emerald/25', 'bg' => 'bg-emerald/5', 'text' => 'text-emerald', 'role' => 'status', 'icon' => 'M5 12.5 10 17l9-10'],
        'error' => ['border' => 'border-red-200', 'bg' => 'bg-red-50', 'text' => 'text-red-700', 'role' => 'alert', 'icon' => 'M12 8v5M12 16.5h.01M10.3 3.9 2.8 17a1.5 1.5 0 0 0 1.3 2.2h15.8a1.5 1.5 0 0 0 1.3-2.2L13.7 3.9a1.9 1.9 0 0 0-3.4 0Z'],
        'warning' => ['border' => 'border-gold/40', 'bg' => 'bg-parchment/60', 'text' => 'text-[#8a6a10]', 'role' => 'status', 'icon' => 'M12 8v5M12 16.5h.01M12 3 2.5 20h19L12 3Z'],
        'info' => ['border' => 'border-navy/15', 'bg' => 'bg-white', 'text' => 'text-navy', 'role' => 'status', 'icon' => 'M12 11v6M12 7.5h.01M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Z'],
    ];
    $style = $styles[$type] ?? $styles['info'];
@endphp

<div {{ $attributes->merge(['class' => "flex gap-4 rounded-[2px] border {$style['border']} {$style['bg']} px-5 py-4", 'role' => $style['role']]) }}>
    <svg viewBox="0 0 24 24" class="mt-0.5 size-5 shrink-0 {{ $style['text'] }}" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
        <path d="{{ $style['icon'] }}" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    <div class="min-w-0 text-sm leading-6 text-ink">
        @if ($title)
            <p class="font-semibold text-navy">{{ $title }}</p>
        @endif
        @if ($message)
            <p>{{ $message }}</p>
        @endif
        {{ $slot }}
    </div>
</div>
