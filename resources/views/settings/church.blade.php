<x-app-layout title="Church profile">
    <form method="POST" action="{{ route('settings.church.update') }}" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        <section>
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">Identity</p>
                    <h2 class="mt-1 font-display text-2xl text-navy">How your church is known</h2>
                </div>
                @if ($church?->slug)
                    <p class="text-xs text-ink/50">Workspace slug: <span class="font-mono text-navy">{{ $church->slug }}</span></p>
                @endif
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <x-form-input name="name" label="Church name" :value="old('name', $church?->name)" required />
                <x-form-input name="tagline" label="Tagline" :value="old('tagline', $church?->tagline)" placeholder="A short line about your church" />
                <x-form-input name="email" type="email" label="Church email" :value="old('email', $church?->email)" required />
                <x-form-input name="phone" label="Church phone" :value="old('phone', $church?->phone)" />
                <div class="sm:col-span-2">
                    <x-form-input name="address" label="Address" :value="old('address', $church?->address)" />
                </div>
                <div class="sm:col-span-2">
                    <x-form-input name="service_times" label="Service times" :value="old('service_times', $church?->service_times)" placeholder="Sunday 9:00 AM · Wednesday 6:00 PM" />
                </div>
            </div>
        </section>

        <section class="rule-gold pt-8">
            <p class="mb-5 text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">Branding</p>
            <div class="grid gap-5 sm:grid-cols-2">
                <x-form-input name="primary_color" type="color" label="Primary colour" :value="old('primary_color', $church?->primary_color ?: '#0B1F3A')" />
                <x-form-input name="secondary_color" type="color" label="Secondary colour" :value="old('secondary_color', $church?->secondary_color ?: '#C9A227')" />
            </div>
            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                <x-form-input name="logo" type="file" label="Church logo" accept="image/jpeg,image/png,image/webp" help="JPG, PNG or WebP, up to 2 MB." />
                <x-form-input name="banner" type="file" label="Church banner" accept="image/jpeg,image/png,image/webp" help="JPG, PNG or WebP, up to 2 MB." />
            </div>
            @if ($church)
                <div class="mt-5 flex flex-wrap items-center gap-4 rounded-[2px] border border-navy/10 bg-parchment/40 p-4">
                    <span class="size-10 rounded-[2px] border border-white/40" style="background-color: {{ $church->primary_color ?: '#0B1F3A' }}"></span>
                    <span class="size-10 rounded-[2px] border border-white/40" style="background-color: {{ $church->secondary_color ?: '#C9A227' }}"></span>
                    @if ($logo = $church->logoUrl())
                        <img class="size-14 rounded-[2px] border border-navy/10 bg-white object-contain p-1" src="{{ $logo }}" alt="Current church logo">
                    @endif
                    @if ($banner = $church->bannerUrl())
                        <img class="h-14 w-28 rounded-[2px] border border-navy/10 object-cover" src="{{ $banner }}" alt="Current church banner">
                    @endif
                    <p class="text-xs text-ink/55">Preview of your church colours and images. Save to apply them across your workspace.</p>
                </div>
            @endif
        </section>

        <section class="rule-gold pt-8">
            <p class="mb-5 text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">Story</p>
            <div class="grid gap-5 lg:grid-cols-3">
                <x-form-input name="vision" type="textarea" :rows="5" label="Vision" :value="old('vision', $church?->vision)" />
                <x-form-input name="mission" type="textarea" :rows="5" label="Mission" :value="old('mission', $church?->mission)" />
                <x-form-input name="history" type="textarea" :rows="5" label="History" :value="old('history', $church?->history)" />
            </div>
        </section>

        <div class="flex flex-wrap items-center justify-end gap-3 border-t border-navy/10 pt-6">
            <x-button :href="route('dashboard')" variant="secondary">Cancel</x-button>
            <x-button type="submit">Save church profile</x-button>
        </div>
    </form>
</x-app-layout>
