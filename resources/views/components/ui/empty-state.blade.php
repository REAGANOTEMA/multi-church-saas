@props(['title' => 'Nothing here yet', 'message' => 'When records are available, they will appear here.'])

<div {{ $attributes->merge(['class' => 'relative overflow-hidden rounded-[2px] border border-dashed border-navy/20 bg-parchment/35 px-6 py-12 text-center']) }}>
    <div class="pointer-events-none absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-transparent via-gold/50 to-transparent"></div>
    <div class="mx-auto grid size-14 place-items-center rounded-full bg-white text-gold folio-shadow">
        <svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M12 3l2.5 5 5.5.8-4 3.9.9 5.5-4.9-2.6L7.1 18.2 8 12.7 4 8.8 9.5 8 12 3Z" stroke-linejoin="round"/></svg>
    </div>
    <p class="mt-5 font-display text-2xl text-navy">{{ $title }}</p>
    <p class="mx-auto mt-2 max-w-xl text-sm leading-7 text-ink/65">{{ $message }}</p>
    @if(trim($slot))<div class="mt-5">{{ $slot }}</div>@endif
</div>
