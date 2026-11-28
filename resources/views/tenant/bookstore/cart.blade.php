@php
    $items = $cart?->items ?? collect();
    $subtotal = $items->sum(fn ($item) => (float) ($item->product->price ?? 0) * $item->quantity);
    $currency = $items->first()?->product?->currency ?? 'UGX';
@endphp

<x-app-layout title="Cart">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Resources</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Your cart</h2>
        </div>
        <x-button :href="route('bookstore.index')" variant="secondary" size="sm">Continue browsing</x-button>
    </div>

    @if ($items->count())
        <div class="mt-7 grid gap-6 lg:grid-cols-[1.3fr_0.7fr] lg:items-start">
            <x-card :padded="false">
                <x-table :columns="['Resource', 'Price', 'Quantity', 'Line total']" caption="Cart items" dense>
                    @foreach ($items as $item)
                        <tr>
                            <td class="px-3 py-4">
                                <span class="block font-medium text-navy">{{ $item->product?->title ?? 'Unavailable resource' }}</span>
                                <span class="mt-0.5 block text-xs text-ink/50">{{ $item->product?->isDigital() ? 'Digital' : 'Physical' }}</span>
                            </td>
                            <td class="px-3 py-4 text-ink/60">{{ $currency }} {{ number_format((float) ($item->product->price ?? 0), 0) }}</td>
                            <td class="px-3 py-4 text-navy">{{ $item->quantity }}</td>
                            <td class="px-3 py-4 font-medium text-navy">{{ $currency }} {{ number_format((float) ($item->product->price ?? 0) * $item->quantity, 0) }}</td>
                        </tr>
                    @endforeach
                </x-table>
            </x-card>

            <x-card title="Checkout" eyebrow="Order summary">
                <div class="flex justify-between text-sm"><span class="text-ink/55">Subtotal</span><span class="text-navy">{{ $currency }} {{ number_format($subtotal, 0) }}</span></div>
                <div class="mt-3 flex justify-between text-sm"><span class="text-ink/55">Tax</span><span class="text-navy">{{ $currency }} 0</span></div>
                <div class="rule-gold mt-5 flex justify-between pt-5 font-display text-xl text-navy"><span>Total</span><span>{{ $currency }} {{ number_format($subtotal, 0) }}</span></div>

                <form method="POST" action="{{ route('bookstore.checkout') }}" class="mt-7 space-y-5">
                    @csrf
                    <x-form-input name="customer_name" label="Full name" :value="old('customer_name', auth()->user()?->displayName())" required />
                    <x-form-input name="customer_email" type="email" label="Email" :value="old('customer_email', auth()->user()?->email)" required />
                    <x-form-input name="customer_phone" label="Phone" :value="old('customer_phone', auth()->user()?->phone)" />
                    <x-button type="submit" variant="emerald" class="w-full">Place order</x-button>
                </form>
                <p class="mt-4 text-xs leading-6 text-ink/50">Payments are processed by the configured test gateway. Digital resources are made available after confirmation.</p>
            </x-card>
        </div>
    @else
        <div class="mt-7">
            <x-empty-state title="Your cart is empty" description="Browse the bookstore and add a resource to get started.">
                <x-slot:action><x-button :href="route('bookstore.index')" size="sm">Browse bookstore</x-button></x-slot:action>
            </x-empty-state>
        </div>
    @endif
</x-app-layout>
