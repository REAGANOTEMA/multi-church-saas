<x-app-layout title="Add member">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Church directory</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Add a member</h2>
        </div>
        <x-button :href="route('members.index')" variant="secondary" size="sm">Back to members</x-button>
    </div>

    <x-card class="mt-7" description="Record the details your team needs for pastoral care and contact.">
        <x-member-form :action="route('members.store')" submit-label="Add member" />
    </x-card>
</x-app-layout>
