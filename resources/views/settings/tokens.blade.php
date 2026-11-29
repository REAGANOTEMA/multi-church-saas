<x-app-layout title="API tokens">
    <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_22rem] lg:items-start">
        <div>
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">Access</p>
                    <h2 class="mt-1 font-display text-2xl text-navy">Your API tokens</h2>
                </div>
                <p class="text-xs text-ink/50">{{ ($tokens ?? collect())->count() }} total</p>
            </div>

            @if (($tokens ?? collect())->count())
                <div class="mt-6 space-y-3">
                    @foreach ($tokens as $token)
                        <article class="flex flex-wrap items-center justify-between gap-4 rounded-[2px] border border-navy/10 bg-white/85 p-5 folio-shadow">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-3">
                                    <p class="font-display text-lg text-navy">{{ $token->name }}</p>
                                    <x-badge :tone="$token->revoked_at ? 'rose' : 'emerald'">{{ $token->revoked_at ? 'Revoked' : 'Active' }}</x-badge>
                                </div>
                                <p class="mt-2 text-xs text-ink/55">
                                    Created {{ $token->created_at?->format('j M Y') ?? '—' }}
                                    <span class="mx-2 text-navy/20">·</span>
                                    Expires {{ $token->expires_at?->format('j M Y') ?? 'never' }}
                                </p>
                            </div>
                            @if (! $token->revoked_at)
                                <form method="POST" action="{{ route('settings.tokens.destroy', $token) }}">
                                    @csrf
                                    @method('DELETE')
                                    <x-button type="submit" variant="danger" size="sm" onclick="return confirm('Revoke this token?')">Revoke</x-button>
                                </form>
                            @endif
                        </article>
                    @endforeach
                </div>
            @else
                <div class="mt-6">
                    <x-empty-state title="No API tokens yet" description="Create a token when you need to connect KINGDOM CONNECT to another trusted tool.">
                        <x-slot:action><span class="text-xs text-ink/50">Use the form to create your first token.</span></x-slot:action>
                    </x-empty-state>
                </div>
            @endif
        </div>

        <x-card title="Create a token" eyebrow="New access" description="The token value is shown once after creation. Copy it immediately.">
            <form method="POST" action="{{ route('settings.tokens.store') }}" class="space-y-5">
                @csrf
                <x-form-input name="name" label="Token name" :value="old('name')" required placeholder="e.g. Finance integration" />
                <x-form-input name="expires_in_days" type="number" label="Expires in (days)" :value="old('expires_in_days')" min="1" max="365" help="Leave blank for a token that does not expire." />
                <x-button type="submit" :full="true">Create token</x-button>
            </form>
        </x-card>
    </div>

    <div class="rule-gold mt-10 pt-6 text-xs leading-6 text-ink/55">
        <p class="font-semibold text-navy">Keep tokens safe</p>
        <p>Treat tokens like passwords. Revoke any token you no longer recognise or use.</p>
    </div>
</x-app-layout>
