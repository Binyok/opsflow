<x-app-layout>
    <x-slot name="header">
        Edit Project: {{ $project->name }}
    </x-slot>

    <div class="max-w-3xl mx-auto bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
        <form method="POST" action="{{ route('projects.update', $project) }}" class="p-6 sm:p-8 space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Project Name *</label>
                <input id="name" type="text" name="name" value="{{ old('name', $project->name) }}" required autofocus class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
            </div>

            <div>
                <label for="description" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Description</label>
                <textarea id="description" name="description" rows="3" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description', $project->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="color" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Theme Color</label>
                    <input id="color" type="color" name="color" value="{{ old('color', $project->color) }}" class="mt-1 h-10 w-14 border-0 p-0 rounded cursor-pointer">
                </div>
                <div>
                    <label for="status" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Status</label>
                    <select id="status" name="status" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="active" {{ $project->status === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="completed" {{ $project->status === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="archived" {{ $project->status === 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>
                <div>
                    <label for="deadline" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Deadline</label>
                    <input id="deadline" type="date" name="deadline" value="{{ old('deadline', $project->deadline?->format('Y-m-d')) }}" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                </div>
            </div>

            <div>
                <label for="budget" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Budget ($)</label>
                <input id="budget" type="number" step="0.01" name="budget" value="{{ old('budget', $project->budget) }}" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="0.00">
            </div>

            <div class="flex items-center justify-between pt-6 border-t border-gray-200 dark:border-gray-700">
                <form method="POST" action="{{ route('projects.destroy', $project) }}" onsubmit="return confirm('Are you sure you want to delete this project? All boards and tasks will be lost.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 font-medium">Delete Project</button>
                </form>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('projects.show', $project) }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">Cancel</a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition">
                        Save Changes
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
