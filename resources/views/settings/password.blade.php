<x-app-layout title="Change password">
    <div class="max-w-2xl">
        <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Security</p>
        <h2 class="mt-2 font-display text-3xl text-navy">Change your password</h2>
        <p class="mt-2 text-sm leading-6 text-ink/60">Use a unique password with at least ten characters. Every signed-in account can update its own password here.</p>

        <x-card class="mt-7" title="Password details" eyebrow="Account" description="Confirm your current password before saving the new one.">
            <form method="POST" action="{{ route('settings.password.update') }}" class="space-y-6">
                @csrf
                @method('PUT')

                <x-form-input name="current_password" type="password" label="Current password" required autocomplete="current-password" />
                <x-form-input name="password" type="password" label="New password" required autocomplete="new-password" help="Minimum ten characters." />
                <x-form-input name="password_confirmation" type="password" label="Confirm new password" required autocomplete="new-password" />

                <div class="flex flex-wrap items-center justify-end gap-3 border-t border-navy/10 pt-6">
                    <x-button :href="route('dashboard')" variant="secondary">Cancel</x-button>
                    <x-button type="submit">Update password</x-button>
                </div>
            </form>
        </x-card>
    </div>
</x-app-layout>
