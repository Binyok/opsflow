<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <div class="flex items-center space-x-3">
                <div class="w-5 h-5 rounded-full" style="background-color: {{ $project->color }}"></div>
                <span>{{ $project->name }}</span>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">Kanban</span>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('projects.edit', $project) }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 p-2 rounded-md hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </a>
            </div>
        </div>
    </x-slot>

    <div x-data="kanbanBoard()" class="h-[calc(100vh-11rem)]">
        <div class="flex h-full space-x-4 pb-4 overflow-x-auto">

            @foreach($project->boards as $board)
            <div class="w-80 flex-shrink-0 flex flex-col bg-gray-100 dark:bg-gray-800/50 rounded-xl border border-gray-200 dark:border-gray-700 h-full"
                 @dragover.prevent="dragOver($event, {{ $board->id }})"
                 @dragleave="dragLeave($event)"
                 @drop.prevent="drop($event, {{ $board->id }})">

                <div class="p-3 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center rounded-t-xl bg-white/60 dark:bg-gray-800/80">
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 rounded-full" style="background-color: {{ $board->color }}"></div>
                        <h3 class="font-semibold text-sm text-gray-900 dark:text-gray-100">{{ $board->name }}</h3>
                        <span class="bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-400 text-xs py-0.5 px-2 rounded-full">{{ $board->tasks->count() }}</span>
                    </div>
                    <form method="POST" action="{{ route('projects.boards.destroy', [$project, $board]) }}" onsubmit="return confirm('Delete this column and all its tasks?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-gray-400 hover:text-red-500 transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>

                <div class="flex-1 overflow-y-auto p-2 space-y-2 min-h-[60px] transition-colors rounded-b-xl" id="board-{{ $board->id }}">
                    @foreach($board->tasks as $task)
                    <div class="bg-white dark:bg-gray-800 p-3 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 cursor-grab hover:shadow-md transition-shadow group"
                         draggable="true"
                         @dragstart="dragStart($event, {{ $task->id }})"
                         @dragend="dragEnd($event)">
                        <div class="flex justify-between items-start mb-2">
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold uppercase tracking-wider
                                @if($task->priority === 'urgent') bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-400
                                @elseif($task->priority === 'high') bg-orange-100 text-orange-700 dark:bg-orange-900/40 dark:text-orange-400
                                @elseif($task->priority === 'medium') bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-400
                                @else bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400 @endif">{{ $task->priority }}</span>
                            <div class="flex items-center space-x-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button @click="openEditModal({{ $task->id }}, '{{ addslashes($task->title) }}', '{{ $task->priority }}', '{{ $task->status }}', '{{ $task->due_date?->format('Y-m-d') }}', {{ $task->estimated_hours ?? 'null' }}, '{{ addslashes($task->description ?? '') }}', {{ $task->board_id }})" class="text-gray-400 hover:text-indigo-600 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </button>
                                <form method="POST" action="{{ route('projects.tasks.destroy', [$project, $task]) }}" onsubmit="return confirm('Delete this task?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-gray-400 hover:text-red-500 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <h4 class="text-sm font-medium text-gray-900 dark:text-white">{{ $task->title }}</h4>
                        @if($task->description)
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 line-clamp-2">{{ $task->description }}</p>
                        @endif
                        <div class="flex items-center justify-between mt-3 pt-2 border-t border-gray-100 dark:border-gray-700">
                            <div class="flex items-center space-x-2">
                                @if($task->due_date)
                                <span class="flex items-center text-xs {{ $task->isOverdue() ? 'text-red-500' : 'text-gray-500 dark:text-gray-400' }}">
                                    <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    {{ $task->due_date->format('M d') }}
                                </span>
                                @endif
                                @if($task->estimated_hours)
                                <span class="text-xs text-gray-400">{{ $task->estimated_hours }}h</span>
                                @endif
                            </div>
                            @if($task->assignee)
                            <div class="w-6 h-6 rounded-full bg-indigo-500 flex items-center justify-center text-[10px] text-white font-bold" title="{{ $task->assignee->name }}">{{ substr($task->assignee->name, 0, 1) }}</div>
                            @endif
                        </div>
                    </div>
                    @endforeach

                    <div x-data="{ adding: false }" class="mt-1">
                        <button x-show="!adding" @click="adding = true" class="w-full py-2 flex items-center justify-center text-sm text-gray-500 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 hover:bg-white dark:hover:bg-gray-800 rounded-lg transition">
                            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                            Add task
                        </button>
                        <form x-show="adding" @click.away="adding = false" method="POST" action="{{ route('projects.tasks.store', $project) }}" class="bg-white dark:bg-gray-800 rounded-lg p-3 border border-gray-200 dark:border-gray-700 shadow-sm space-y-2">
                            @csrf
                            <input type="hidden" name="board_id" value="{{ $board->id }}">
                            <input type="text" name="title" placeholder="Task title..." required class="w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white rounded-md focus:border-indigo-500 focus:ring-indigo-500">
                            <select name="priority" class="w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white rounded-md focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                                <option value="urgent">Urgent</option>
                            </select>
                            <input type="date" name="due_date" class="w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white rounded-md focus:border-indigo-500 focus:ring-indigo-500">
                            <div class="flex justify-end space-x-2">
                                <button type="button" @click="adding = false" class="px-3 py-1.5 text-xs text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">Cancel</button>
                                <button type="submit" class="px-3 py-1.5 text-xs bg-indigo-600 text-white rounded-md hover:bg-indigo-700 font-medium">Add</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach

            <div class="w-80 flex-shrink-0" x-data="{ adding: false }">
                <button x-show="!adding" @click="adding = true" class="w-full flex items-center justify-center p-4 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl text-gray-500 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 hover:border-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition">
                    <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Add column
                </button>
                <form x-show="adding" @click.away="adding = false" method="POST" action="{{ route('projects.boards.store', $project) }}" class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-200 dark:border-gray-700 shadow-sm space-y-3">
                    @csrf
                    <input type="text" name="name" placeholder="Column name..." required class="w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white rounded-md focus:border-indigo-500 focus:ring-indigo-500">
                    <div class="flex items-center space-x-2">
                        <input type="color" name="color" value="#6366f1" class="h-8 w-10 border-0 p-0 rounded cursor-pointer">
                        <button type="submit" class="flex-1 px-3 py-1.5 text-xs bg-indigo-600 text-white rounded-md hover:bg-indigo-700 font-medium">Add Column</button>
                        <button type="button" @click="adding = false" class="px-3 py-1.5 text-xs text-gray-600 dark:text-gray-400">Cancel</button>
                    </div>
                </form>
            </div>
        </div>

        <div x-show="editModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" x-transition>
            <div class="flex items-center justify-center min-h-screen px-4">
                <div class="fixed inset-0 bg-black/50" @click="editModal = false"></div>
                <div class="relative bg-white dark:bg-gray-800 rounded-xl shadow-xl max-w-lg w-full p-6 space-y-4">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Edit Task</h3>
                        <button @click="editModal = false" class="text-gray-400 hover:text-gray-600">&times;</button>
                    </div>
                    <form :action="'/projects/{{ $project->id }}/tasks/' + editTaskId" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="board_id" :value="editBoardId">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Title *</label>
                            <input type="text" name="title" x-model="editTitle" required class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white rounded-md focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
                            <textarea name="description" x-model="editDescription" rows="3" class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white rounded-md focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Priority</label>
                                <select name="priority" x-model="editPriority" class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white rounded-md focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="low">Low</option>
                                    <option value="medium">Medium</option>
                                    <option value="high">High</option>
                                    <option value="urgent">Urgent</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                                <select name="status" x-model="editStatus" class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white rounded-md focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="todo">To Do</option>
                                    <option value="in_progress">In Progress</option>
                                    <option value="review">Review</option>
                                    <option value="done">Done</option>
                                </select>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Due Date</label>
                                <input type="date" name="due_date" x-model="editDueDate" class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white rounded-md focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Est. Hours</label>
                                <input type="number" name="estimated_hours" x-model="editHours" min="1" class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white rounded-md focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                        </div>
                        <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <button type="button" @click="editModal = false" class="px-4 py-2 text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900">Cancel</button>
                            <button type="submit" class="px-4 py-2 text-sm bg-indigo-600 text-white rounded-md hover:bg-indigo-700 font-medium">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
    function kanbanBoard() {
        return {
            editModal: false,
            editTaskId: null, editTitle: '', editPriority: 'medium', editStatus: 'todo',
            editDueDate: '', editHours: '', editDescription: '', editBoardId: null,
            draggedTaskId: null,

            openEditModal(id, title, priority, status, dueDate, hours, desc, boardId) {
                this.editTaskId = id;
                this.editTitle = title;
                this.editPriority = priority;
                this.editStatus = status;
                this.editDueDate = dueDate || '';
                this.editHours = hours || '';
                this.editDescription = desc;
                this.editBoardId = boardId;
                this.editModal = true;
            },

            dragStart(e, taskId) {
                this.draggedTaskId = taskId;
                e.target.style.opacity = '0.5';
                e.dataTransfer.effectAllowed = 'move';
            },
            dragEnd(e) {
                e.target.style.opacity = '1';
                document.querySelectorAll('.drag-over').forEach(el => el.classList.remove('drag-over'));
            },
            dragOver(e, boardId) {
                e.currentTarget.querySelector('[id^="board-"]').classList.add('drag-over');
            },
            dragLeave(e) {
                e.currentTarget.querySelector('[id^="board-"]').classList.remove('drag-over');
            },
            drop(e, boardId) {
                e.currentTarget.querySelector('[id^="board-"]').classList.remove('drag-over');
                if (!this.draggedTaskId) return;
                fetch('/tasks/' + this.draggedTaskId + '/move', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ board_id: boardId })
                }).then(r => r.json()).then(() => window.location.reload());
            }
        }
    }
    </script>
</x-app-layout>