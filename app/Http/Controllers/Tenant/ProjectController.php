<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index()
    {
        return view('tenant.projects.index', ['projects' => Project::latest()->paginate(20)]);
    }

    public function create()
    {
        return view('tenant.projects.create');
    }

    public function store(Request $request, TenantContext $context)
    {
        $data = $this->data($request);
        $data['church_id'] = $context->id();
        $data['slug'] = $data['slug'] ?? Str::slug($data['title']);

        Project::create($data);

        return redirect()->route('projects.index')->with('status', 'Project created.');
    }

    public function show(Project $project)
    {
        return view('tenant.projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        return view('tenant.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $project->update($this->data($request));

        return redirect()->route('projects.index')->with('status', 'Project updated.');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('projects.index')->with('status', 'Project archived.');
    }

    protected function data(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:191'],
            'slug' => ['nullable', 'string', 'max:191'],
            'description' => ['nullable', 'string'],
            'category' => ['nullable', 'string', 'max:100'],
            'target_amount' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['nullable', 'string', 'max:10'],
            'location' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'video_url' => ['nullable', 'url', 'max:500'],
            'status' => ['nullable', 'string', 'max:30'],
        ]);
    }
}
