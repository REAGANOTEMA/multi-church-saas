@php
    $details = [
        'Email' => $member->email ?? '-',
        'Phone' => $member->phone ?? '-',
        'Gender' => $member->gender ? ucfirst($member->gender) : '-',
        'Date of birth' => $member->date_of_birth?->format('j M Y') ?? '-',
        'Address' => $member->address ?? '-',
        'City' => $member->city ?? '-',
        'Occupation' => $member->occupation ?? '-',
        'Employer' => $member->employer ?? '-',
        'Marital status' => $member->marital_status ? ucfirst($member->marital_status) : '-',
        'Baptism date' => $member->baptism_date?->format('j M Y') ?? '-',
        'Joined at' => $member->joined_at?->format('j M Y') ?? '-',
        'Member number' => $member->member_no ?? '-',
    ];
@endphp

<x-app-layout title="Member profile">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Church directory</p>
            <h2 class="mt-1 font-display text-3xl text-navy">{{ $member->fullName() }}</h2>
        </div>
        <div class="flex flex-wrap gap-3">
            <x-button :href="route('members.edit', $member)" variant="secondary" size="sm">Edit profile</x-button>
            <form method="POST" action="{{ route('members.destroy', $member) }}">
                @csrf
                @method('DELETE')
                <x-button type="submit" variant="danger" size="sm" onclick="return confirm('Archive this member?')">Archive</x-button>
            </form>
        </div>
    </div>

    <div class="mt-7 grid gap-6 lg:grid-cols-[1.2fr_0.8fr] lg:items-start">
        <x-card title="Member details" eyebrow="Profile" description="Information held for church administration and pastoral care.">
            <dl class="grid gap-x-8 gap-y-5 sm:grid-cols-2">
                @foreach ($details as $label => $value)
                    <div>
                        <dt class="text-[10px] uppercase tracking-[0.16em] text-ink/50">{{ $label }}</dt>
                        <dd class="mt-1 text-sm text-navy">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </x-card>

        <div class="space-y-6">
            <x-card title="Membership" eyebrow="Status">
                <div class="space-y-4">
                    <div class="flex items-center justify-between gap-4 text-sm">
                        <span class="text-ink/55">Status</span>
                        <x-badge :tone="($member->membership_status ?? '') === 'active' ? 'emerald' : 'slate'">{{ ucfirst($member->membership_status ?? 'unknown') }}</x-badge>
                    </div>
                    <div class="flex items-center justify-between gap-4 text-sm">
                        <span class="text-ink/55">Directory visible</span>
                        <span class="text-navy">{{ $member->directory_visible ? 'Yes' : 'No' }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-4 text-sm">
                        <span class="text-ink/55">Consent recorded</span>
                        <span class="text-navy">{{ $member->consent_profile ? 'Yes' : 'Not recorded' }}</span>
                    </div>
                </div>
            </x-card>

            @if ($member->is_minor)
                <x-alert type="warning" title="Minor record" message="Guardian consent is required before this profile is used beyond basic membership administration." />
            @endif

            <x-card title="Notes" eyebrow="Pastoral care" description="Keep notes respectful, factual and confidential.">
                <p class="whitespace-pre-line text-sm leading-7 text-ink/70">{{ $member->notes ?: 'No pastoral notes recorded.' }}</p>
            </x-card>
        </div>
    </div>

    <div class="mt-8">
        <x-button :href="route('members.index')" variant="ghost">← Back to all members</x-button>
    </div>
</x-app-layout>
