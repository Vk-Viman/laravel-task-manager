<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Tasks') }}
        </h2>
    </x-slot>

    <div class="py-12">
        @if (session('status'))
            <div class="mb-4 font-medium text-sm text-green-600 bg-green-100 p-3 rounded">
                {{ session('status') }}
            </div>
        @endif
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Create Task Form -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 p-6">
                <form action="{{ route('tasks.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Task Title</label>
                        <input type="text" name="title" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Description (Optional)</label>
                        <textarea name="description"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    </div>
                    <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700">Add
                        Task</button>
                </form>
            </div>

            <!-- Task List -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4">Current Tasks</h3>
                <ul>
                    @foreach ($tasks as $task)
                        
                        <li class="flex justify-between items-center border-b py-4 px-2 hover:bg-gray-50 transition">
                            <div class="flex items-center space-x-4">
                                <!-- Checkbox Form -->
                                <form action="{{ route('tasks.update', $task) }}" method="POST"
                                    class="flex items-center">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="title" value="{{ $task->title }}">
                                    <input type="checkbox" name="is_done" onChange="this.form.submit()"
                                        {{ $task->is_done ? 'checked' : '' }}
                                        class="w-5 h-5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
                                </form>

                                <!-- Text Content -->
                                <div class="flex flex-col">
                                    <span
                                        class="{{ $task->is_done ? 'line-through text-gray-400' : 'text-gray-900 font-semibold' }} text-lg">
                                        {{ $task->title }}
                                    </span>
                                    @if ($task->description)
                                        <p class="text-sm text-gray-500">{{ $task->description }}</p>
                                    @endif
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center space-x-4">
                                <a href="{{ route('tasks.edit', $task) }}"
                                    class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">Edit</a>
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                                    onsubmit="return confirm('Delete this task?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-red-600 hover:text-red-900 text-sm font-medium">Delete</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                    @if ($tasks->isEmpty())
                        <p class="text-gray-500">No tasks found. Create one above!</p>
                    @endif
                </ul>
            </div>

        </div>
    </div>
</x-app-layout>
