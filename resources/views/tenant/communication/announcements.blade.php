@php
    $announcements = $announcements ?? collect();
@endphp

<x-app-layout title="Announcements">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Communication</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Announcements</h2>
        </div>
    </div>

    <div class="mt-7 grid gap-6 lg:grid-cols-[1.1fr_0.9fr] lg:items-start">
        <x-card title="Published notices" eyebrow="Church feed" :padded="false">
            @if ($announcements->count())
                <div class="divide-y divide-navy/10">
                    @foreach ($announcements as $announcement)
                        <article class="p-5">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h3 class="font-display text-lg text-navy">{{ $announcement->title }}</h3>
                                    <p class="mt-1 text-xs text-ink/50">{{ $announcement->published_at?->format('j M Y, H:i') ?? 'Draft' }}@if ($announcement->expires_at) · until {{ $announcement->expires_at->format('j M Y') }}@endif</p>
                                </div>
                                @if ($announcement->is_emergency)
                                    <x-badge tone="rose">Emergency</x-badge>
                                @endif
                            </div>
                            <p class="mt-3 whitespace-pre-line text-sm leading-7 text-ink/70">{{ $announcement->body }}</p>
                            <p class="mt-3 text-xs text-ink/50">{{ $announcement->audience ? 'Audience: '.ucfirst($announcement->audience) : 'All members' }}{{ $announcement->department ? ' · '.ucfirst($announcement->department) : '' }}</p>
                        </article>
                    @endforeach
                </div>
                <div class="border-t border-navy/10 px-5 py-4">{{ $announcements->links() }}</div>
            @else
                <div class="p-6"><x-empty-state compact title="No announcements yet" description="Publish your first notice from the form." /></div>
            @endif
        </x-card>

        <x-card title="Publish an announcement" eyebrow="New notice">
            <form method="POST" action="{{ route('announcements.store') }}" class="space-y-5">
                @csrf
                <x-form-input name="title" label="Title" :value="old('title')" required />
                <x-form-input name="body" type="textarea" :rows="5" label="Message" :value="old('body')" required />
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-form-input name="audience" label="Audience" :value="old('audience', 'all')" help="e.g. all, members, youth" />
                    <x-form-input name="department" label="Department" :value="old('department')" />
                    <x-form-input name="published_at" type="datetime-local" label="Publish at" :value="old('published_at', now()->format('Y-m-d\TH:i'))" />
                    <x-form-input name="expires_at" type="datetime-local" label="Expires at" :value="old('expires_at')" />
                </div>
                <x-form-input name="is_emergency" type="checkbox" label="Mark as emergency" :value="old('is_emergency', false)" />
                <x-button type="submit">Publish</x-button>
            </form>
        </x-card>
    </div>
</x-app-layout>
