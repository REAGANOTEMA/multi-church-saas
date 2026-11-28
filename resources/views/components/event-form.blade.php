@props([
    'action' => '#',
    'method' => 'POST',
    'event' => null,
    'submitLabel' => 'Save event',
])

@php
    $value = fn (string $field, $default = null) => old($field, $event?->{$field} ?? $default);
    $datetime = fn (string $field) => old($field, $event?->{$field}?->format('Y-m-d\TH:i') ?? '');
@endphp

<form method="POST" action="{{ $action }}" class="space-y-8">
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <x-form-input name="title" label="Event title" :value="$value('title')" required placeholder="e.g. Sunday Family Service" />
        </div>
        <x-form-input name="slug" label="Slug" :value="$value('slug')" help="Leave blank to generate from the title." />
        <x-form-select name="category" label="Category" :options="['service' => 'Service', 'conference' => 'Conference', 'outreach' => 'Outreach', 'meeting' => 'Meeting', 'social' => 'Social']" :value="$value('category')" placeholder="Select category" />
        <x-form-input name="starts_at" type="datetime-local" label="Starts at" :value="$datetime('starts_at')" required />
        <x-form-input name="ends_at" type="datetime-local" label="Ends at" :value="$datetime('ends_at')" />
        <x-form-input name="location" label="Location" :value="$value('location')" placeholder="Main sanctuary" />
        <x-form-input name="meeting_url" label="Meeting URL" :value="$value('meeting_url')" placeholder="https://…" />
        <x-form-select name="status" label="Status" :options="['scheduled' => 'Scheduled', 'cancelled' => 'Cancelled', 'completed' => 'Completed']" :value="$value('status', 'scheduled')" placeholder="Select status" />
        <div class="sm:col-span-2">
            <x-form-input name="description" type="textarea" :rows="5" label="Description" :value="$value('description')" />
        </div>
    </div>

    <section class="rule-gold pt-8">
        <p class="mb-4 text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Attendance & access</p>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <x-form-input name="capacity" type="number" label="Capacity" :value="$value('capacity')" min="1" />
            <x-form-input name="price" type="number" label="Ticket price" :value="$value('price', 0)" min="0" step="0.01" />
            <x-form-input name="currency" label="Currency" :value="$value('currency', 'UGX')" />
            <x-form-input name="latitude" type="number" label="Latitude" :value="$value('latitude')" min="-90" max="90" step="any" />
            <x-form-input name="longitude" type="number" label="Longitude" :value="$value('longitude')" min="-180" max="180" step="any" />
        </div>
        <div class="mt-5 grid gap-4 sm:grid-cols-2">
            <x-form-input name="is_online" type="checkbox" label="This is an online event" :value="$value('is_online', false)" />
            <x-form-input name="is_paid" type="checkbox" label="This is a paid event" :value="$value('is_paid', false)" />
        </div>
    </section>

    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-navy/10 pt-6">
        <x-button :href="route('events.index')" variant="secondary">Cancel</x-button>
        <x-button type="submit">{{ $submitLabel }}</x-button>
    </div>
</form>
