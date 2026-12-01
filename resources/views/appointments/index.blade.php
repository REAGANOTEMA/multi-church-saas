@php
    $appointments = $appointments ?? collect();
    $members = $members ?? collect();
@endphp

<x-app-layout title="Pastoral appointments">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Pastoral care</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Appointments</h2>
            <p class="mt-2 text-sm text-ink/55">Manage pastoral meetings, counselling sessions, and follow-up appointments.</p>
        </div>
        <x-button :href="route('appointments.create')">Schedule appointment</x-button>
    </div>

    <x-card class="mt-7" title="Scheduled appointments" eyebrow="Calendar" :padded="false">
        @if ($appointments->count())
            <x-table :columns="['Member', 'Pastor', 'Type', 'Scheduled', 'Status', 'Update']" caption="Appointments">
                @foreach ($appointments as $appointment)
                    @php $member = $members[$appointment->member_id] ?? null; @endphp
                    <tr class="align-top hover:bg-parchment/30">
                        <td class="px-3 py-4">
                            <p class="font-medium text-navy">{{ $member ? $member->fullName() : 'Member #'.$appointment->member_id }}</p>
                            <p class="mt-0.5 text-xs text-ink/50">{{ $appointment->title ?: 'No title' }}</p>
                        </td>
                        <td class="px-3 py-4 text-ink/65">{{ $appointment->pastor?->user?->name ?? 'Pastor' }}</td>
                        <td class="px-3 py-4 text-ink/65">{{ ucfirst(str_replace('_', ' ', $appointment->type)) }}</td>
                        <td class="px-3 py-4 text-ink/60">
                            <span class="block">{{ $appointment->scheduled_at?->format('j M Y, H:i') ?? '-' }}</span>
                            <span class="mt-0.5 block text-xs text-ink/50">{{ $appointment->duration_minutes }} min</span>
                        </td>
                        <td class="px-3 py-4"><x-badge :tone="$appointment->status === 'completed' || $appointment->status === 'confirmed' ? 'emerald' : ($appointment->status === 'cancelled' ? 'rose' : 'gold')">{{ ucfirst($appointment->status) }}</x-badge></td>
                        <td class="px-3 py-4">
                            <form method="POST" action="{{ route('appointments.update', $appointment->id) }}" class="space-y-2">
                                @csrf
                                @method('PUT')
                                <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at', optional($appointment->scheduled_at)->format('Y-m-d\TH:i')) }}" class="w-full rounded-[2px] border border-navy/15 bg-white px-2.5 py-2 text-xs focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15" required>
                                <select name="status" class="w-full rounded-[2px] border border-navy/15 bg-white px-2.5 py-2 text-xs focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15">
                                    @foreach (['pending' => 'Pending', 'confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $value => $label)
                                        <option value="{{ $value }}" @selected($appointment->status === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <textarea name="notes" rows="2" class="w-full rounded-[2px] border border-navy/15 bg-white px-2.5 py-2 text-xs focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15" placeholder="Notes">{{ old('notes', $appointment->notes) }}</textarea>
                                <x-button type="submit" size="sm" variant="secondary">Update</x-button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </x-table>
            <div class="border-t border-navy/10 px-5 py-4">{{ $appointments->links() }}</div>
        @else
            <div class="p-6"><x-empty-state title="No appointments scheduled" description="Schedule a pastoral appointment to get started."><x-slot:action><x-button :href="route('appointments.create')" size="sm">Schedule appointment</x-button></x-slot:action></x-empty-state></div>
        @endif
    </x-card>
</x-app-layout>
