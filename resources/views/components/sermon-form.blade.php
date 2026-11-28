@props([
    'action' => '#',
    'method' => 'POST',
    'sermon' => null,
    'submitLabel' => 'Save sermon',
])

@php
    $value = fn (string $field, $default = null) => old($field, $sermon?->{$field} ?? $default);
    $published = old('published_at', $sermon?->published_at?->format('Y-m-d\TH:i') ?? '');
@endphp

<form method="POST" action="{{ $action }}" class="space-y-8" enctype="multipart/form-data">
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <x-form-input name="title" label="Sermon title" :value="$value('title')" required placeholder="e.g. The Good Shepherd" />
        </div>
        <x-form-input name="slug" label="Slug" :value="$value('slug')" help="Leave blank to generate from the title." />
        <x-form-input name="scripture_reference" label="Scripture reference" :value="$value('scripture_reference')" placeholder="John 10:11-18" />
        <x-form-input name="summary" type="textarea" :rows="3" label="Summary" :value="$value('summary')" />
        <x-form-select name="format" label="Format" :options="['audio' => 'Audio', 'video' => 'Video', 'text' => 'Written', 'live' => 'Live service']" :value="$value('format')" placeholder="Select format" />
        <x-form-select name="category" label="Category" :options="['discipleship' => 'Discipleship', 'gospel' => 'Gospel', 'leadership' => 'Leadership', 'pastoral-care' => 'Pastoral care', 'worship' => 'Worship']" :value="$value('category')" placeholder="Select category" />
        <x-form-select name="status" label="Status" :options="['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived']" :value="$value('status', 'draft')" placeholder="Select status" />
        <x-form-input name="published_at" type="datetime-local" label="Publish at" :value="$published" />
        <x-form-input name="duration_minutes" type="number" label="Duration (minutes)" :value="$value('duration_minutes')" min="1" />
        <x-form-input name="media_url" label="Media URL" :value="$value('media_url')" placeholder="https://…" />
        <x-form-input name="thumbnail_path" label="Thumbnail path" :value="$value('thumbnail_path')" placeholder="sermons/thumbnail.jpg" />
        <div class="sm:col-span-2">
            <x-form-input name="body" type="textarea" :rows="8" label="Notes / transcript" :value="$value('body')" />
        </div>
        <x-form-input name="media_file" type="file" label="Upload audio or video" accept="audio/*,video/*" help="Maximum 20 MB." />
        <x-form-input name="attachment_file" type="file" label="Attachment (PDF)" accept="application/pdf" help="Maximum 10 MB." />
    </div>

    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-navy/10 pt-6">
        <x-button :href="route('sermons.index')" variant="secondary">Cancel</x-button>
        <x-button type="submit">{{ $submitLabel }}</x-button>
    </div>
</form>
