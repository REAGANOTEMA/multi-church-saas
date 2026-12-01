<x-layouts.embed :title="'Prayer Request'" :church="$church" :embedType="$embedType">
    <p class="text-sm leading-7 text-ink/70">Requests are received privately by {{ $church->name }}.</p>
    <form method="POST" action="{{ route('embed.prayer.store', $church) }}" class="mt-5 space-y-4">
        @csrf
        <input type="hidden" name="embed_token" value="{{ $embedToken }}">
        <div class="sr-only"><label>Leave empty<input name="website" type="text" tabindex="-1" autocomplete="off"></label></div>
        <div><label class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Name</label><input name="name" required maxlength="120" value="{{ old('name') }}" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm"></div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Email</label><input name="email" type="email" required maxlength="191" value="{{ old('email') }}" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Phone</label><input name="phone" maxlength="50" value="{{ old('phone') }}" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm"></div>
        </div>
        <div><label class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Title</label><input name="title" required maxlength="191" value="{{ old('title') }}" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm"></div>
        <div><label class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Request</label><textarea name="body" rows="4" required maxlength="3000" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm">{{ old('body') }}</textarea></div>
        <button type="submit" class="w-full rounded-[2px] bg-navy px-5 py-3 text-sm font-semibold text-ivory hover:bg-navy-soft">Send prayer request</button>
    </form>
</x-layouts.embed>
