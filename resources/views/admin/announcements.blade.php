<x-app-layout title="Platform announcements">
    <x-ui.page-hero eyebrow="System" title="Platform announcements" subtitle="Broadcast platform-wide updates to churches and admins. System-scope communication only.">
        <div class="mt-5"><x-badge tone="navy">System scope</x-badge></div>
    </x-ui.page-hero>

    <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_1fr] lg:items-start">
        <x-card title="Published announcements" eyebrow="History" :padded="false">
            @if($announcements->count())
                <div class="divide-y divide-navy/10">
                    @foreach($announcements as $a)
                        <article class="p-5">
                            <div class="flex items-start justify-between gap-3">
                                <h3 class="font-display text-xl text-navy">{{ $a->title }}</h3>
                                <x-badge tone="slate">{{ $a->audience ?? 'all' }}</x-badge>
                            </div>
                            <p class="mt-2 text-sm leading-7 text-ink/70 whitespace-pre-line">{{ $a->body }}</p>
                            <p class="mt-2 text-xs text-ink/50">{{ $a->published_at?->format('j M Y, H:i') }}</p>
                        </article>
                    @endforeach
                </div>
                <div class="border-t border-navy/10 px-5 py-4">{{ $announcements->links() }}</div>
            @else
                <div class="p-6"><x-ui.empty-state compact title="No platform announcements" message="Create one to inform churches about updates or maintenance." /></div>
            @endif
        </x-card>

        <x-card title="Create announcement" eyebrow="New">
            <form method="POST" action="{{ route('admin.announcements.store') }}" class="space-y-5">
                @csrf
                <x-form-input name="title" label="Title" :value="old('title')" required />
                <x-form-input name="body" type="textarea" :rows="5" label="Message" :value="old('body')" required />
                <x-form-input name="audience" label="Audience" :value="old('audience','all')" help="all, church_admins, super_admins" />
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-form-input name="published_at" type="datetime-local" label="Publish at" :value="old('published_at', now()->format('Y-m-d\TH:i'))" />
                    <x-form-input name="expires_at" type="datetime-local" label="Expires at" :value="old('expires_at')" />
                </div>
                <x-button type="submit">Publish announcement</x-button>
            </form>
        </x-card>
    </div>
</x-app-layout>
