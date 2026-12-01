@php
    $registrations = $registrations ?? collect();
    $events = $events ?? collect();
    $members = $members ?? collect();
    $statuses = $statuses ?? [];
    $paymentStatuses = $paymentStatuses ?? [];
@endphp

<x-app-layout title="Event registrations">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Ministry operations</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Event registrations</h2>
            <p class="mt-2 text-sm text-ink/55">Track registrations, attendance readiness, and payment status for church events.</p>
        </div>
    </div>

    <div class="mt-7 grid gap-6 xl:grid-cols-[1.25fr_0.75fr] xl:items-start">
        <x-card title="Registrations" eyebrow="Recent entries" :padded="false">
            @if ($registrations->count())
                <x-table :columns="['Registrant', 'Event', 'Status', 'Payment', 'Update']" caption="Event registrations">
                    @foreach ($registrations as $registration)
                        <tr class="align-top hover:bg-parchment/30">
                            <td class="px-3 py-4">
                                <p class="font-medium text-navy">{{ $registration->name }}</p>
                                <p class="mt-0.5 text-xs text-ink/50">{{ $registration->email ?: $registration->phone ?: 'No contact' }}</p>
                            </td>
                            <td class="px-3 py-4 text-ink/65">
                                <span class="block">{{ $registration->event?->title ?? 'Event' }}</span>
                                <span class="mt-0.5 block text-xs text-ink/50">{{ $registration->event?->starts_at?->format('j M Y, H:i') ?? '-' }}</span>
                            </td>
                            <td class="px-3 py-4"><x-badge :tone="$registration->status === 'confirmed' ? 'emerald' : ($registration->status === 'cancelled' ? 'rose' : 'slate')">{{ ucfirst($registration->status) }}</x-badge></td>
                            <td class="px-3 py-4"><x-badge :tone="$registration->payment_status === 'paid' ? 'emerald' : ($registration->payment_status === 'pending' ? 'gold' : 'slate')">{{ str_replace('_', ' ', ucfirst($registration->payment_status)) }}</x-badge></td>
                            <td class="px-3 py-4">
                                <form method="POST" action="{{ route('ministry.registrations.update', $registration->id) }}" class="space-y-2">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" class="w-full rounded-[2px] border border-navy/15 bg-white px-2.5 py-2 text-xs focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15">
                                        @foreach ($statuses as $value => $label)
                                            <option value="{{ $value }}" @selected($registration->status === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <select name="payment_status" class="w-full rounded-[2px] border border-navy/15 bg-white px-2.5 py-2 text-xs focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15">
                                        @foreach ($paymentStatuses as $value => $label)
                                            <option value="{{ $value }}" @selected($registration->payment_status === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <textarea name="notes" rows="2" class="w-full rounded-[2px] border border-navy/15 bg-white px-2.5 py-2 text-xs focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15" placeholder="Notes">{{ old('notes', $registration->notes) }}</textarea>
                                    <x-button type="submit" size="sm" variant="secondary">Save</x-button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </x-table>
                <div class="border-t border-navy/10 px-5 py-4">{{ $registrations->links() }}</div>
            @else
                <div class="p-6"><x-empty-state title="No registrations" description="Record event registrations as people sign up." /></div>
            @endif
        </x-card>

        <x-card title="Add registration" eyebrow="New registration">
            <form method="POST" action="{{ route('ministry.registrations.store') }}" class="space-y-5">
                @csrf
                <x-form-select name="event_id" label="Event" :options="$events->mapWithKeys(fn ($e) => [$e->id => $e->title . ($e->starts_at ? ' - '.$e->starts_at->format('j M') : '')])->all()" :value="old('event_id')" required />
                <x-form-select name="member_id" label="Member (optional)" :options="$members->mapWithKeys(fn ($m) => [$m->id => $m->fullName() . ($m->member_no ? ' ('.$m->member_no.')' : '')])->all()" :value="old('member_id')" placeholder="Guest / not a member" />
                <x-form-input name="name" label="Registrant name" :value="old('name')" required />
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-form-input name="email" type="email" label="Email" :value="old('email')" />
                    <x-form-input name="phone" label="Phone" :value="old('phone')" />
                </div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-form-select name="status" label="Status" :options="$statuses" :value="old('status', 'registered')" required />
                    <x-form-select name="payment_status" label="Payment status" :options="$paymentStatuses" :value="old('payment_status', 'not_required')" required />
                </div>
                <x-form-input name="notes" type="textarea" :rows="3" label="Notes" :value="old('notes')" />
                <x-button type="submit">Save registration</x-button>
            </form>
        </x-card>
    </div>
</x-app-layout>
