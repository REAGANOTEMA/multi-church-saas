<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index()
    {
        return view('tenant.events.index', ['events' => Event::latest('starts_at')->paginate(20)]);
    }

    public function create()
    {
        return view('tenant.events.create');
    }

    public function store(Request $request, TenantContext $context)
    {
        $data = $this->data($request);
        $data['church_id'] = $context->id();
        $data['slug'] = $data['slug'] ?? Str::slug($data['title']);
        $data['created_by'] = auth()->id();

        Event::create($data);

        return redirect()->route('events.index')->with('status', 'Event created.');
    }

    public function show(Event $event)
    {
        return view('tenant.events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        return view('tenant.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $event->update($this->data($request));

        return redirect()->route('events.index')->with('status', 'Event updated.');
    }

    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('events.index')->with('status', 'Event archived.');
    }

    protected function data(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:191'],
            'slug' => ['nullable', 'string', 'max:191'],
            'description' => ['nullable', 'string'],
            'category' => ['nullable', 'string', 'max:100'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'location' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'is_online' => ['nullable', 'boolean'],
            'meeting_url' => ['nullable', 'url', 'max:500'],
            'is_paid' => ['nullable', 'boolean'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['nullable', 'string', 'max:10'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'status' => ['nullable', 'string', 'max:30'],
        ]);

        return $data;
    }
}
