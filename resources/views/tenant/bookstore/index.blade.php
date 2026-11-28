@php
    $products = $products ?? collect();
@endphp

<x-app-layout title="Bookstore">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Resources</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Bookstore</h2>
            <p class="mt-2 text-sm text-ink/55">Books, notes and ministry materials curated for your church.</p>
        </div>
        <x-button :href="route('bookstore.cart')" variant="secondary">View cart</x-button>
    </div>

    @if ($products->count())
        <div class="mt-7 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($products as $product)
                <article class="flex flex-col overflow-hidden rounded-[2px] border border-navy/10 bg-white/90 folio-shadow">
                    <a href="{{ route('bookstore.product', $product) }}" class="relative block aspect-[4/3] overflow-hidden bg-parchment">
                        @if ($product->cover_path)
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->cover_path) }}" alt="{{ $product->title }}" class="size-full object-cover transition duration-500 hover:scale-[1.03]">
                        @else
                            <div class="grid size-full place-items-center paper-grain">
                                <span class="font-display text-4xl text-navy/15">{{ Str::limit($product->title, 1, '') }}</span>
                            </div>
                        @endif
                    </a>
                    <div class="flex flex-1 flex-col p-5">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-gold">{{ $product->category?->name ?? ($product->isDigital() ? 'Digital resource' : 'Book') }}</p>
                        <h3 class="mt-2 font-display text-lg leading-snug text-navy"><a class="hover:text-gold" href="{{ route('bookstore.product', $product) }}">{{ $product->title }}</a></h3>
                        <p class="mt-2 line-clamp-2 flex-1 text-xs leading-6 text-ink/55">{{ $product->description ?: 'No description recorded.' }}</p>
                        <div class="mt-5 flex items-center justify-between gap-3 border-t border-navy/10 pt-4">
                            <span class="font-semibold text-navy">{{ $product->currency ?? 'UGX' }} {{ number_format((float) $product->price, 0) }}</span>
                            <form method="POST" action="{{ route('bookstore.cart.add', $product) }}">
                                @csrf
                                <x-button type="submit" size="sm">Add to cart</x-button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-6">{{ $products->links() }}</div>
    @else
        <div class="mt-7">
            <x-empty-state title="The bookstore is empty" description="Active products will appear here for your church community." />
        </div>
    @endif
</x-app-layout>
