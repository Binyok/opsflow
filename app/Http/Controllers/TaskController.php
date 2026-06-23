<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function store(Request $request, Project $project)
    {
        if ($project->user_id !== auth()->id()) abort(403);

        $validated = $request->validate([
            'title'           => 'required|string|max:255',
            'board_id'        => 'required|exists:boards,id',
            'priority'        => 'required|in:low,medium,high,urgent',
            'due_date'        => 'nullable|date',
            'estimated_hours' => 'nullable|integer|min:1',
            'description'     => 'nullable|string',
        ]);

        $board = Board::findOrFail($validated['board_id']);
        $position = $board->tasks()->max('position') + 1;

        $task = Task::create([
            'board_id'        => $board->id,
            'project_id'      => $project->id,
            'user_id'         => auth()->id(),
            'assigned_to'     => auth()->id(),
            'title'           => $validated['title'],
            'description'     => $validated['description'] ?? null,
            'priority'        => $validated['priority'],
            'status'          => 'todo',
            'position'        => $position,
            'due_date'        => $validated['due_date'] ?? null,
            'estimated_hours' => $validated['estimated_hours'] ?? null,
        ]);

        return redirect()->route('projects.show', $project)->with('success', 'Task created!');
    }

    public function update(Request $request, Project $project, Task $task)
    {
        if ($project->user_id !== auth()->id()) abort(403);

        $validated = $request->validate([
            'title'           => 'required|string|max:255',
            'board_id'        => 'required|exists:boards,id',
            'priority'        => 'required|in:low,medium,high,urgent',
            'status'          => 'required|in:todo,in_progress,review,done',
            'due_date'        => 'nullable|date',
            'estimated_hours' => 'nullable|integer|min:1',
            'description'     => 'nullable|string',
        ]);

        $task->update($validated);

        return redirect()->route('projects.show', $project)->with('success', 'Task updated!');
    }

    public function destroy(Project $project, Task $task)
    {
        if ($project->user_id !== auth()->id()) abort(403);
        $task->delete();
        return redirect()->route('projects.show', $project)->with('success', 'Task deleted!');
    }

    public function move(Request $request, Task $task)
    {
        $project = $task->project;
        if ($project->user_id !== auth()->id()) abort(403);

        $request->validate([
            'board_id' => 'required|exists:boards,id',
            'position' => 'nullable|integer',
        ]);

        $statusMap = [];
        foreach ($project->boards as $board) {
            $name = strtolower($board->name);
            if (str_contains($name, 'progress')) $statusMap[$board->id] = 'in_progress';
            elseif (str_contains($name, 'review'))   $statusMap[$board->id] = 'review';
            elseif (str_contains($name, 'done') || str_contains($name, 'deploy') || str_contains($name, 'complete')) $statusMap[$board->id] = 'done';
            else $statusMap[$board->id] = 'todo';
        }

        $task->update([
            'board_id' => $request->board_id,
            'position' => $request->position ?? $task->position,
            'status'   => $statusMap[$request->board_id] ?? $task->status,
        ]);

        return response()->json(['success' => true, 'status' => $task->status]);
    }
}
