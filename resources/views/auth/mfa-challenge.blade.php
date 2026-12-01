<x-auth-layout title="Two-factor verification">
    <div>
        <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-gold">Verify it's you</p>
        <h1 class="mt-4 font-display text-4xl leading-tight text-navy sm:text-5xl">Enter your six-digit code.</h1>
        <p class="mt-4 text-sm leading-7 text-ink/65">
            Open your authenticator app and enter the current code. You may also use a valid recovery code.
        </p>
    </div>

    <form method="POST" action="{{ route('mfa.verify') }}" class="mt-10 space-y-7">
        @csrf
        <div>
            <label for="code" class="block text-xs font-semibold text-navy">Authentication code</label>
            <input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code"
                   maxlength="100" required autofocus
                   placeholder="000000"
                   @class(['mt-2 block w-full rounded-[2px] border bg-white px-4 py-4 text-center font-mono text-2xl tracking-[0.5em] text-navy placeholder:tracking-[0.25em] placeholder:text-ink/25 focus:outline-none focus:ring-2', $errors->has('code') ? 'border-red-300 focus:border-red-400 focus:ring-red-100' : 'border-navy/15 focus:border-emerald focus:ring-emerald/15'])>
            @error('code')
                <p class="mt-2 text-xs text-red-700">{{ $message }}</p>
            @else
                <p class="mt-2 text-xs text-ink/55">Codes refresh every 30 seconds.</p>
            @enderror
        </div>

        <x-button type="submit" :full="true" size="lg">Verify and continue</x-button>
    </form>

    <div class="rule-gold mt-10 pt-7 text-sm text-ink/65">
        <p>
            Need to start again?
            <a href="{{ route('login') }}" class="font-semibold text-navy underline decoration-gold underline-offset-4 hover:text-gold">Return to sign in</a>
        </p>
    </div>

    <p class="mt-8 text-[10px] leading-5 text-ink/45">
        {{ config('kingdom.name') }} - {{ config('kingdom.developer') }} -
        <a href="{{ config('kingdom.developer_url') }}" target="_blank" rel="noopener noreferrer" class="text-navy underline decoration-gold/50 underline-offset-2 hover:text-gold">{{ config('kingdom.developer_url') }}</a> -
        <a href="tel:{{ config('kingdom.developer_phone') }}" class="hover:text-gold">{{ config('kingdom.developer_phone') }}</a>
    </p>
</x-auth-layout>
