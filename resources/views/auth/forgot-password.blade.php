<x-auth-layout title="Reset password">
    <div>
        <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-gold">Account recovery</p>
        <h1 class="mt-4 font-display text-4xl leading-tight text-navy sm:text-5xl">Reset your password.</h1>
        <p class="mt-4 text-sm leading-7 text-ink/65">
            Enter the email address your church administrator registered for you. If an account exists, we will send a secure reset link.
        </p>
    </div>

    <form method="POST" action="{{ route('password.email') }}" class="mt-10 space-y-6">
        @csrf
        <x-form-input name="email" type="email" label="Email address" :value="old('email')" autocomplete="email" required placeholder="you@church.org" />
        <x-button type="submit" :full="true" size="lg">Email password reset link</x-button>
    </form>

    <div class="rule-gold mt-10 pt-7 text-sm text-ink/65">
        <p>
            Remembered your password?
            <a href="{{ route('login') }}" class="font-semibold text-navy underline decoration-gold underline-offset-4 hover:text-gold">Return to sign in</a>
        </p>
    </div>

    <p class="mt-8 text-[10px] leading-5 text-ink/45">
        {{ config('kingdom.name') }} — {{ config('kingdom.developer') }} —
        <a href="{{ config('kingdom.developer_url') }}" target="_blank" rel="noopener noreferrer" class="text-navy underline decoration-gold/50 underline-offset-2 hover:text-gold">{{ config('kingdom.developer_url') }}</a> —
        <a href="tel:{{ config('kingdom.developer_phone') }}" class="hover:text-gold">{{ config('kingdom.developer_phone') }}</a>
    </p>
</x-auth-layout>
