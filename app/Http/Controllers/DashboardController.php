<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'total_projects'  => $user->projects()->count(),
            'active_tasks'    => $user->tasks()->where('status', '!=', 'done')->count(),
            'completed_tasks' => $user->tasks()->where('status', 'done')->count(),
            'completion_rate' => 0,
        ];

        $totalTasks = $stats['active_tasks'] + $stats['completed_tasks'];
        if ($totalTasks > 0) {
            $stats['completion_rate'] = round(($stats['completed_tasks'] / $totalTasks) * 100);
        }

        $recentProjects = $user->projects()->latest()->take(4)->get();
        $upcomingTasks = $user->tasks()
            ->where('status', '!=', 'done')
            ->whereNotNull('due_date')
            ->orderBy('due_date', 'asc')
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentProjects', 'upcomingTasks'));
    }

    public function analytics()
    {
        $user = auth()->user();

        $totalTasks     = $user->tasks()->count();
        $doneTasks      = $user->tasks()->where('status', 'done')->count();
        $score          = $totalTasks > 0 ? round(($doneTasks / $totalTasks) * 100) : 0;
        $weekTasks      = $user->tasks()->where('created_at', '>=', now()->startOfWeek())->count();

        $priorities = [
            'urgent' => ['count' => $user->tasks()->where('priority', 'urgent')->count(), 'color' => '#ef4444'],
            'high'   => ['count' => $user->tasks()->where('priority', 'high')->count(),   'color' => '#f97316'],
            'medium' => ['count' => $user->tasks()->where('priority', 'medium')->count(), 'color' => '#3b82f6'],
            'low'    => ['count' => $user->tasks()->where('priority', 'low')->count(),    'color' => '#6b7280'],
        ];

        $recentTasks = $user->tasks()->with('project')->latest()->take(10)->get();
        $projects    = $user->projects()->latest()->get();

        return view('analytics.index', compact(
            'totalTasks', 'doneTasks', 'score', 'weekTasks',
            'priorities', 'recentTasks', 'projects'
        ));
    }
}
