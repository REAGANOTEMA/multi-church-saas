@php
    $planOptions = ($plans ?? collect())->mapWithKeys(fn ($plan) => [$plan->slug => $plan->name.' - '.$plan->currency.' '.number_format((float) $plan->monthly_price, 0).' / month'])->all();
@endphp

<x-auth-layout title="Create your workspace">
    <div>
        <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-gold">Get started</p>
        <h1 class="mt-4 font-display text-4xl leading-tight text-navy sm:text-5xl">Create your church workspace.</h1>
        <p class="mt-4 text-sm leading-7 text-ink/65">Your first 14 days are on us. No card details are needed to begin.</p>
    </div>

    <form method="POST" action="{{ route('register.submit') }}" class="mt-9 space-y-8">
        @csrf

        <section>
            <p class="mb-4 text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">Church details</p>
            <div class="grid gap-5 sm:grid-cols-2">
                <x-form-input name="church_name" label="Church name" :value="old('church_name')" required placeholder="Grace Ministries" />
                <x-form-input name="legal_name" label="Legal name" :value="old('legal_name')" placeholder="Registered entity name" />
                <x-form-input name="email" type="email" label="Church email" :value="old('email')" autocomplete="email" required placeholder="office@church.org" />
                <x-form-input name="phone" label="Church phone" :value="old('phone')" autocomplete="tel" />
                <x-form-input name="country" label="Country" :value="old('country', 'Uganda')" />
                <x-form-input name="city" label="City" :value="old('city')" placeholder="Kampala" />
                <x-form-select name="timezone" label="Timezone" :options="['Africa/Kampala' => 'Africa/Kampala', 'Africa/Nairobi' => 'Africa/Nairobi', 'UTC' => 'UTC']" :value="old('timezone', 'Africa/Kampala')" placeholder="Select timezone" />
                <x-form-select name="currency" label="Currency" :options="['UGX' => 'UGX - Ugandan Shilling', 'KES' => 'KES - Kenyan Shilling', 'USD' => 'USD - US Dollar']" :value="old('currency', 'UGX')" placeholder="Select currency" />
            </div>
        </section>

        <section class="rule-gold pt-8">
            <p class="mb-4 text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">Primary administrator</p>
            <div class="grid gap-5 sm:grid-cols-2">
                <x-form-input name="admin_name" label="Your full name" :value="old('admin_name')" autocomplete="name" required placeholder="Full name" />
                <x-form-input name="admin_email" type="email" label="Administrator email" :value="old('admin_email')" autocomplete="email" required placeholder="name@example.org" />
                <x-form-input name="password" type="password" label="Password" autocomplete="new-password" required help="At least 10 characters." />
                <x-form-input name="password_confirmation" type="password" label="Confirm password" autocomplete="new-password" required />
            </div>
        </section>

        <section class="rule-gold pt-8">
            <p class="mb-4 text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">Plan</p>
            <x-form-select name="plan" label="Choose a starting plan" :options="$planOptions" :value="old('plan')" placeholder="Default plan" help="You can change your plan later from your subscription settings." />
            <p class="mt-4 rounded-[2px] border border-gold/30 bg-parchment/50 px-4 py-3 text-xs leading-6 text-ink/65">
                Your subscription begins as a 14-day trial. We will never charge you before the trial ends.
            </p>
        </section>

        <x-button type="submit" :full="true" size="lg">Create workspace</x-button>

        <p class="text-center text-sm text-ink/60">
            Already have an account?
            <a href="{{ route('login') }}" class="font-semibold text-navy underline decoration-gold underline-offset-4 hover:text-gold">Sign in</a>
        </p>
    </form>

    <p class="mt-8 text-[10px] leading-5 text-ink/45">
        {{ config('kingdom.name') }} - {{ config('kingdom.developer') }} -
        <a href="{{ config('kingdom.developer_url') }}" target="_blank" rel="noopener noreferrer" class="text-navy underline decoration-gold/50 underline-offset-2 hover:text-gold">{{ config('kingdom.developer_url') }}</a> -
        <a href="tel:{{ config('kingdom.developer_phone') }}" class="hover:text-gold">{{ config('kingdom.developer_phone') }}</a>
    </p>
</x-auth-layout>
