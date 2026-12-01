@php
    $secret = (string) ($setup['secret'] ?? '');
    $uri = (string) ($setup['uri'] ?? '');
    $recoveryCodes = $setup['recovery_codes'] ?? [];
@endphp

<x-auth-layout title="Security setup">
    <div>
        <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-gold">Account security</p>
        <h1 class="mt-4 font-display text-4xl leading-tight text-navy sm:text-5xl">Protect your workspace.</h1>
        <p class="mt-4 text-sm leading-7 text-ink/65">
            Add an authenticator app to your account. Keep your recovery codes somewhere safe - each one works once.
        </p>
    </div>

    <div class="mt-9 rounded-[2px] border border-navy/12 bg-white p-6 folio-shadow sm:p-8">
        <div class="min-w-0">
            <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">1 · Scan or open the link</p>
            <p class="mt-2 text-sm leading-7 text-ink/65">Use your authenticator app to add this account. If you are on another device, open the setup link directly.</p>
            @if ($uri !== '')
                <a href="{{ $uri }}" class="mt-3 block break-all text-xs text-navy underline decoration-gold underline-offset-4 hover:text-gold">Open authenticator setup link</a>
                <p class="mt-2 break-all rounded-[2px] bg-parchment/60 px-3 py-2 font-mono text-[10px] leading-5 text-ink/55">{{ $uri }}</p>
            @else
                <p class="mt-3 text-xs text-ink/50">A setup link will be available once your secret is generated.</p>
            @endif

            <p class="mt-6 text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">2 · Or enter the secret</p>
            <code class="mt-2 block break-all rounded-[2px] border border-navy/12 bg-parchment/40 px-3 py-2 text-sm tracking-[0.14em] text-navy">{{ $secret }}</code>
        </div>
    </div>

    <section class="mt-9 rule-gold pt-8">
        <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">Recovery codes</p>
        @if (count($recoveryCodes))
            <ul class="mt-4 grid gap-2 sm:grid-cols-2">
                @foreach ($recoveryCodes as $code)
                    <li class="rounded-[2px] border border-navy/10 bg-white px-3 py-2 font-mono text-sm text-navy">{{ $code }}</li>
                @endforeach
            </ul>
            <p class="mt-3 text-xs text-ink/55">Store these offline. They will not be shown again in full.</p>
        @else
            <div class="mt-4">
                <x-empty-state compact title="No recovery codes available" description="Confirm a code below to finish enabling two-factor authentication." />
            </div>
        @endif
    </section>

    <form method="POST" action="{{ route('mfa.confirm') }}" class="mt-9 space-y-6">
        @csrf
        <div>
            <label for="code" class="block text-xs font-semibold text-navy">Confirmation code</label>
            <input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" maxlength="6" required placeholder="000000"
                   @class(['mt-2 block w-full rounded-[2px] border bg-white px-4 py-3 text-center font-mono text-xl tracking-[0.45em] text-navy focus:outline-none focus:ring-2', $errors->has('code') ? 'border-red-300 focus:border-red-400 focus:ring-red-100' : 'border-navy/15 focus:border-emerald focus:ring-emerald/15'])>
            @error('code')
                <p class="mt-2 text-xs text-red-700">{{ $message }}</p>
            @enderror
        </div>
        <x-button type="submit" :full="true">Enable two-factor authentication</x-button>
    </form>

    <div class="rule-gold mt-9 pt-7">
        <p class="text-xs text-ink/55">Already enabled? You can turn it off at any time by confirming your password.</p>
        <form method="POST" action="{{ route('mfa.disable') }}" class="mt-5 max-w-sm space-y-3">
            @csrf
            @method('DELETE')
            <x-form-input name="password" type="password" label="Current password" autocomplete="current-password" required help="Required to disable two-factor authentication." />
            <x-button type="submit" variant="danger" size="sm">Disable two-factor</x-button>
        </form>
    </div>

    <p class="mt-8 text-[10px] leading-5 text-ink/45">
        {{ config('kingdom.name') }} - {{ config('kingdom.developer') }} -
        <a href="{{ config('kingdom.developer_url') }}" target="_blank" rel="noopener noreferrer" class="text-navy underline decoration-gold/50 underline-offset-2 hover:text-gold">{{ config('kingdom.developer_url') }}</a> -
        <a href="tel:{{ config('kingdom.developer_phone') }}" class="hover:text-gold">{{ config('kingdom.developer_phone') }}</a>
    </p>
</x-auth-layout>
