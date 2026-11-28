<x-app-layout title="Edit member">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Church directory</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Edit {{ $member->fullName() }}</h2>
        </div>
        <x-button :href="route('members.show', $member)" variant="secondary" size="sm">View profile</x-button>
    </div>

    <x-card class="mt-7" description="Update contact details, membership status and consent records.">
        <x-member-form :action="route('members.update', $member)" method="PUT" :member="$member" submit-label="Save changes" />
    </x-card>
</x-app-layout>
