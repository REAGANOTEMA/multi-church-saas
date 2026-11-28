@php
    $plans = $plans ?? collect();
@endphp

<x-app-layout title="Plans">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Platform admin</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Plans</h2>
        </div>
        <x-button :href="route('pricing')" variant="secondary" size="sm">View public pricing</x-button>
    </div>

    <div class="mt-8 grid gap-8 lg:grid-cols-[22rem_minmax(0,1fr)] lg:items-start">
        <x-card title="Create a plan" eyebrow="New plan" description="Features are entered as a comma-separated list.">
            <x-plan-fields :action="route('admin.plans.store')" submit-label="Create plan" />
        </x-card>

        <div class="space-y-4">
            @forelse ($plans as $plan)
                <x-card :title="$plan->name" :eyebrow="$plan->slug" :description="$plan->description" :padded="false">
                    <x-slot:actions>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-badge :tone="$plan->is_active ? 'emerald' : 'slate'">{{ $plan->is_active ? 'Active' : 'Inactive' }}</x-badge>
                            <x-badge tone="parchment">Order {{ $plan->sort_order }}</x-badge>
                        </div>
                    </x-slot:actions>

                    <div class="border-b border-navy/10 px-6 py-5 text-sm">
                        <div class="flex flex-wrap gap-x-8 gap-y-3">
                            <span class="text-ink/60">Monthly <span class="ml-1 font-semibold text-navy">{{ $plan->currency }} {{ number_format((float) $plan->monthly_price, 2) }}</span></span>
                            <span class="text-ink/60">Quarterly <span class="ml-1 font-semibold text-navy">{{ $plan->currency }} {{ number_format((float) $plan->quarterly_price, 2) }}</span></span>
                            <span class="text-ink/60">Annual <span class="ml-1 font-semibold text-navy">{{ $plan->currency }} {{ number_format((float) $plan->annual_price, 2) }}</span></span>
                        </div>
                        <div class="mt-4 flex flex-wrap gap-x-8 gap-y-3 text-ink/60">
                            <span>Members <span class="ml-1 font-semibold text-navy">{{ $plan->max_members ?? 'Unlimited' }}</span></span>
                            <span>Branches <span class="ml-1 font-semibold text-navy">{{ $plan->max_branches }}</span></span>
                            <span>Ministries <span class="ml-1 font-semibold text-navy">{{ $plan->max_ministries ?? 'Unlimited' }}</span></span>
                            <span>Storage <span class="ml-1 font-semibold text-navy">{{ number_format($plan->max_storage_mb) }} MB</span></span>
                        </div>
                        @if (count($plan->features ?? []))
                            <div class="mt-4 flex flex-wrap gap-2">
                                @foreach ($plan->features as $feature)
                                    <x-badge tone="parchment">{{ $feature }}</x-badge>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="px-6 py-5">
                        <details class="group">
                            <summary class="cursor-pointer list-none text-sm font-semibold text-navy hover:text-gold">
                                <span class="inline-flex items-center gap-2">
                                    <svg viewBox="0 0 24 24" class="size-4 transition-transform group-open:rotate-90" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="m9 6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    Edit {{ $plan->name }}
                                </span>
                            </summary>
                            <div class="mt-6">
                                <x-plan-fields :action="route('admin.plans.update', $plan)" method="PUT" :plan="$plan" submit-label="Update plan" />
                            </div>
                        </details>

                        <form method="POST" action="{{ route('admin.plans.destroy', $plan) }}" class="mt-5 border-t border-navy/10 pt-5">
                            @csrf
                            @method('DELETE')
                            <x-button type="submit" variant="danger" size="sm" onclick="return confirm('Delete this plan?')">Delete plan</x-button>
                        </form>
                    </div>
                </x-card>
            @empty
                <x-empty-state title="No plans configured" description="Create your first plan using the form to make it available on the public pricing page." />
            @endforelse
        </div>
    </div>
</x-app-layout>
