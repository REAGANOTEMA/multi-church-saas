@php
    $paymentTone = match ($order->payment_status) {
        'paid' => 'emerald',
        'failed' => 'rose',
        default => 'gold',
    };
@endphp

<x-app-layout title="Order {{ $order->order_no }}">
    <div class="mx-auto max-w-3xl">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Bookstore</p>
                <h2 class="mt-1 font-display text-3xl text-navy">Order {{ $order->order_no }}</h2>
                <p class="mt-2 text-sm text-ink/55">Placed {{ $order->created_at?->format('j F Y, H:i') ?? 'recently' }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <x-badge :tone="$paymentTone">{{ ucfirst($order->payment_status ?? 'pending') }}</x-badge>
                <x-badge :tone="$order->status === 'confirmed' ? 'emerald' : 'slate'">{{ ucfirst($order->status ?? 'pending') }}</x-badge>
            </div>
        </div>

        <x-card class="mt-7" :padded="false">
            <div class="border-b border-navy/10 px-5 py-4">
                <p class="text-xs text-ink/55">
                    Thank you, <span class="font-medium text-navy">{{ $order->customer_name }}</span>.
                    @if ($order->payment_status === 'paid')
                        Your order is confirmed and a receipt is available for <span class="text-navy">{{ $order->customer_email }}</span>.
                    @elseif ($order->payment_status === 'failed')
                        Payment was not confirmed. No resources have been released for this order.
                    @else
                        We are waiting for the payment provider to confirm this order. Your access will update automatically when payment is confirmed.
                    @endif
                </p>
            </div>
            <x-table :columns="['Resource', 'Price', 'Quantity', 'Line total']" caption="Order items" dense>
                @foreach ($order->items as $item)
                    <tr>
                        <td class="px-3 py-4 font-medium text-navy">{{ $item->title_snapshot }}</td>
                        <td class="px-3 py-4 text-ink/60">{{ $order->currency ?? 'UGX' }} {{ number_format((float) $item->price, 0) }}</td>
                        <td class="px-3 py-4 text-navy">{{ $item->quantity }}</td>
                        <td class="px-3 py-4 font-medium text-navy">{{ $order->currency ?? 'UGX' }} {{ number_format((float) $item->price * $item->quantity, 0) }}</td>
                    </tr>
                @endforeach
            </x-table>
            <div class="border-t border-navy/10 px-5 py-5">
                <div class="flex justify-between text-sm"><span class="text-ink/55">Subtotal</span><span class="text-navy">{{ $order->currency ?? 'UGX' }} {{ number_format((float) $order->subtotal, 0) }}</span></div>
                <div class="mt-2 flex justify-between text-sm"><span class="text-ink/55">Tax</span><span class="text-navy">{{ $order->currency ?? 'UGX' }} {{ number_format((float) $order->tax, 0) }}</span></div>
                <div class="rule-gold mt-4 flex justify-between pt-4 font-display text-2xl text-navy"><span>Total</span><span>{{ $order->currency ?? 'UGX' }} {{ number_format((float) $order->total, 0) }}</span></div>
            </div>
        </x-card>

        <x-card class="mt-6" title="Payment details" eyebrow="Receipt">
            <dl class="grid gap-4 sm:grid-cols-2">
                <div><dt class="text-[10px] uppercase tracking-[0.16em] text-ink/50">Provider</dt><dd class="mt-1 capitalize text-navy">{{ $order->provider ?? 'test' }}</dd></div>
                <div><dt class="text-[10px] uppercase tracking-[0.16em] text-ink/50">Reference</dt><dd class="mt-1 font-mono text-xs text-navy">{{ $order->reference ?? '-' }}</dd></div>
                <div><dt class="text-[10px] uppercase tracking-[0.16em] text-ink/50">Paid at</dt><dd class="mt-1 text-navy">{{ $order->paid_at?->format('j M Y, H:i') ?? '-' }}</dd></div>
                <div><dt class="text-[10px] uppercase tracking-[0.16em] text-ink/50">Phone</dt><dd class="mt-1 text-navy">{{ $order->customer_phone ?? '-' }}</dd></div>
            </dl>
            <div class="mt-6 flex flex-wrap gap-3 border-t border-navy/10 pt-5">
                <x-button :href="route('bookstore.index')" variant="secondary">Back to bookstore</x-button>
                <x-button type="button" onclick="window.print()" variant="ghost">Print order</x-button>
            </div>
        </x-card>
    </div>
</x-app-layout>
