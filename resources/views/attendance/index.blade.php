@php
    $records = $records ?? collect();
    $events = $events ?? collect();
    $visitors = $visitors ?? collect();
    $memberOptions = $memberOptions ?? collect();
    $eventOptions = $eventOptions ?? collect();
    $visitorOptions = $visitorOptions ?? collect();
    $methods = $methods ?? [];
@endphp

<x-app-layout title="Attendance">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Ministry operations</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Attendance</h2>
            <p class="mt-2 text-sm text-ink/55">Track service and event check-ins for members and visitors.</p>
        </div>
    </div>

    <div class="mt-7 grid gap-6 xl:grid-cols-[1.25fr_0.75fr] xl:items-start">
        <x-card title="Recent check-ins" eyebrow="Attendance records" :padded="false">
            @if ($records->count())
                <x-table :columns="['Person', 'Event / Service', 'Checked in', 'Method']" caption="Attendance records">
                    @foreach ($records as $record)
                        @php
                            $person = $record->member ? $record->member->fullName() : ($visitors[$record->visitor_id]->name ?? 'Unknown');
                            $eventTitle = $events[$record->event_id]->title ?? ($record->service_type ?: 'Service');
                        @endphp
                        <tr class="hover:bg-parchment/30">
                            <td class="px-3 py-4">
                                <p class="font-medium text-navy">{{ $person }}</p>
                                <p class="mt-0.5 text-xs text-ink/50">{{ $record->member?->member_no ?? ($record->visitor_id ? 'Visitor' : '-') }}</p>
                            </td>
                            <td class="px-3 py-4 text-ink/65">{{ $eventTitle }}</td>
                            <td class="px-3 py-4 text-ink/60">{{ $record->checked_in_at?->format('j M Y, H:i') ?? '-' }}</td>
                            <td class="px-3 py-4"><x-badge tone="slate">{{ strtoupper($record->method ?? 'manual') }}</x-badge></td>
                        </tr>
                    @endforeach
                </x-table>
                <div class="border-t border-navy/10 px-5 py-4">{{ $records->links() }}</div>
            @else
                <div class="p-6"><x-empty-state title="No attendance records" description="Record the first check-in to begin tracking participation." /></div>
            @endif
        </x-card>

        <x-card title="Record attendance" eyebrow="New check-in">
            <form method="POST" action="{{ route('attendance.store') }}" class="space-y-5">
                @csrf
                <x-form-select name="event_id" label="Event" :options="$eventOptions->mapWithKeys(fn ($e) => [$e->id => $e->title . ($e->starts_at ? ' - '.$e->starts_at->format('j M') : '')])->all()" :value="old('event_id')" placeholder="Optional" />
                <x-form-select name="member_id" label="Member" :options="$memberOptions->mapWithKeys(fn ($m) => [$m->id => $m->fullName() . ($m->member_no ? ' ('.$m->member_no.')' : '')])->all()" :value="old('member_id')" placeholder="Select member" />
                <x-form-select name="visitor_id" label="Visitor" :options="$visitorOptions->pluck('name','id')->all()" :value="old('visitor_id')" placeholder="Or select visitor" />
                <x-form-input name="service_type" label="Service type" :value="old('service_type')" placeholder="Sunday service, prayer meeting..." />
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-form-input name="checked_in_at" type="datetime-local" label="Checked in at" :value="old('checked_in_at', now()->format('Y-m-d\TH:i'))" required />
                    <x-form-select name="method" label="Method" :options="$methods" :value="old('method', 'manual')" required />
                </div>
                <p class="text-xs leading-5 text-ink/55">Select either a member or a visitor. Event is optional for general services.</p>
                <x-button type="submit">Save attendance</x-button>
            </form>
        </x-card>
    </div>
</x-app-layout>
