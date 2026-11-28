@props([
    'action' => '#',
    'method' => 'POST',
    'plan' => null,
    'submitLabel' => 'Save plan',
])

@php
    $value = fn (string $field, $default = null) => old($field, $plan?->{$field} ?? $default);
    $featuresValue = old('features', $plan ? implode(', ', $plan->features ?? []) : '');
@endphp

<form method="POST" action="{{ $action }}" class="space-y-6">
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <x-form-input name="name" label="Plan name" :value="$value('name')" required placeholder="e.g. Shepherd" />
        <x-form-input name="slug" label="Slug" :value="$value('slug')" required placeholder="shepherd" help="Lowercase letters, numbers and hyphens." />
        <div class="sm:col-span-2">
            <x-form-input name="description" type="textarea" label="Description" :value="$value('description')" :rows="2" />
        </div>
        <x-form-input name="currency" label="Currency" :value="$value('currency', 'UGX')" required />
        <x-form-input name="sort_order" type="number" label="Sort order" :value="$value('sort_order', 0)" min="0" />
        <x-form-input name="monthly_price" type="number" label="Monthly price" :value="$value('monthly_price', 0)" min="0" step="0.01" required />
        <x-form-input name="quarterly_price" type="number" label="Quarterly price" :value="$value('quarterly_price', 0)" min="0" step="0.01" required />
        <x-form-input name="annual_price" type="number" label="Annual price" :value="$value('annual_price', 0)" min="0" step="0.01" required />
        <x-form-input name="max_members" type="number" label="Maximum members" :value="$value('max_members')" min="1" help="Leave blank for unlimited." />
        <x-form-input name="max_branches" type="number" label="Maximum branches" :value="$value('max_branches', 1)" min="1" required />
        <x-form-input name="max_ministries" type="number" label="Maximum ministries" :value="$value('max_ministries')" min="1" help="Leave blank for unlimited." />
        <x-form-input name="max_storage_mb" type="number" label="Storage (MB)" :value="$value('max_storage_mb', 1024)" min="1" required />
    </div>

    <x-form-input name="features" type="textarea" label="Features" :value="$featuresValue" :rows="3" help="Comma-separated, for example: Members, Giving, Sermons, Events." />

    <x-form-input name="is_active" type="checkbox" label="Active and visible to churches" :value="$value('is_active', true)" />

    <div class="flex justify-end border-t border-navy/10 pt-5">
        <x-button type="submit">{{ $submitLabel }}</x-button>
    </div>
</form>
