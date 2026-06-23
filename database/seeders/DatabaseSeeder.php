<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Board;
use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $demoUser = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
        ]);

        $abimanyu = User::factory()->create([
            'name' => 'Abimanyu',
            'email' => 'abimanyu@example.com',
            'password' => Hash::make('password'), // password for Abimanyu
        ]);

        $users = [$demoUser, $abimanyu];
        
        // Create multiple projects for different users
        foreach ($users as $user) {
            $project1 = Project::create([
                'user_id' => $user->id,
                'name' => 'Project ' . $user->name . ' A',
                'description' => 'A comprehensive project to manage various tasks and team efforts for ' . $user->name . '.',
                'color' => '#' . substr(md5(mt_rand()), 0, 6),
                'deadline' => now()->addDays(rand(20, 60)),
                'status' => 'active',
            ]);

            $project2 = Project::create([
                'user_id' => $user->id,
                'name' => 'Project ' . $user->name . ' B',
                'description' => 'Another exciting project for ' . $user->name . ' focusing on new feature development.',
                'color' => '#' . substr(md5(mt_rand()), 0, 6),
                'deadline' => now()->addDays(rand(10, 40)),
                'status' => 'active',
            ]);

            // Create boards for each project
            $boards1 = [
                Board::create(['project_id' => $project1->id, 'name' => 'Backlog', 'color' => '#94a3b8', 'position' => 1]),
                Board::create(['project_id' => $project1->id, 'name' => 'To Do', 'color' => '#3b82f6', 'position' => 2]),
                Board::create(['project_id' => $project1->id, 'name' => 'In Progress', 'color' => '#f59e0b', 'position' => 3]),
                Board::create(['project_id' => $project1->id, 'name' => 'Review', 'color' => '#ef4444', 'position' => 4]),
                Board::create(['project_id' => $project1->id, 'name' => 'Done', 'color' => '#10b981', 'position' => 5]),
            ];

            $boards2 = [
                Board::create(['project_id' => $project2->id, 'name' => 'Ideas', 'color' => '#a78bfa', 'position' => 1]),
                Board::create(['project_id' => $project2->id, 'name' => 'Planning', 'color' => '#60a5fa', 'position' => 2]),
                Board::create(['project_id' => $project2->id, 'name' => 'Development', 'color' => '#facc15', 'position' => 3]),
                Board::create(['project_id' => $project2->id, 'name' => 'Testing', 'color' => '#f472b6', 'position' => 4]),
                Board::create(['project_id' => $project2->id, 'name' => 'Deployed', 'color' => '#22c55e', 'position' => 5]),
            ];

            // Seed tasks for project 1
            $tasksData1 = [
                ['board' => 0, 'title' => 'Define project scope', 'priority' => 'urgent', 'due' => 3, 'status' => 'in_progress'],
                ['board' => 0, 'title' => 'Gather requirements', 'priority' => 'high', 'due' => 5],
                ['board' => 1, 'title' => 'Setup development environment', 'priority' => 'medium', 'due' => -1],
                ['board' => 1, 'title' => 'Create initial UI wireframes', 'priority' => 'high', 'due' => 7],
                ['board' => 2, 'title' => 'Implement user authentication', 'priority' => 'urgent', 'due' => 2],
                ['board' => 2, 'title' => 'Develop core project module', 'priority' => 'high', 'due' => 10],
                ['board' => 3, 'title' => 'Review UI/UX designs', 'priority' => 'medium', 'status' => 'review'],
                ['board' => 4, 'title' => 'Initial project setup', 'priority' => 'low', 'status' => 'done'],
                ['board' => 4, 'title' => 'Team kickoff meeting', 'priority' => 'low', 'status' => 'done'],
            ];

            foreach ($tasksData1 as $index => $data) {
                Task::create([
                    'board_id' => $boards1[$data['board']]->id,
                    'project_id' => $project1->id,
                    'user_id' => $user->id,
                    'assigned_to' => $user->id,
                    'title' => $data['title'],
                    'description' => 'Detailed description for task: ' . $data['title'] . ' for ' . $user->name . '\'s project.',
                    'priority' => $data['priority'],
                    'status' => $data['status'] ?? 'todo',
                    'position' => $index,
                    'due_date' => isset($data['due']) ? now()->addDays($data['due']) : null,
                    'estimated_hours' => rand(4, 16),
                ]);
            }

            // Seed tasks for project 2
            $tasksData2 = [
                ['board' => 0, 'title' => 'Brainstorm new features', 'priority' => 'medium'],
                ['board' => 1, 'title' => 'Feasibility study for AI integration', 'priority' => 'high'],
                ['board' => 2, 'title' => 'Develop real-time notification system', 'priority' => 'urgent', 'due' => 5],
                ['board' => 3, 'title' => 'Write unit tests for API', 'priority' => 'medium', 'status' => 'review'],
                ['board' => 4, 'title' => 'Deploy to staging environment', 'priority' => 'high', 'status' => 'done'],
            ];

            foreach ($tasksData2 as $index => $data) {
                Task::create([
                    'board_id' => $boards2[$data['board']]->id,
                    'project_id' => $project2->id,
                    'user_id' => $user->id,
                    'assigned_to' => $user->id,
                    'title' => $data['title'],
                    'description' => 'Detailed description for task: ' . $data['title'] . ' for ' . $user->name . '\'s project B.',
                    'priority' => $data['priority'],
                    'status' => $data['status'] ?? 'todo',
                    'position' => $index,
                    'due_date' => isset($data['due']) ? now()->addDays($data['due']) : null,
                    'estimated_hours' => rand(2, 8),
                ]);
            }
        }
    }
}
