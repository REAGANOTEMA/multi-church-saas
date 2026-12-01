<x-app-layout title="Import members">
    <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_20rem] lg:items-start">
        <x-card title="Upload a CSV file" eyebrow="Bulk import" description="Import up to 2 MB of member records. Use a dry run first to check for errors.">
            <form method="POST" action="{{ route('members.import') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <x-form-input name="file" type="file" label="CSV file" :value="null" accept=".csv,.txt,text/csv,text/plain" required help="CSV or TXT, maximum 2 MB. The first row should contain column headings." />
                <x-form-input name="dry_run" type="checkbox" label="Dry run - validate without importing" :value="old('dry_run', true)" />
                <div class="flex flex-wrap items-center justify-end gap-3 border-t border-navy/10 pt-6">
                    <x-button :href="route('members.index')" variant="secondary">Cancel</x-button>
                    <x-button type="submit">Run import</x-button>
                </div>
            </form>
        </x-card>

        <x-card title="Expected columns" eyebrow="Format" description="Use these headings in your first row.">
            <ul class="space-y-2 text-sm text-ink/70">
                @foreach (['first_name', 'last_name', 'email', 'phone', 'gender', 'date_of_birth', 'joined_at', 'city', 'membership_status'] as $column)
                    <li class="flex items-center gap-3"><span class="size-1.5 bg-gold" aria-hidden="true"></span><code class="font-mono text-xs text-navy">{{ $column }}</code></li>
                @endforeach
            </ul>
            <div class="rule-gold mt-6 pt-5 text-xs leading-6 text-ink/55">
                <p>Duplicate email addresses are skipped. A dry run reports errors without changing your directory.</p>
            </div>
        </x-card>
    </div>
</x-app-layout>
