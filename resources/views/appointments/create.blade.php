@php
    $members = $members ?? collect();
    $pastors = $pastors ?? collect();
    $statuses = $statuses ?? [];
@endphp

<x-app-layout title="Schedule appointment">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Pastoral care</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Schedule appointment</h2>
        </div>
        <x-button :href="route('appointments.index')" variant="secondary">Back to appointments</x-button>
    </div>

    <x-card class="mt-7 max-w-4xl" title="Appointment details" eyebrow="New appointment">
        <form method="POST" action="{{ route('appointments.store') }}" class="grid gap-5 md:grid-cols-2">
            @csrf
            <x-form-select name="member_id" label="Member" :options="$members->mapWithKeys(fn ($m) => [$m->id => $m->fullName() . ($m->member_no ? ' ('.$m->member_no.')' : '')])->all()" :value="old('member_id')" required />
            <x-form-select name="pastor_id" label="Pastor" :options="$pastors->mapWithKeys(fn ($p) => [$p->id => ($p->user?->name ?? 'Pastor') . ($p->title ? ' — '.$p->title : '')])->all()" :value="old('pastor_id')" required />
            <x-form-input name="type" label="Type" :value="old('type', 'counselling')" required />
            <x-form-input name="title" label="Title" :value="old('title')" />
            <x-form-input name="requested_at" type="datetime-local" label="Requested at" :value="old('requested_at')" />
            <x-form-input name="scheduled_at" type="datetime-local" label="Scheduled at" :value="old('scheduled_at')" required />
            <x-form-input name="duration_minutes" type="number" min="15" max="480" label="Duration (minutes)" :value="old('duration_minutes', 30)" required />
            <x-form-select name="status" label="Status" :options="$statuses" :value="old('status', 'pending')" required />
            <x-form-input name="meeting_url" type="url" label="Meeting URL" :value="old('meeting_url')" />
            <x-form-input name="phone" label="Phone" :value="old('phone')" />
            <div class="md:col-span-2">
                <x-form-input name="description" type="textarea" :rows="4" label="Description" :value="old('description')" />
            </div>
            <div class="md:col-span-2">
                <x-form-input name="notes" type="textarea" :rows="3" label="Private notes" :value="old('notes')" />
            </div>
            <div class="md:col-span-2 flex gap-3">
                <x-button type="submit">Save appointment</x-button>
                <x-button :href="route('appointments.index')" variant="secondary">Cancel</x-button>
            </div>
        </form>
    </x-card>
</x-app-layout>
