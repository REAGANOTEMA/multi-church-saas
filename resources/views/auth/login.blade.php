<x-auth-layout title="Sign in">
    <div>
        <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-gold">Welcome back</p>
        <h1 class="mt-4 font-display text-4xl leading-tight text-navy sm:text-5xl">Sign in to your workspace.</h1>
        <p class="mt-4 text-sm leading-7 text-ink/65">Use the email address your church administrator registered for you.</p>
    </div>

    <form method="POST" action="{{ route('login.submit') }}" class="mt-10 space-y-6">
        @csrf
        <x-form-input name="email" type="email" label="Email address" :value="old('email')" autocomplete="email" required placeholder="you@church.org" />
        <x-form-input name="password" type="password" label="Password" autocomplete="current-password" required placeholder="Your password" />
        <div class="flex flex-wrap items-center justify-between gap-4">
            <x-form-input name="remember" type="checkbox" label="Keep me signed in" :value="old('remember', false)" />
        </div>

        <x-button type="submit" :full="true" size="lg">Sign in</x-button>
    </form>

    <div class="rule-gold mt-10 pt-7">
        <p class="text-sm text-ink/65">
            New to Church Cloud?
            <a href="{{ route('register') }}" class="font-semibold text-navy underline decoration-gold underline-offset-4 hover:text-gold">Create a church workspace</a>
        </p>
        <p class="mt-3 text-xs text-ink/50">
            Two-factor authentication is supported. If your account uses it, we will ask for your code after sign in.
        </p>
    </div>
</x-auth-layout>
