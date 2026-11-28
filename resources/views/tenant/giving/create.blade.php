@php
    $projects = $projects ?? collect();
@endphp

<x-app-layout title="Record giving">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Stewardship</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Record a gift</h2>
        </div>
        <x-button :href="route('giving.index')" variant="secondary" size="sm">Back to giving</x-button>
    </div>

    <x-card class="mt-7" description="Gifts are recorded and receipted immediately. Fields marked with an asterisk are required.">
        <form method="POST" action="{{ route('giving.store') }}" class="space-y-8">
            @csrf

            <section>
                <p class="mb-4 text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">Donor</p>
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <x-form-input name="member_id" type="number" label="Member ID" :value="old('member_id')" min="1" help="Optional, for existing members." />
                    <x-form-input name="donor_name" label="Donor name" :value="old('donor_name')" placeholder="Name or 'Anonymous'" />
                    <x-form-input name="donor_email" type="email" label="Donor email" :value="old('donor_email')" />
                    <x-form-input name="donor_phone" label="Donor phone" :value="old('donor_phone')" />
                    <x-form-input name="is_anonymous" type="checkbox" label="Keep this gift anonymous" :value="old('is_anonymous', false)" />
                </div>
            </section>

            <section class="rule-gold pt-8">
                <p class="mb-4 text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">Gift details</p>
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <x-form-select name="category" label="Category" :options="['tithe' => 'Tithe', 'offering' => 'Offering', 'project' => 'Project giving', 'missions' => 'Missions', 'welfare' => 'Welfare', 'other' => 'Other']" :value="old('category')" required />
                    <x-form-input name="subcategory" label="Subcategory" :value="old('subcategory')" />
                    <x-form-input name="amount" type="number" label="Amount" :value="old('amount')" min="1" step="0.01" required />
                    <x-form-input name="currency" label="Currency" :value="old('currency', 'UGX')" required />
                    <x-form-select name="payment_method" label="Payment method" :options="['cash' => 'Cash', 'bank_transfer' => 'Bank transfer', 'mobile_money' => 'Mobile money', 'card' => 'Card', 'online' => 'Online']" :value="old('payment_method')" placeholder="Select method" />
                    <x-form-input name="provider" label="Provider / reference" :value="old('provider')" placeholder="e.g. MTN, bank name" />
                    <x-form-select name="project_id" label="Project" :options="$projects->mapWithKeys(fn ($project) => [$project->id => $project->title])->all()" :value="old('project_id')" placeholder="No specific project" />
                    <x-form-input name="idempotency_key" label="Idempotency key" :value="old('idempotency_key')" help="Optional, prevents duplicate charges." />
                </div>
                <div class="mt-5">
                    <x-form-input name="notes" type="textarea" :rows="3" label="Notes" :value="old('notes')" />
                </div>
            </section>

            <div class="flex flex-wrap items-center justify-end gap-3 border-t border-navy/10 pt-6">
                <x-button type="submit" variant="emerald">Record gift</x-button>
            </div>
        </form>
    </x-card>
</x-app-layout>
