<x-app-layout>
    <x-slot name="header">
        Analytics
    </x-slot>

    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Tasks This Week</h3>
                    <span class="text-xs text-green-600 dark:text-green-400 bg-green-100 dark:bg-green-900/30 px-2 py-0.5 rounded-full">Active</span>
                </div>
                <div class="text-3xl font-bold text-gray-900 dark:text-white">{{ $weekTasks }}</div>
                <div class="mt-4">
                    <div class="flex items-end space-x-1 h-16">
                        @for($i = 0; $i < 7; $i++)
                            @php $h = $i < 5 ? rand(30, 100) : rand(10, 50); @endphp
                            <div class="flex-1 rounded-t transition-all duration-300" style="height: {{ $h }}%; background-color: rgba(99, 102, 241, {{ $i === now()->dayOfWeekIso - 1 ? '1' : '0.3' }});"></div>
                        @endfor
                    </div>
                    <div class="flex justify-between text-[10px] text-gray-400 mt-1">
                        <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-4">Productivity Score</h3>
                <div class="flex items-center justify-center mt-2">
                    <div class="relative w-32 h-32">
                        <svg class="w-32 h-32 transform -rotate-90" viewBox="0 0 120 120">
                            <circle cx="60" cy="60" r="50" stroke="currentColor" stroke-width="10" fill="none" class="text-gray-200 dark:text-gray-700"/>
                            <circle cx="60" cy="60" r="50" stroke="currentColor" stroke-width="10" fill="none" class="text-indigo-600 dark:text-indigo-400" stroke-dasharray="{{ 314 * $score / 100 }} 314" stroke-linecap="round"/>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="text-3xl font-bold text-gray-900 dark:text-white">{{ $score }}%</span>
                        </div>
                    </div>
                </div>
                <p class="text-center text-sm text-gray-500 dark:text-gray-400 mt-4">{{ $doneTasks }} of {{ $totalTasks }} tasks completed</p>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-4">Tasks by Priority</h3>
                <div class="space-y-3 mt-2">
                    @foreach($priorities as $name => $data)
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="capitalize text-gray-600 dark:text-gray-300">{{ $name }}</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $data['count'] }}</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            <div class="h-2 rounded-full transition-all duration-500" style="width: {{ $totalTasks > 0 ? ($data['count'] / $totalTasks) * 100 : 0 }}%; background-color: {{ $data['color'] }};"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Project Progress</h3>
                <div class="space-y-4">
                    @forelse($projects as $proj)
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <div class="flex items-center space-x-2">
                                <div class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $proj->color }}"></div>
                                <a href="{{ route('projects.show', $proj) }}" class="text-sm font-medium text-gray-900 dark:text-white hover:text-indigo-600 dark:hover:text-indigo-400">{{ $proj->name }}</a>
                            </div>
                            <span class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ $proj->completionPercentage() }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            <div class="h-2 rounded-full bg-indigo-600 dark:bg-indigo-400 transition-all duration-300" style="width: {{ $proj->completionPercentage() }}%"></div>
                        </div>
                    </div>
                    @empty
                    <p class="text-sm text-gray-500 dark:text-gray-400">No projects yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Overview</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalTasks }}</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">Total Tasks</div>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-green-600">{{ $doneTasks }}</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">Completed</div>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-blue-600">{{ $totalTasks - $doneTasks }}</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">In Progress</div>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-purple-600">{{ $projects->count() }}</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">Projects</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Recent Tasks</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Task</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Project</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Priority</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Due</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($recentTasks as $task)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-white">{{ $task->title }}</td>
                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ $task->project->name ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs font-medium rounded-full
                                    @if($task->status === 'done') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400
                                    @elseif($task->status === 'in_progress') bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400
                                    @elseif($task->status === 'review') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400
                                    @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 @endif
                                ">{{ str_replace('_', ' ', ucfirst($task->status)) }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs font-medium rounded-full
                                    @if($task->priority === 'urgent') bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400
                                    @elseif($task->priority === 'high') bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-400
                                    @elseif($task->priority === 'medium') bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400
                                    @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 @endif
                                ">{{ ucfirst($task->priority) }}</span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ $task->due_date ? $task->due_date->format('M d, Y') : '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-400">No tasks found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>