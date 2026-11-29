<x-auth-layout title="Choose a new password">
    <div>
        <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-gold">Account recovery</p>
        <h1 class="mt-4 font-display text-4xl leading-tight text-navy sm:text-5xl">Choose a new password.</h1>
        <p class="mt-4 text-sm leading-7 text-ink/65">
            Use at least ten characters. Your new password protects the records and people entrusted to this workspace.
        </p>
    </div>

    <form method="POST" action="{{ route('password.update') }}" class="mt-10 space-y-6">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-form-input name="email" type="email" label="Email address" :value="old('email', $email)" autocomplete="email" required placeholder="you@church.org" />
        <x-form-input name="password" type="password" label="New password" autocomplete="new-password" required help="At least 10 characters." />
        <x-form-input name="password_confirmation" type="password" label="Confirm new password" autocomplete="new-password" required />
        <x-button type="submit" :full="true" size="lg">Update password</x-button>
    </form>

    <div class="rule-gold mt-10 pt-7 text-sm text-ink/65">
        <p>
            Need another link?
            <a href="{{ route('password.request') }}" class="font-semibold text-navy underline decoration-gold underline-offset-4 hover:text-gold">Request a new reset link</a>
        </p>
    </div>

    <p class="mt-8 text-[10px] leading-5 text-ink/45">
        {{ config('kingdom.name') }} — {{ config('kingdom.developer') }} —
        <a href="{{ config('kingdom.developer_url') }}" target="_blank" rel="noopener noreferrer" class="text-navy underline decoration-gold/50 underline-offset-2 hover:text-gold">{{ config('kingdom.developer_url') }}</a> —
        <a href="tel:{{ config('kingdom.developer_phone') }}" class="hover:text-gold">{{ config('kingdom.developer_phone') }}</a>
    </p>
</x-auth-layout>
