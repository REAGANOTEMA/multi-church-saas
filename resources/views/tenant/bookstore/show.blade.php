<x-app-layout title="Product">
    <div class="grid gap-8 lg:grid-cols-[0.95fr_1.05fr] lg:items-start">
        <div class="overflow-hidden rounded-[2px] border border-navy/10 bg-parchment folio-shadow paper-grain">
            @if ($product->cover_path)
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->cover_path) }}" alt="{{ $product->title }}" class="aspect-square w-full object-cover">
            @else
                <div class="grid aspect-square place-items-center">
                    <span class="font-display text-7xl text-navy/15">{{ Str::limit($product->title, 1, '') }}</span>
                </div>
            @endif
        </div>

        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Bookstore · {{ $product->category?->name ?? ($product->isDigital() ? 'Digital resource' : 'Book') }}</p>
            <h2 class="mt-2 font-display text-4xl text-navy">{{ $product->title }}</h2>
            <p class="mt-4 font-display text-2xl text-emerald">{{ $product->currency ?? 'UGX' }} {{ number_format((float) $product->price, 2) }}</p>

            <div class="rule-gold mt-6 pt-6 text-sm leading-8 text-ink/70">
                <p>{{ $product->description ?: 'No description recorded for this resource.' }}</p>
            </div>

            <dl class="mt-7 grid gap-4 sm:grid-cols-2">
                <div><dt class="text-[10px] uppercase tracking-[0.16em] text-ink/50">Format</dt><dd class="mt-1 capitalize text-navy">{{ str_replace('_', ' ', $product->product_type ?? 'physical') }}</dd></div>
                <div><dt class="text-[10px] uppercase tracking-[0.16em] text-ink/50">Availability</dt><dd class="mt-1 text-navy">{{ $product->isDigital() ? 'Immediate digital access' : ($product->stock > 0 ? $product->stock.' in stock' : 'Out of stock') }}</dd></div>
                @if ($product->isbn)<div><dt class="text-[10px] uppercase tracking-[0.16em] text-ink/50">ISBN</dt><dd class="mt-1 font-mono text-xs text-navy">{{ $product->isbn }}</dd></div>@endif
                @if ($product->pages)<div><dt class="text-[10px] uppercase tracking-[0.16em] text-ink/50">Pages</dt><dd class="mt-1 text-navy">{{ $product->pages }}</dd></div>@endif
            </dl>

            <div class="mt-8 flex flex-wrap gap-3">
                <form method="POST" action="{{ route('bookstore.cart.add', $product) }}">
                    @csrf
                    <x-button type="submit">Add to cart</x-button>
                </form>
                <x-button :href="route('bookstore.index')" variant="secondary">Continue browsing</x-button>
            </div>
        </div>
    </div>
</x-app-layout>
