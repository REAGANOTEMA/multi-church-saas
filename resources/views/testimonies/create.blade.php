<x-app-layout :title="'Share a testimony'">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.24em] text-gold">Kingdom Connect</p>
            <h2 class="mt-2 font-display text-3xl text-navy">Tell what God has done.</h2>
            <p class="mt-3 max-w-2xl text-sm leading-7 text-ink/60">Your submission is reviewed before it is shown publicly.</p>
        </div>
        <x-button :href="route('testimonies.index')" variant="ghost">← Back to testimonies</x-button>
    </div>

    <div class="mt-8 max-w-3xl">
        <x-card title="Your testimony" eyebrow="New submission">
            <form method="POST" action="{{ route('testimonies.store') }}" class="space-y-5">
                @csrf
                <x-form-input name="title" label="Title" placeholder="Give your testimony a heading" :required="true" maxlength="191" />
                <x-form-input name="scripture_reference" label="Scripture" placeholder="e.g. 2 Corinthians 1:4" maxlength="255" />
                <x-form-input name="body" type="textarea" label="Your account" :rows="10" placeholder="Write your testimony here" :required="true" />
                <x-form-input name="is_public" type="checkbox" label="Share publicly after approval" help="If left unchecked, only you and church leadership will see it." />
                <div class="flex items-center justify-end gap-3 border-t border-navy/10 pt-5">
                    <x-button :href="route('testimonies.index')" variant="secondary">Cancel</x-button>
                    <x-button type="submit">Submit for review</x-button>
                </div>
            </form>
        </x-card>
    </div>
</x-app-layout>
