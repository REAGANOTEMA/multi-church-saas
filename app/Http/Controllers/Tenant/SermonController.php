<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Sermon;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SermonController extends Controller
{
    public function index()
    {
        return view('tenant.sermons.index', ['sermons' => Sermon::latest('published_at')->paginate(20)]);
    }

    public function create()
    {
        return view('tenant.sermons.create');
    }

    public function store(Request $request, TenantContext $context)
    {
        $data = $this->data($request);
        $data['church_id'] = $context->id();
        $data['slug'] = $data['slug'] ?? Str::slug($data['title']);
        $data['created_by'] = auth()->id();

        Sermon::create($data);

        return redirect()->route('sermons.index')->with('status', 'Sermon saved.');
    }

    public function show(Sermon $sermon)
    {
        return view('tenant.sermons.show', compact('sermon'));
    }

    public function edit(Sermon $sermon)
    {
        return view('tenant.sermons.edit', compact('sermon'));
    }

    public function update(Request $request, Sermon $sermon)
    {
        $sermon->update($this->data($request));

        return redirect()->route('sermons.index')->with('status', 'Sermon updated.');
    }

    public function destroy(Sermon $sermon)
    {
        $sermon->delete();

        return redirect()->route('sermons.index')->with('status', 'Sermon archived.');
    }

    protected function data(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:191'],
            'slug' => ['nullable', 'string', 'max:191'],
            'summary' => ['nullable', 'string', 'max:2000'],
            'body' => ['nullable', 'string'],
            'scripture_reference' => ['nullable', 'string', 'max:255'],
            'format' => ['nullable', 'string', 'max:30'],
            'category' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', 'max:30'],
            'published_at' => ['nullable', 'date'],
            'media_url' => ['nullable', 'string', 'max:500'],
            'thumbnail_path' => ['nullable', 'string', 'max:255'],
            'duration_minutes' => ['nullable', 'integer', 'min:1'],
            'media_file' => ['nullable', 'file', 'max:20480'],
            'attachment_file' => ['nullable', 'file', 'max:10240'],
        ]);

        if ($request->hasFile('media_file')) {
            $data['media_url'] = $request->file('media_file')->store('sermons', 'public');
        }
        if ($request->hasFile('attachment_file')) {
            $data['attachment_path'] = $request->file('attachment_file')->store('sermon-attachments', 'public');
        }
        if (($data['status'] ?? null) === 'published') {
            $data['published_at'] = $request->input('published_at') ?: now();
        }

        unset($data['media_file'], $data['attachment_file']);

        return $data;
    }
}
