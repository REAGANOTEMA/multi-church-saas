@props([
    'action' => '#',
    'method' => 'POST',
    'member' => null,
    'submitLabel' => 'Save member',
])

@php
    $value = fn (string $field, $default = null) => old($field, $member?->{$field} ?? $default);
    $date = fn (string $field) => old($field, $member?->{$field}?->format('Y-m-d') ?? '');
    $statuses = ['active' => 'Active', 'inactive' => 'Inactive', 'visitor' => 'Visitor', 'transferred' => 'Transferred'];
@endphp

<form method="POST" action="{{ $action }}" class="space-y-8" enctype="multipart/form-data">
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif

    <section>
        <p class="mb-4 text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Identity</p>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <x-form-input name="first_name" label="First name" :value="$value('first_name')" required />
            <x-form-input name="last_name" label="Last name" :value="$value('last_name')" required />
            <x-form-input name="email" type="email" label="Email" :value="$value('email')" autocomplete="email" help="Leave blank to generate a local member address." />
            <x-form-input name="phone" label="Phone" :value="$value('phone')" />
            <x-form-select name="gender" label="Gender" :options="['female' => 'Female', 'male' => 'Male']" :value="$value('gender')" placeholder="Prefer not to say" />
            <x-form-input name="date_of_birth" type="date" label="Date of birth" :value="$date('date_of_birth')" />
        </div>
    </section>

    <section class="rule-gold pt-8">
        <p class="mb-4 text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Membership</p>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <x-form-input name="joined_at" type="date" label="Joined at" :value="$date('joined_at')" />
            <x-form-input name="baptism_date" type="date" label="Baptism date" :value="$date('baptism_date')" />
            <x-form-select name="membership_status" label="Membership status" :options="$statuses" :value="$value('membership_status', 'active')" placeholder="Select status" />
            <x-form-select name="marital_status" label="Marital status" :options="['single' => 'Single', 'married' => 'Married', 'widowed' => 'Widowed', 'divorced' => 'Divorced']" :value="$value('marital_status')" placeholder="Select status" />
        </div>
    </section>

    <section class="rule-gold pt-8">
        <p class="mb-4 text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Contact & occupation</p>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <div class="sm:col-span-2 lg:col-span-3">
                <x-form-input name="address" type="textarea" :rows="2" label="Address" :value="$value('address')" />
            </div>
            <x-form-input name="city" label="City" :value="$value('city')" />
            <x-form-input name="occupation" label="Occupation" :value="$value('occupation')" />
            <x-form-input name="employer" label="Employer" :value="$value('employer')" />
        </div>
    </section>

    <section class="rule-gold pt-8">
        <p class="mb-4 text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Care & consent</p>
        <div class="grid gap-4 sm:grid-cols-3">
            <x-form-input name="directory_visible" type="checkbox" label="Visible in church directory" :value="$value('directory_visible', true)" />
            <x-form-input name="is_minor" type="checkbox" label="This member is a minor" :value="$value('is_minor', false)" />
            <x-form-input name="consent_profile" type="checkbox" label="Consent to hold profile" :value="$value('consent_profile', true)" />
        </div>
        <p class="mt-4 text-xs leading-5 text-ink/55">
            Minor records require guardian consent before communication. Pastoral notes are never shown in the public directory.
        </p>
    </section>

    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-navy/10 pt-6">
        <x-button :href="route('members.index')" variant="secondary">Cancel</x-button>
        <x-button type="submit">{{ $submitLabel }}</x-button>
    </div>
</form>
