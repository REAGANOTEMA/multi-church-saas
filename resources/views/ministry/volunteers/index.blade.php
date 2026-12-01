@php
    $assignments = $assignments ?? collect();
    $members = $members ?? collect();
    $ministries = $ministries ?? collect();
    $events = $events ?? collect();
    $statuses = $statuses ?? [];
@endphp

<x-app-layout title="Volunteer scheduling">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Ministry operations</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Volunteer scheduling</h2>
            <p class="mt-2 text-sm text-ink/55">Assign volunteers to ministries and events with clear service roles.</p>
        </div>
    </div>

    <div class="mt-7 grid gap-6 xl:grid-cols-[1.2fr_0.8fr] xl:items-start">
        <x-card title="Assignments" eyebrow="Current schedule" :padded="false">
            @if ($assignments->count())
                <x-table :columns="['Volunteer', 'Role', 'Ministry / Event', 'Assigned', 'Status', 'Update']" caption="Volunteer assignments">
                    @foreach ($assignments as $assignment)
                        @php
                            $volunteer = $volunteers[$assignment->volunteer_id] ?? null;
                            $member = $volunteer?->member;
                        @endphp
                        <tr class="align-top hover:bg-parchment/30">
                            <td class="px-3 py-4">
                                <p class="font-medium text-navy">{{ $member ? $member->fullName() : 'Unknown volunteer' }}</p>
                                <p class="mt-0.5 text-xs text-ink/50">{{ $member?->member_no ?? 'No member number' }}</p>
                            </td>
                            <td class="px-3 py-4 text-ink/70">{{ $assignment->role }}</td>
                            <td class="px-3 py-4 text-ink/65">
                                <span class="block">{{ $assignment->ministry?->name ?? 'No ministry' }}</span>
                                <span class="mt-0.5 block text-xs text-ink/50">{{ $assignment->event?->title ?? 'No event' }}</span>
                            </td>
                            <td class="px-3 py-4 text-ink/60">
                                <span class="block">{{ $assignment->assigned_at?->format('j M Y, H:i') ?? '-' }}</span>
                                <span class="mt-0.5 block text-xs text-ink/50">{{ number_format((float) $assignment->hours, 2) }} hrs</span>
                            </td>
                            <td class="px-3 py-4"><x-badge :tone="$assignment->status === 'confirmed' || $assignment->status === 'completed' ? 'emerald' : ($assignment->status === 'cancelled' ? 'rose' : 'slate')">{{ ucfirst($assignment->status) }}</x-badge></td>
                            <td class="px-3 py-4">
                                <form method="POST" action="{{ route('ministry.volunteers.update', $assignment->id) }}" class="space-y-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="role" value="{{ old('role', $assignment->role) }}" class="w-full rounded-[2px] border border-navy/15 bg-white px-2.5 py-2 text-xs focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15" required>
                                    <div class="grid grid-cols-2 gap-2">
                                        <input type="number" step="0.25" min="0" name="hours" value="{{ old('hours', $assignment->hours) }}" class="rounded-[2px] border border-navy/15 bg-white px-2.5 py-2 text-xs focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15">
                                        <select name="status" class="rounded-[2px] border border-navy/15 bg-white px-2.5 py-2 text-xs focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15">
                                            @foreach ($statuses as $value => $label)
                                                <option value="{{ $value }}" @selected($assignment->status === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <input type="datetime-local" name="assigned_at" value="{{ old('assigned_at', optional($assignment->assigned_at)->format('Y-m-d\TH:i')) }}" class="w-full rounded-[2px] border border-navy/15 bg-white px-2.5 py-2 text-xs focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15">
                                    <div class="grid grid-cols-2 gap-2">
                                        <select name="ministry_id" class="rounded-[2px] border border-navy/15 bg-white px-2.5 py-2 text-xs focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15">
                                            <option value="">No ministry</option>
                                            @foreach ($ministries as $ministry)
                                                <option value="{{ $ministry->id }}" @selected((int) $assignment->ministry_id === (int) $ministry->id)>{{ $ministry->name }}</option>
                                            @endforeach
                                        </select>
                                        <select name="event_id" class="rounded-[2px] border border-navy/15 bg-white px-2.5 py-2 text-xs focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15">
                                            <option value="">No event</option>
                                            @foreach ($events as $event)
                                                <option value="{{ $event->id }}" @selected((int) $assignment->event_id === (int) $event->id)>{{ $event->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="flex gap-3">
                                        <x-button type="submit" size="sm" variant="secondary">Save</x-button>
                                    </div>
                                </form>
                                <form method="POST" action="{{ route('ministry.volunteers.destroy', $assignment->id) }}" class="mt-2">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-700 hover:text-red-800">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </x-table>
                <div class="border-t border-navy/10 px-5 py-4">{{ $assignments->links() }}</div>
            @else
                <div class="p-6"><x-empty-state title="No volunteer assignments" description="Create the first assignment to start scheduling service teams." /></div>
            @endif
        </x-card>

        <x-card title="New assignment" eyebrow="Schedule volunteer">
            <form method="POST" action="{{ route('ministry.volunteers.store') }}" class="space-y-5">
                @csrf
                <x-form-select name="member_id" label="Member" :options="$members->mapWithKeys(fn ($m) => [$m->id => $m->fullName() . ($m->member_no ? ' ('.$m->member_no.')' : '')])->all()" :value="old('member_id')" required />
                <x-form-input name="role" label="Service role" :value="old('role')" required />
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-form-select name="ministry_id" label="Ministry" :options="$ministries->pluck('name', 'id')->all()" :value="old('ministry_id')" placeholder="Optional" />
                    <x-form-select name="event_id" label="Event" :options="$events->mapWithKeys(fn ($e) => [$e->id => $e->title . ($e->starts_at ? ' - '.$e->starts_at->format('j M') : '')])->all()" :value="old('event_id')" placeholder="Optional" />
                </div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-form-input name="assigned_at" type="datetime-local" label="Assigned at" :value="old('assigned_at', now()->format('Y-m-d\TH:i'))" />
                    <x-form-input name="hours" type="number" step="0.25" min="0" label="Hours" :value="old('hours', '0')" />
                </div>
                <x-form-select name="status" label="Status" :options="$statuses" :value="old('status', 'assigned')" required />
                <x-button type="submit">Create assignment</x-button>
            </form>
        </x-card>
    </div>
</x-app-layout>
