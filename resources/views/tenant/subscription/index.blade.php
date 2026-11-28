@php
    $plans = $plans ?? collect();
    $current = $current ?? null;
@endphp

<x-app-layout title="Subscription">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Tenant billing</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Your subscription</h2>
        </div>
        <x-badge :tone="$current && $current->isUsable() ? 'emerald' : 'gold'">
            {{ $current ? ucfirst($current->status) : 'No active plan' }}
        </x-badge>
    </div>

    <x-card class="mt-7" title="Current plan" eyebrow="Workspace access" description="Your ministry modules are available while this subscription is active.">
        @if ($current)
            <dl class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <div><dt class="text-[10px] uppercase tracking-[0.16em] text-ink/50">Plan</dt><dd class="mt-1 font-display text-xl text-navy">{{ $current->plan?->name ?? '—' }}</dd></div>
                <div><dt class="text-[10px] uppercase tracking-[0.16em] text-ink/50">Cycle</dt><dd class="mt-1 capitalize text-navy">{{ $current->billing_cycle }}</dd></div>
                <div><dt class="text-[10px] uppercase tracking-[0.16em] text-ink/50">Started</dt><dd class="mt-1 text-navy">{{ $current->starts_at?->format('j M Y') ?? '—' }}</dd></div>
                <div><dt class="text-[10px] uppercase tracking-[0.16em] text-ink/50">Ends</dt><dd class="mt-1 text-navy">{{ $current->ends_at?->format('j M Y') ?? '—' }}</dd></div>
            </dl>
        @else
            <x-empty-state compact title="No active subscription" description="Choose one of the plans below to unlock all ministry modules for your church." />
        @endif
    </x-card>

    <section class="mt-10">
        <x-section-heading eyebrow="Choose a plan" title="Move to the plan that fits your ministry." description="Your selection takes effect immediately and generates an invoice for your records." />

        @if ($plans->count())
            <form method="POST" action="{{ route('subscribe.store') }}" class="mt-7 space-y-6">
                @csrf
                <fieldset>
                    <legend class="sr-only">Select a plan</legend>
                    <div class="grid gap-4 lg:grid-cols-3">
                        @foreach ($plans as $plan)
                            <label class="relative block cursor-pointer rounded-[2px] border border-navy/12 bg-white/85 p-6 folio-shadow transition-colors has-checked:border-gold has-checked:bg-parchment/30">
                                <input type="radio" name="plan_id" value="{{ $plan->id }}" class="sr-only" @checked(old('plan_id') == $plan->id) required>
                                <span class="absolute right-5 top-5 size-4 rounded-full border border-navy/25 bg-white has-[:checked]:border-emerald" aria-hidden="true"></span>
                                <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">{{ $plan->name }}</p>
                                <p class="mt-4 font-display text-3xl text-navy">{{ $plan->currency }} {{ number_format((float) $plan->monthly_price, 0) }}<span class="ml-1 text-sm font-sans text-ink/50">/ month</span></p>
                                <p class="mt-3 text-xs leading-6 text-ink/60">{{ $plan->description ?: 'Core church workspace and ministry modules.' }}</p>
                                <ul class="mt-5 space-y-2 text-xs text-ink/65">
                                    <li>Up to {{ $plan->max_members ? number_format($plan->max_members) : 'unlimited' }} members</li>
                                    <li>{{ number_format($plan->max_storage_mb) }} MB storage</li>
                                </ul>
                            </label>
                        @endforeach
                    </div>
                    @error('plan_id')
                        <p class="mt-3 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </fieldset>

                <div class="grid gap-6 rounded-[2px] border border-navy/10 bg-white/80 p-6 sm:grid-cols-[minmax(0,20rem)_auto] sm:items-end">
                    <x-form-select name="billing_cycle" label="Billing cycle" :options="['monthly' => 'Monthly', 'quarterly' => 'Quarterly', 'annual' => 'Annual']" :value="old('billing_cycle', 'monthly')" required />
                    <x-button type="submit">Activate subscription</x-button>
                </div>
            </form>
        @else
            <div class="mt-7">
                <x-empty-state title="No plans available" description="Plans are being updated. Contact our team for help choosing the right fit.">
                    <x-slot:action><x-button :href="route('contact')" variant="secondary">Contact us</x-button></x-slot:action>
                </x-empty-state>
            </div>
        @endif
    </section>

    <section class="mt-12 rounded-[2px] bg-navy px-8 py-9 text-ivory">
        <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold-soft">Built by</p>
        <p class="mt-2 font-display text-xl">REAGANSOFT INNOVATION LIMITED</p>
        <p class="mt-2 text-sm text-ivory/60">
            <a class="hover:text-gold-soft" href="https://reagansoftinnovation.com" target="_blank" rel="noopener noreferrer">https://reagansoftinnovation.com</a>
            <span class="mx-2 text-ivory/25">|</span>
            <a class="hover:text-gold-soft" href="tel:0772514889">0772514889</a>
        </p>
    </section>
</x-app-layout>
