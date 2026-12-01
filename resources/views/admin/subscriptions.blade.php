@php
    $subscriptions = $subscriptions ?? collect();
@endphp

<x-app-layout title="Subscriptions">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Platform admin</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Subscriptions</h2>
        </div>
        <p class="text-sm text-ink/55">{{ $subscriptions->total() }} subscription{{ $subscriptions->total() === 1 ? '' : 's' }}</p>
    </div>

    <x-card class="mt-7" :padded="false">
        @if ($subscriptions->count())
            <x-table :columns="['Church', 'Plan', 'Cycle', 'Status', 'Starts', 'Ends']" caption="Platform subscriptions">
                @foreach ($subscriptions as $subscription)
                    <tr class="hover:bg-parchment/30">
                        <td class="px-3 py-4">
                            <span class="block font-medium text-navy">{{ $subscription->church?->name ?? 'Removed church' }}</span>
                            <span class="mt-0.5 block text-xs text-ink/50">{{ $subscription->church?->email ?? '' }}</span>
                        </td>
                        <td class="px-3 py-4 text-ink/70">{{ $subscription->plan?->name ?? 'Removed plan' }}</td>
                        <td class="px-3 py-4 capitalize text-ink/60">{{ $subscription->billing_cycle }}</td>
                        <td class="px-3 py-4">
                            <x-badge :tone="in_array($subscription->status, ['active', 'trial', 'grace']) ? 'emerald' : ($subscription->status === 'cancelled' ? 'slate' : 'rose')">
                                {{ ucfirst($subscription->status) }}
                            </x-badge>
                        </td>
                        <td class="px-3 py-4 text-ink/60">{{ $subscription->starts_at?->format('j M Y') ?? '-' }}</td>
                        <td class="px-3 py-4 text-ink/60">{{ $subscription->ends_at?->format('j M Y') ?? '-' }}</td>
                    </tr>
                @endforeach
            </x-table>

            <div class="border-t border-navy/10 px-5 py-4">
                {{ $subscriptions->links() }}
            </div>
        @else
            <div class="p-6">
                <x-empty-state title="No subscriptions yet" description="Subscriptions will appear here as churches choose their plans." />
            </div>
        @endif
    </x-card>
</x-app-layout>
