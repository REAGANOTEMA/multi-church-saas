@php
    $church = $church ?? null;
    $plans = $plans ?? collect();
    $current = $current ?? null;
    $invoices = $invoices ?? collect();
    $transactions = $transactions ?? collect();
    $providers = collect(config('kingdom.payment_providers', []))
        ->reject(fn ($label, $key) => $key === 'test' && ! config('services.payments.allow_test'));
@endphp

<x-app-layout title="Subscription">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">{{ $church?->name ?? 'Church workspace' }}</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Plan & billing</h2>
            <p class="mt-2 text-sm text-ink/55">Plan records, invoices and payment confirmation from your configured gateway.</p>
        </div>
        <x-badge :tone="$current && $current->isUsable() ? 'emerald' : 'gold'">
            {{ $current ? ucfirst($current->status) : 'No active plan' }}
        </x-badge>
    </div>

    @if (session('status'))
        <div class="mt-6"><x-alert type="success">{{ session('status') }}</x-alert></div>
    @endif
    @if ($errors->any())
        <div class="mt-6"><x-alert type="error">{{ $errors->first() }}</x-alert></div>
    @endif

    <x-card class="mt-7" title="Current plan" eyebrow="Workspace access" description="Billing status is read from subscription and invoice records.">
        @if ($current)
            <dl class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <div><dt class="text-[10px] uppercase tracking-[0.16em] text-ink/50">Plan</dt><dd class="mt-1 font-display text-xl text-navy">{{ $current->plan?->name ?? '—' }}</dd></div>
                <div><dt class="text-[10px] uppercase tracking-[0.16em] text-ink/50">Cycle</dt><dd class="mt-1 capitalize text-navy">{{ $current->billing_cycle }}</dd></div>
                <div><dt class="text-[10px] uppercase tracking-[0.16em] text-ink/50">Started</dt><dd class="mt-1 text-navy">{{ $current->starts_at?->format('j M Y') ?? '—' }}</dd></div>
                <div><dt class="text-[10px] uppercase tracking-[0.16em] text-ink/50">Ends</dt><dd class="mt-1 text-navy">{{ $current->ends_at?->format('j M Y') ?? '—' }}</dd></div>
            </dl>
        @else
            <x-empty-state compact title="No active subscription" description="Choose a plan below to create a real subscription and invoice." />
        @endif
    </x-card>

    <section class="mt-10">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">Choose a plan</p>
            <h3 class="mt-1 font-display text-2xl text-navy">Plan selection</h3>
        </div>

        @if ($plans->count())
            <form method="POST" action="{{ url('/subscriptions/plan') }}" class="mt-6 space-y-6">
                @csrf
                <fieldset>
                    <legend class="sr-only">Select a plan</legend>
                    <div class="grid gap-4 lg:grid-cols-3">
                        @foreach ($plans as $plan)
                            <label class="block cursor-pointer rounded-[2px] border border-navy/12 bg-white/85 p-6 folio-shadow">
                                <input type="radio" name="plan_id" value="{{ $plan->id }}" class="sr-only" @checked(old('plan_id') == $plan->id) required>
                                <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">{{ $plan->name }}</p>
                                <p class="mt-4 font-display text-3xl text-navy">{{ $plan->currency }} {{ number_format((float) $plan->monthly_price, 0) }}<span class="ml-1 text-sm font-sans text-ink/50">/ month</span></p>
                                <p class="mt-3 text-xs leading-6 text-ink/60">{{ $plan->description ?: 'Church workspace plan.' }}</p>
                                <p class="mt-4 text-xs text-ink/55">Quarterly: {{ $plan->currency }} {{ number_format((float) $plan->quarterly_price, 0) }} · Annual: {{ $plan->currency }} {{ number_format((float) $plan->annual_price, 0) }}</p>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
                <div class="grid gap-6 rounded-[2px] border border-navy/10 bg-white/80 p-6 sm:grid-cols-[minmax(0,20rem)_auto] sm:items-end">
                    <x-form-select name="billing_cycle" label="Billing cycle" :options="['monthly' => 'Monthly', 'quarterly' => 'Quarterly', 'annual' => 'Annual']" :value="old('billing_cycle', 'monthly')" required />
                    <x-button type="submit">Select plan</x-button>
                </div>
                <p class="text-xs leading-6 text-ink/55">Selecting a plan creates an invoice with a pending payment status. Payment is only confirmed after the gateway responds successfully.</p>
            </form>
        @else
            <div class="mt-6">
                <x-empty-state title="No plans available" description="Active plans will appear here when they are configured." />
            </div>
        @endif
    </section>

    <section class="mt-10 grid gap-6 xl:grid-cols-2 xl:items-start">
        <x-card title="Invoices" eyebrow="Billing" description="Invoice amounts and statuses stored for this church.">
            @if ($invoices->count())
                <div class="space-y-5">
                    @foreach ($invoices as $invoice)
                        <div class="rounded-[2px] border border-navy/10 bg-white/70 p-5">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <p class="font-mono text-xs text-ink/50">{{ $invoice->invoice_no }}</p>
                                    <p class="mt-1 font-display text-xl text-navy">{{ $invoice->currency }} {{ number_format((float) $invoice->amount, 2) }}</p>
                                    <p class="mt-1 text-xs text-ink/55">{{ $invoice->subscription?->plan?->name ?? 'Plan unavailable' }} · {{ $invoice->subscription?->billing_cycle ?? '—' }}</p>
                                </div>
                                <x-badge :tone="$invoice->status === 'paid' ? 'emerald' : ($invoice->status === 'cancelled' ? 'slate' : 'gold')">{{ ucfirst($invoice->status ?? 'pending') }}</x-badge>
                            </div>
                            @if ($invoice->status !== 'paid')
                                <form method="POST" action="{{ url('/subscriptions/invoices/'.$invoice->id.'/pay') }}" class="mt-5 grid gap-3 sm:grid-cols-[minmax(0,14rem)_minmax(0,14rem)_auto] sm:items-end">
                                    @csrf
                                    <div>
                                        <label for="provider-{{ $invoice->id }}" class="block text-xs font-semibold text-navy">Provider</label>
                                        <select id="provider-{{ $invoice->id }}" name="provider" required class="mt-2 block w-full rounded-[2px] border border-navy/15 bg-white px-3.5 py-2.5 text-sm focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15">
                                            @foreach ($providers as $key => $label)
                                                <option value="{{ $key }}">{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label for="idempotency-{{ $invoice->id }}" class="block text-xs font-semibold text-navy">Idempotency key</label>
                                        <input id="idempotency-{{ $invoice->id }}" type="text" name="idempotency_key" maxlength="191" class="mt-2 block w-full rounded-[2px] border border-navy/15 bg-white px-3.5 py-2.5 text-sm focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15">
                                    </div>
                                    <x-button type="submit" size="sm">Confirm payment</x-button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <x-empty-state compact title="No invoices" description="Invoices are generated when a plan is selected." />
            @endif
        </x-card>

        <x-card title="Payment transactions" eyebrow="Gateway" description="Transaction statuses reflect real gateway results only.">
            @if ($transactions->count())
                <x-table :columns="['Reference', 'Amount', 'Provider', 'Status', 'Processed']" caption="Subscription payment transactions" dense>
                    @foreach ($transactions as $transaction)
                        <tr class="hover:bg-parchment/30">
                            <td class="px-3 py-3 font-mono text-xs text-ink/60">{{ $transaction->reference ?: '—' }}</td>
                            <td class="px-3 py-3 text-ink/70">{{ $transaction->currency }} {{ number_format((float) $transaction->amount, 2) }}</td>
                            <td class="px-3 py-3 text-ink/60">{{ $transaction->provider }}</td>
                            <td class="px-3 py-3"><x-badge :tone="$transaction->status === 'completed' ? 'emerald' : ($transaction->status === 'failed' ? 'rose' : 'gold')">{{ ucfirst($transaction->status) }}</x-badge></td>
                            <td class="px-3 py-3 text-ink/60">{{ $transaction->processed_at?->format('j M Y, H:i') ?? '—' }}</td>
                        </tr>
                    @endforeach
                </x-table>
            @else
                <x-empty-state compact title="No payment attempts" description="Gateway attempts for subscription invoices will appear here." />
            @endif
        </x-card>
    </section>
</x-app-layout>
