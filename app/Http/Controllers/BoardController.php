<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\Project;
use Illuminate\Http\Request;

class BoardController extends Controller
{
    public function store(Request $request, Project $project)
    {
        if ($project->user_id !== auth()->id()) abort(403);

        $request->validate([
            'name'  => 'required|string|max:255',
            'color' => 'nullable|string|max:7',
        ]);

        $position = $project->boards()->max('position') + 1;

        $project->boards()->create([
            'name'     => $request->name,
            'color'    => $request->color ?? '#6366f1',
            'position' => $position,
        ]);

        return redirect()->route('projects.show', $project)->with('success', 'Column added!');
    }

    public function destroy(Project $project, Board $board)
    {
        if ($project->user_id !== auth()->id()) abort(403);
        $board->delete();
        return redirect()->route('projects.show', $project)->with('success', 'Column deleted!');
    }
}
