<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = auth()->user()->projects()->withCount('boards')->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                  ->orWhere('description', 'like', '%'.$search.'%');
            });
        }

        if ($status = $request->input('status')) {
            if (in_array($status, ['active', 'archived', 'completed'])) {
                $query->where('status', $status);
            }
        }

        $projects = $query->get();
        return view('projects.index', compact('projects', 'search', 'status'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'color'       => 'nullable|string|max:7',
            'deadline'    => 'nullable|date',
            'budget'      => 'nullable|numeric|min:0',
        ]);

        $project = auth()->user()->projects()->create($validated);

        $project->boards()->createMany([
            ['name' => 'To Do',       'color' => '#64748b', 'position' => 1],
            ['name' => 'In Progress', 'color' => '#3b82f6', 'position' => 2],
            ['name' => 'Review',      'color' => '#f59e0b', 'position' => 3],
            ['name' => 'Done',        'color' => '#10b981', 'position' => 4],
        ]);

        return redirect()->route('projects.show', $project)->with('success', 'Project created!');
    }

    public function show(Project $project)
    {
        if ($project->user_id !== auth()->id()) abort(403);
        $project->load(['boards.tasks.assignee']);
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        if ($project->user_id !== auth()->id()) abort(403);
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        if ($project->user_id !== auth()->id()) abort(403);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'color'       => 'nullable|string|max:7',
            'deadline'    => 'nullable|date',
            'status'      => 'required|in:active,archived,completed',
            'budget'      => 'nullable|numeric|min:0',
        ]);

        $project->update($validated);
        return redirect()->route('projects.show', $project)->with('success', 'Project updated!');
    }

    public function destroy(Project $project)
    {
        if ($project->user_id !== auth()->id()) abort(403);
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Project deleted!');
    }
}
