@props([
    'action' => '#',
    'method' => 'POST',
    'project' => null,
    'submitLabel' => 'Save project',
])

@php
    $value = fn (string $field, $default = null) => old($field, $project?->{$field} ?? $default);
    $date = fn (string $field) => old($field, $project?->{$field}?->format('Y-m-d') ?? '');
@endphp

<form method="POST" action="{{ $action }}" class="space-y-8">
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <x-form-input name="title" label="Project title" :value="$value('title')" required placeholder="e.g. Sanctuary renovation" />
        </div>
        <x-form-input name="slug" label="Slug" :value="$value('slug')" help="Leave blank to generate from the title." />
        <x-form-select name="category" label="Category" :options="['building' => 'Building', 'missions' => 'Missions', 'outreach' => 'Outreach', 'education' => 'Education', 'welfare' => 'Welfare']" :value="$value('category')" placeholder="Select category" />
        <x-form-select name="status" label="Status" :options="['active' => 'Active', 'planning' => 'Planning', 'completed' => 'Completed', 'paused' => 'Paused']" :value="$value('status', 'active')" placeholder="Select status" />
        <x-form-input name="target_amount" type="number" label="Target amount" :value="$value('target_amount')" min="0" step="0.01" />
        <x-form-input name="currency" label="Currency" :value="$value('currency', 'UGX')" />
        <x-form-input name="starts_at" type="date" label="Starts at" :value="$date('starts_at')" />
        <x-form-input name="ends_at" type="date" label="Ends at" :value="$date('ends_at')" />
        <x-form-input name="location" label="Location" :value="$value('location')" />
        <x-form-input name="video_url" label="Video URL" :value="$value('video_url')" placeholder="https://…" />
        <div class="sm:col-span-2">
            <x-form-input name="description" type="textarea" :rows="6" label="Description" :value="$value('description')" />
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-navy/10 pt-6">
        <x-button :href="route('projects.index')" variant="secondary">Cancel</x-button>
        <x-button type="submit">{{ $submitLabel }}</x-button>
    </div>
</form>
