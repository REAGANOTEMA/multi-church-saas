@php
    $users = $users ?? collect();
    $search = $search ?? '';
@endphp

<x-app-layout title="Users and passwords">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Platform admin</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Users and passwords</h2>
            <p class="mt-2 text-sm text-ink/55">Reset a password for any account without needing the current password.</p>
        </div>
        <p class="text-sm text-ink/55">{{ $users->total() }} account{{ $users->total() === 1 ? '' : 's' }} found</p>
    </div>

    <x-card :padded="false" class="mt-7">
        <x-slot:actions>
            <form method="GET" action="{{ route('admin.users') }}" class="flex flex-wrap gap-2" role="search">
                <label for="search" class="sr-only">Search users</label>
                <input id="search" type="search" name="search" value="{{ $search }}" placeholder="Search name or email" class="w-56 rounded-[2px] border border-navy/15 bg-white px-3 py-2 text-sm focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15">
                <x-button type="submit" size="sm">Search</x-button>
                @if ($search !== '')
                    <x-button :href="route('admin.users')" variant="ghost" size="sm">Clear</x-button>
                @endif
            </form>
        </x-slot:actions>

        @if ($users->count())
            <div class="divide-y divide-navy/10">
                @foreach ($users as $user)
                    <div class="px-6 py-5">
                        <div class="flex flex-wrap items-start justify-between gap-5">
                            <div class="min-w-0">
                                <p class="font-medium text-navy">{{ $user->name }}</p>
                                <p class="mt-0.5 text-sm text-ink/60">{{ $user->email }}</p>
                                <p class="mt-1 text-xs text-ink/45">{{ $user->church?->name ?? 'Platform account' }} · {{ ucfirst($user->status ?? 'unknown') }}</p>
                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    @foreach ($user->roleSlugs() as $role)
                                        <x-badge tone="slate">{{ str_replace('_', ' ', $role) }}</x-badge>
                                    @endforeach
                                </div>
                            </div>

                            <details class="w-full max-w-xl rounded-[2px] border border-navy/10 bg-parchment/30">
                                <summary class="cursor-pointer px-4 py-2.5 text-sm font-semibold text-navy">Reset password</summary>
                                <form method="POST" action="{{ route('admin.users.password.update', $user) }}" class="grid gap-4 border-t border-navy/10 px-4 py-4 sm:grid-cols-2">
                                    @csrf
                                    @method('PUT')

                                    <x-form-input name="password" type="password" label="New password" required autocomplete="new-password" />
                                    <x-form-input name="password_confirmation" type="password" label="Confirm password" required autocomplete="new-password" />

                                    <div class="sm:col-span-2">
                                        <x-button type="submit" size="sm" onclick="return confirm('Reset the password for {{ e($user->email) }}?')">Update password</x-button>
                                    </div>
                                </form>
                            </details>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="border-t border-navy/10 px-5 py-4">
                {{ $users->withQueryString()->links() }}
            </div>
        @else
            <div class="p-6">
                <x-empty-state title="No users found" description="Try a different search term, or check back once accounts have been created." />
            </div>
        @endif
    </x-card>
</x-app-layout>
