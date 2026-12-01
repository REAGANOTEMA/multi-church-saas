<x-layouts.embed :title="'Contact'" :church="$church" :embedType="$embedType">
    <p class="text-sm leading-7 text-ink/70">Send a message to {{ $church->name }}.</p>
    <form method="POST" action="{{ route('embed.contact.store', $church) }}" class="mt-5 space-y-4">
        @csrf
        <input type="hidden" name="embed_token" value="{{ $embedToken }}">
        <div class="sr-only"><label>Leave empty<input name="website" type="text" tabindex="-1" autocomplete="off"></label></div>
        <div><label class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Name</label><input name="name" required maxlength="120" value="{{ old('name') }}" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm"></div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Email</label><input name="email" type="email" required maxlength="191" value="{{ old('email') }}" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Phone</label><input name="phone" maxlength="50" value="{{ old('phone') }}" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm"></div>
        </div>
        <div><label class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Subject</label><input name="subject" required maxlength="191" value="{{ old('subject') }}" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm"></div>
        <div><label class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Message</label><textarea name="message" rows="4" required maxlength="5000" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm">{{ old('message') }}</textarea></div>
        <button type="submit" class="w-full rounded-[2px] border border-navy px-5 py-3 text-sm font-semibold text-navy hover:bg-navy hover:text-ivory">Send message</button>
    </form>
</x-layouts.embed>
