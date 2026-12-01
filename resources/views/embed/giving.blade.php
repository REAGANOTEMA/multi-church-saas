<x-layouts.embed :title="'Give'" :church="$church" :embedType="$embedType">
    <p class="text-sm leading-7 text-ink/70">Support {{ $church->name }} securely. Payments are processed through configured payment providers; no simulated production success.</p>
    <form method="POST" action="{{ route('embed.giving.store', $church) }}" class="mt-5 space-y-4">
        @csrf
        <input type="hidden" name="embed_token" value="{{ $embedToken }}">
        <div class="sr-only"><label>Leave empty<input name="website" type="text" tabindex="-1" autocomplete="off"></label></div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Name</label><input name="donor_name" required maxlength="191" value="{{ old('donor_name') }}" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Email</label><input name="donor_email" type="email" maxlength="191" value="{{ old('donor_email') }}" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm"></div>
        </div>
        <div class="grid gap-4 sm:grid-cols-3">
            <div><label class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Amount</label><input name="amount" type="number" min="1" step="0.01" required value="{{ old('amount') }}" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Currency</label><select name="currency" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm">@foreach(config('kingdom.currencies', ['UGX']) as $c)<option value="{{ $c }}" @selected(old('currency', $church->currency ?? 'UGX')===$c)>{{ $c }}</option>@endforeach</select></div>
            <div><label class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Category</label><select name="category" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm">@foreach(['tithe','offering','thanksgiving','project','mission','welfare','other'] as $cat)<option value="{{ $cat }}" @selected(old('category','offering')===$cat)>{{ ucfirst($cat) }}</option>@endforeach</select></div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Payment method</label><select name="payment_method" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm">@foreach(config('kingdom.payment_providers', []) as $key=>$label)<option value="{{ $key }}" @selected(old('payment_method')===$key)>{{ $label }}</option>@endforeach</select></div>
            <div><label class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Phone (optional)</label><input name="donor_phone" maxlength="50" value="{{ old('donor_phone') }}" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm"></div>
        </div>
        <label class="flex items-center gap-2 text-sm text-ink/75"><input type="checkbox" name="is_anonymous" value="1" @checked(old('is_anonymous'))> Give anonymously</label>
        <button type="submit" class="w-full rounded-[2px] bg-navy px-5 py-3 text-sm font-semibold text-ivory hover:bg-navy-soft">Give now</button>
    </form>
</x-layouts.embed>
