@php
    $canViewSensitive = $canViewSensitive ?? false;
    $hasCases = $hasCases ?? false;
    $hasProfiles = $hasProfiles ?? false;
    $hasFollowUps = $hasFollowUps ?? false;
    $cases = $cases ?? collect();
    $profiles = $profiles ?? collect();
    $followUps = $followUps ?? collect();
    $members = $members ?? collect();
    $visitors = $visitors ?? collect();
    $users = $users ?? collect();
@endphp

<x-app-layout title="Pastoral care">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Pastoral care</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Pastoral overview</h2>
            <p class="mt-2 text-sm text-ink/55">Follow-ups are visible to authorized pastoral staff. Sensitive case and spiritual profile notes are restricted.</p>
        </div>
    </div>

    @if (!$canViewSensitive)
        <div class="mt-7"><x-alert type="warning" title="Restricted information hidden" message="Pastoral cases and spiritual profiles are available to pastors, senior pastors, and church administrators only." /></div>
    @endif

    <div class="mt-7 grid gap-6 xl:grid-cols-[1.25fr_0.75fr] xl:items-start">
        <div class="space-y-6">
            @if($canViewSensitive)
                <x-card title="Pastoral cases" eyebrow="Restricted" :padded="false">
                    @if ($hasCases && $cases->count())
                        <x-table :columns="['Member', 'Title', 'Type', 'Status', 'Private notes']" caption="Pastoral cases">
                            @foreach ($cases as $case)
                                <tr class="hover:bg-parchment/30">
                                    <td class="px-3 py-4 text-navy">{{ $case->member?->fullName() ?? 'Member #'.$case->member_id }}</td>
                                    <td class="px-3 py-4 text-ink/70">{{ $case->title }}</td>
                                    <td class="px-3 py-4 text-ink/60">{{ ucfirst(str_replace('_', ' ', $case->case_type ?: 'care')) }}</td>
                                    <td class="px-3 py-4"><x-badge :tone="$case->status === 'closed' ? 'slate' : 'gold'">{{ ucfirst(str_replace('_', ' ', $case->status)) }}</x-badge></td>
                                    <td class="px-3 py-4 text-xs leading-5 text-ink/60">{{ \Illuminate\Support\Str::limit($case->private_notes ?? 'No notes', 120) }}</td>
                                </tr>
                            @endforeach
                        </x-table>
                    @else
                        <div class="p-6"><x-empty-state compact title="No pastoral cases" description="{{ $hasCases ? 'No restricted cases are currently recorded.' : 'Create the pastoral_cases table to enable this view.' }}" /></div>
                    @endif
                </x-card>

                <x-card title="Spiritual profiles" eyebrow="Restricted" :padded="false">
                    @if ($hasProfiles && $profiles->count())
                        <x-table :columns="['Member', 'Stage', 'Gifts', 'Last reviewed', 'Care notes']" caption="Spiritual profiles">
                            @foreach ($profiles as $profile)
                                <tr class="hover:bg-parchment/30">
                                    <td class="px-3 py-4 text-navy">{{ $profile->member?->fullName() ?? 'Member #'.$profile->member_id }}</td>
                                    <td class="px-3 py-4 text-ink/65">{{ ucfirst(str_replace('_', ' ', $profile->discipleship_stage ?: 'not set')) }}</td>
                                    <td class="px-3 py-4 text-ink/60">{{ is_array($profile->spiritual_gifts) ? implode(', ', $profile->spiritual_gifts) : ($profile->spiritual_gifts ?: '—') }}</td>
                                    <td class="px-3 py-4 text-ink/60">{{ $profile->last_reviewed_at?->format('j M Y') ?? '—' }}</td>
                                    <td class="px-3 py-4 text-xs leading-5 text-ink/60">{{ \Illuminate\Support\Str::limit($profile->care_notes ?? 'No notes', 120) }}</td>
                                </tr>
                            @endforeach
                        </x-table>
                    @else
                        <div class="p-6"><x-empty-state compact title="No spiritual profiles" description="{{ $hasProfiles ? 'No restricted profiles are currently recorded.' : 'Create the spiritual_profiles table to enable this view.' }}" /></div>
                    @endif
                </x-card>
            @endif

            <x-card title="Follow-ups" eyebrow="Pastoral follow-up" :padded="false">
                @if ($hasFollowUps && $followUps->count())
                    <x-table :columns="['Subject', 'Type', 'Assigned', 'Due', 'Status', 'Update']" caption="Pastoral follow-ups">
                        @foreach ($followUps as $followUp)
                            <tr class="align-top hover:bg-parchment/30">
                                <td class="px-3 py-4 text-navy">{{ $followUp->member?->fullName() ?? ($followUp->visitor?->name ?? 'Follow up #'.$followUp->id) }}</td>
                                <td class="px-3 py-4 text-ink/65">{{ ucfirst(str_replace('_', ' ', $followUp->type)) }}</td>
                                <td class="px-3 py-4 text-ink/65">{{ $followUp->assignee?->name ?? 'Unassigned' }}</td>
                                <td class="px-3 py-4 text-ink/60">{{ $followUp->due_at?->format('j M Y') ?? '—' }}</td>
                                <td class="px-3 py-4"><x-badge :tone="$followUp->status === 'completed' ? 'emerald' : ($followUp->status === 'cancelled' ? 'rose' : 'gold')">{{ ucfirst(str_replace('_', ' ', $followUp->status)) }}</x-badge></td>
                                <td class="px-3 py-4">
                                    <form method="POST" action="{{ route('pastoral.follow-ups.update', $followUp->id) }}" class="space-y-2">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" class="w-full rounded-[2px] border border-navy/15 bg-white px-2.5 py-2 text-xs focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15">
                                            @foreach (['open' => 'Open', 'in_progress' => 'In progress', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $value => $label)
                                                <option value="{{ $value }}" @selected($followUp->status === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <input type="date" name="due_at" value="{{ optional($followUp->due_at)->format('Y-m-d') }}" class="w-full rounded-[2px] border border-navy/15 bg-white px-2.5 py-2 text-xs focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15">
                                        <x-button type="submit" size="sm" variant="secondary">Save</x-button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </x-table>
                @else
                    <div class="p-6"><x-empty-state compact title="No follow-ups" description="{{ $hasFollowUps ? 'Create a pastoral follow-up from the form.' : 'Create the follow_ups table to enable this view.' }}" /></div>
                @endif
            </x-card>
        </div>

        <x-card title="New follow-up" eyebrow="Pastoral care">
            <form method="POST" action="{{ route('pastoral.follow-ups.store') }}" class="space-y-5">
                @csrf
                <x-form-select name="member_id" label="Member" :options="$members->mapWithKeys(fn ($m) => [$m->id => $m->fullName() . ($m->member_no ? ' ('.$m->member_no.')' : '')])->all()" :value="old('member_id')" placeholder="Optional" />
                <x-form-select name="visitor_id" label="Visitor" :options="$visitors->pluck('name','id')->all()" :value="old('visitor_id')" placeholder="Optional" />
                <x-form-select name="assigned_to" label="Assigned to" :options="$users->pluck('name','id')->all()" :value="old('assigned_to')" placeholder="Unassigned" />
                <x-form-input name="type" label="Type" :value="old('type', 'pastoral_visit')" required />
                <x-form-select name="status" label="Status" :options="['open' => 'Open', 'in_progress' => 'In progress', 'completed' => 'Completed', 'cancelled' => 'Cancelled']" :value="old('status', 'open')" required />
                <x-form-input name="due_at" type="date" label="Due date" :value="old('due_at')" />
                <x-form-input name="notes" type="textarea" :rows="4" label="Notes" :value="old('notes')" />
                <x-button type="submit" :disabled="!$hasFollowUps">Save follow-up</x-button>
            </form>
        </x-card>
    </div>
</x-app-layout>
