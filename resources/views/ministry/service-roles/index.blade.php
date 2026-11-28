@php
    $roles = $roles ?? collect();
    $ministries = $ministries ?? collect();
    $hasTable = $hasTable ?? false;
@endphp

<x-app-layout title="Service roles">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Ministry operations</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Service roles</h2>
            <p class="mt-2 text-sm text-ink/55">Define reusable roles for teams serving in worship, ushering, media, and care.</p>
        </div>
    </div>

    @unless($hasTable)
        <div class="mt-7"><x-alert type="warning" title="Service roles table unavailable" message="The service_roles table was not found. The page is running in read-safe mode." /></div>
    @endunless

    <div class="mt-7 grid gap-6 xl:grid-cols-[1.2fr_0.8fr] xl:items-start">
        <x-card title="Roles" eyebrow="Configured roles" :padded="false">
            @if ($hasTable && $roles->count())
                <x-table :columns="['Role', 'Ministry', 'Status', 'Update']" caption="Service roles">
                    @foreach ($roles as $role)
                        <tr class="align-top hover:bg-parchment/30">
                            <td class="px-3 py-4">
                                <p class="font-medium text-navy">{{ $role->name }}</p>
                                <p class="mt-1 text-xs leading-5 text-ink/55">{{ $role->description ?: 'No description' }}</p>
                            </td>
                            <td class="px-3 py-4 text-ink/65">{{ $role->ministry?->name ?? 'All ministries' }}</td>
                            <td class="px-3 py-4"><x-badge :tone="$role->is_active ? 'emerald' : 'slate'">{{ $role->is_active ? 'Active' : 'Inactive' }}</x-badge></td>
                            <td class="px-3 py-4">
                                <form method="POST" action="{{ route('ministry.service-roles.update', $role->id) }}" class="space-y-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="name" value="{{ old('name', $role->name) }}" class="w-full rounded-[2px] border border-navy/15 bg-white px-2.5 py-2 text-xs focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15" required>
                                    <textarea name="description" rows="2" class="w-full rounded-[2px] border border-navy/15 bg-white px-2.5 py-2 text-xs focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15">{{ old('description', $role->description) }}</textarea>
                                    <div class="grid grid-cols-2 gap-2">
                                        <select name="ministry_id" class="rounded-[2px] border border-navy/15 bg-white px-2.5 py-2 text-xs focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15">
                                            <option value="">All ministries</option>
                                            @foreach ($ministries as $ministry)
                                                <option value="{{ $ministry->id }}" @selected((int) $role->ministry_id === (int) $ministry->id)>{{ $ministry->name }}</option>
                                            @endforeach
                                        </select>
                                        <label class="flex items-center gap-2 text-xs text-ink/70"><input type="checkbox" name="is_active" value="1" @checked($role->is_active) class="size-4 rounded-[2px] border-navy/25 text-emerald focus:ring-emerald/30">Active</label>
                                    </div>
                                    <x-button type="submit" size="sm" variant="secondary">Save</x-button>
                                </form>
                                <form method="POST" action="{{ route('ministry.service-roles.destroy', $role->id) }}" class="mt-2">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-700 hover:text-red-800">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </x-table>
                <div class="border-t border-navy/10 px-5 py-4">{{ $roles->links() }}</div>
            @else
                <div class="p-6"><x-empty-state title="No service roles" description="{{ $hasTable ? 'Create roles to standardize volunteer assignments.' : 'Create the service_roles table to enable this module.' }}" /></div>
            @endif
        </x-card>

        <x-card title="Add role" eyebrow="New service role">
            <form method="POST" action="{{ route('ministry.service-roles.store') }}" class="space-y-5">
                @csrf
                <x-form-input name="name" label="Role name" :value="old('name')" required />
                <x-form-input name="description" type="textarea" :rows="4" label="Description" :value="old('description')" />
                <x-form-select name="ministry_id" label="Ministry" :options="$ministries->pluck('name','id')->all()" :value="old('ministry_id')" placeholder="All ministries" />
                <x-form-input name="is_active" type="checkbox" label="Active role" :value="old('is_active', true)" />
                <x-button type="submit" :disabled="!$hasTable">Create role</x-button>
            </form>
        </x-card>
    </div>
</x-app-layout>
