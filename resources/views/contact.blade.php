<x-public-layout title="Contact">
    <section class="grid gap-14 lg:grid-cols-[0.85fr_1.15fr] lg:gap-20">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-gold">Contact</p>
            <h1 class="mt-5 font-display text-5xl leading-[1.06] tracking-tight text-navy sm:text-6xl">We'd love to hear from your church.</h1>
            <p class="mt-6 max-w-lg text-base leading-8 text-ink/70">
                Ask about setup, plans, migration or pastoral care workflows. A member of our team will respond personally.
            </p>

            <div class="rule-gold mt-10 space-y-6 pt-8">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-ink/50">Phone</p>
                    <a href="tel:{{ config('kingdom.developer_phone') }}" class="mt-1 block font-display text-2xl text-navy hover:text-gold">{{ config('kingdom.developer_phone') }}</a>
                </div>
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-ink/50">Website</p>
                    <a href="{{ config('kingdom.developer_url') }}" target="_blank" rel="noopener noreferrer" class="mt-1 block break-all font-display text-xl text-navy hover:text-gold">{{ config('kingdom.developer_url') }}</a>
                </div>
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-ink/50">Developer</p>
                    <p class="mt-1 text-sm text-ink/70">{{ config('kingdom.developer') }}</p>
                </div>
            </div>
        </div>

        <x-card title="Send an enquiry" eyebrow="Write to us" description="Fields marked with an asterisk are required.">
            <form method="POST" action="{{ route('contact.submit') }}" class="space-y-6">
                @csrf
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-form-input name="name" label="Your name" :value="old('name')" autocomplete="name" required placeholder="Full name" />
                    <x-form-input name="email" type="email" label="Email address" :value="old('email')" autocomplete="email" required placeholder="you@church.org" />
                    <x-form-input name="phone" label="Phone" :value="old('phone')" autocomplete="tel" />
                    <x-form-input name="subject" label="Subject" :value="old('subject')" required placeholder="How can we help?" />
                </div>
                <x-form-input name="message" type="textarea" :rows="7" label="Message" :value="old('message')" required placeholder="Tell us a little about your church and what you need…" />
                <div class="flex flex-wrap items-center justify-between gap-4 border-t border-navy/10 pt-6">
                    <p class="text-xs text-ink/50">We keep your details confidential.</p>
                    <x-button type="submit">Send message</x-button>
                </div>
            </form>
        </x-card>
    </section>
</x-public-layout>
