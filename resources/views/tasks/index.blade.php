<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Tasks') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Create Task Form -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 p-6">
                <form action="{{ route('tasks.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Task Title</label>
                        <input type="text" name="title" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Description (Optional)</label>
                        <textarea name="description" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    </div>
                    <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700">Add Task</button>
                </form>
            </div>

            <!-- Task List -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4">Current Tasks</h3>
                <ul>
                    @foreach($tasks as $task)
                        <li class="flex justify-between items-center border-b py-3">
                            <div>
                                <span class="{{ $task->is_done ? 'line-through text-gray-400' : 'text-gray-900 font-medium' }}">
                                    {{ $task->title }}
                                </span>
                                <p class="text-sm text-gray-500">{{ $task->description }}</p>
                                <p class="text-xs text-gray-400">Created: {{ $task->created_at->format('M d, Y') }}</p>
                            </div>
                            <div class="flex space-x-2">
                                <a href="{{ route('tasks.edit', $task) }}" class="text-blue-600 hover:underline text-sm">Edit</a>
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline text-sm">Delete</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                    @if($tasks->isEmpty())
                        <p class="text-gray-500">No tasks found. Create one above!</p>
                    @endif
                </ul>
            </div>

        </div>
    </div>
</x-app-layout>