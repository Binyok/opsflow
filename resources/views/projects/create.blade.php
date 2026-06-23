<x-app-layout>
    <x-slot name="header">
        Create New Project
    </x-slot>

    <div class="max-w-3xl mx-auto bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
        <form method="POST" action="{{ route('projects.store') }}" class="p-6 sm:p-8 space-y-6">
            @csrf

            <div>
                <label for="name" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Project Name *</label>
                <input id="name" type="text" name="name" required autofocus class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
            </div>

            <div>
                <label for="description" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Description</label>
                <textarea id="description" name="description" rows="3" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="color" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Theme Color</label>
                    <div class="mt-1 flex items-center space-x-2">
                        <input id="color" type="color" name="color" value="#6366f1" class="h-10 w-14 border-0 p-0 rounded cursor-pointer">
                        <span class="text-sm text-gray-500">Pick a distinct color</span>
                    </div>
                </div>

                <div>
                    <label for="deadline" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Deadline</label>
                    <input id="deadline" type="date" name="deadline" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                </div>
            </div>

            <div class="flex items-center justify-end mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                <a href="{{ route('projects.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 mr-4">Cancel</a>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                    Create Project
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
