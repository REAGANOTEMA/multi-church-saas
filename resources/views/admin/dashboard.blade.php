@php
    $recentChurches = $recentChurches ?? collect();
    $adminLinks = [
        ['route' => 'admin.churches', 'label' => 'Review churches', 'description' => 'Approve new workspaces and manage status.'],
        ['route' => 'admin.plans', 'label' => 'Manage plans', 'description' => 'Adjust pricing, limits and included features.'],
        ['route' => 'admin.subscriptions', 'label' => 'View subscriptions', 'description' => 'Follow every church plan and billing cycle.'],
        ['route' => 'admin.users', 'label' => 'Reset user passwords', 'description' => 'Update passwords for any account on the platform.'],
        ['route' => 'admin.announcements', 'label' => 'Platform announcements', 'description' => 'Broadcast system updates to churches.'],
        ['route' => 'admin.support', 'label' => 'Support tickets', 'description' => 'Respond to church support requests.'],
        ['route' => 'admin.audit-logs', 'label' => 'Audit logs', 'description' => 'Review platform and tenant actions.'],
    ];
@endphp

<x-app-layout title="Platform overview">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Platform admin</p>
            <h2 class="mt-2 font-display text-3xl text-navy sm:text-4xl">The whole platform, at a glance.</h2>
        </div>
        <x-badge tone="navy">{{ config('app.name', 'KINGDOM CONNECT') }}</x-badge>
    </div>

    <section class="mt-9 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Churches" :value="number_format($churchCount ?? 0)" hint="Registered workspaces" />
        <x-stat-card label="Pending review" :value="number_format($pendingCount ?? 0)" hint="Awaiting approval" tone="gold" />
        <x-stat-card label="Active subscriptions" :value="number_format($activeSubscriptions ?? 0)" hint="Trial, active or grace" tone="emerald" />
        <x-stat-card label="Revenue" :value="'UGX '.number_format((float) ($revenue ?? 0), 0)" hint="Completed payments" tone="dark" />
    </section>

    <section class="mt-8 grid gap-6 lg:grid-cols-[1.4fr_0.6fr]">
        <x-card title="Recently registered churches" eyebrow="Directory" description="The ten newest workspaces on the platform." :padded="false">
            @if ($recentChurches->count())
                <x-table :columns="['Church', 'Email', 'Status', 'Registered']" caption="Recently registered churches">
                    @foreach ($recentChurches as $church)
                        <tr class="hover:bg-parchment/30">
                            <td class="px-3 py-4 font-medium text-navy">{{ $church->name }}</td>
                            <td class="px-3 py-4 text-ink/65">{{ $church->email }}</td>
                            <td class="px-3 py-4">
                                <x-badge :tone="match ($church->status) { 'active' => 'emerald', 'pending' => 'gold', 'suspended' => 'rose', default => 'slate' }">{{ ucfirst($church->status ?? 'unknown') }}</x-badge>
                            </td>
                            <td class="px-3 py-4 text-ink/60">{{ $church->created_at?->format('j M Y') ?? '-' }}</td>
                        </tr>
                    @endforeach
                </x-table>
            @else
                <div class="p-6">
                    <x-empty-state compact title="No churches registered yet" description="New church workspaces will appear here as soon as they register." />
                </div>
            @endif
        </x-card>

        <x-card title="Console shortcuts" eyebrow="Manage" description="Jump to the area you need.">
            <div class="space-y-3">
                @foreach ($adminLinks as $link)
                    <a href="{{ route($link['route']) }}" class="group block rounded-[2px] border border-navy/10 px-4 py-3 transition-colors hover:border-gold/50 hover:bg-parchment/30">
                        <span class="block text-sm font-semibold text-navy group-hover:text-gold">{{ $link['label'] }}</span>
                        <span class="mt-1 block text-xs text-ink/55">{{ $link['description'] }}</span>
                    </a>
                @endforeach
            </div>
        </x-card>
    </section>
</x-app-layout>

