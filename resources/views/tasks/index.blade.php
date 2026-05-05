<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-900">
            {{ __('My Tasks') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-white">
        @if (session('status'))
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 mb-6">
                <div
                    class="bg-green-50 border border-green-100 text-green-800 px-4 py-3 rounded-2xl text-sm font-medium">
                    {{ session('status') }}
                </div>
            </div>
        @endif

        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Create Task Section -->
            <div class="bg-slate-50 rounded-2xl p-6 mb-8 border border-gray-100 shadow-sm">
                <h3 class="text-lg font-semibold text-gray-900 mb-5">Create New Task</h3>

                <form action="{{ route('tasks.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Task Title</label>
                        <input type="text" name="title" required placeholder="What needs to be done?"
                            class="w-full px-4 py-2.5 border border-gray-100 rounded-2xl bg-white text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all duration-200">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description <span
                                class="font-normal text-gray-500">(Optional)</span></label>
                        <textarea name="description" placeholder="Add any additional details here..." rows="3"
                            class="w-full px-4 py-2.5 border border-gray-100 rounded-2xl bg-white text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all duration-200 resize-none"></textarea>
                    </div>

                    <button type="submit"
                        class="w-full mt-6 py-4 px-6 bg-indigo-600 text-white text-lg font-bold rounded-xl hover:bg-indigo-700 active:bg-indigo-800 shadow-lg hover:shadow-xl transition-all duration-200 cursor-pointer">
                        + Add Task
                    </button>
                </form>
            </div>

            <!-- Tasks List Section -->
            @if ($tasks->isEmpty())
                <!-- Empty State -->
                <div class="text-center py-16">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-indigo-100 mb-6">
                        <svg class="w-10 h-10 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">No tasks yet</h3>
                    <p class="text-gray-600 mb-6">Get started by creating your first task above</p>
                </div>
            @else
                <!-- Task Items -->
                <div class="space-y-3">
                    @foreach ($tasks as $task)
                        <div
                            class="bg-white border border-gray-100 rounded-2xl p-4 shadow-sm hover:shadow-md transition-all duration-200 {{ $task->is_done ? 'opacity-60 bg-gray-50' : '' }}">
                            <div class="flex items-start gap-4">
                                <!-- Checkbox -->
                                <form action="{{ route('tasks.update', $task) }}" method="POST"
                                    class="flex items-start pt-1">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="title" value="{{ $task->title }}">
                                    <input type="checkbox" name="is_done" onChange="this.form.submit()"
                                        {{ $task->is_done ? 'checked' : '' }}
                                        class="w-5 h-5 rounded border-gray-300 text-indigo-600 focus:ring-2 focus:ring-indigo-500/20 cursor-pointer">
                                </form>

                                <!-- Task Content -->
                                <div class="flex-1 min-w-0">
                                    <h4
                                        class="font-semibold text-gray-900 {{ $task->is_done ? 'line-through text-gray-500' : '' }}">
                                        {{ $task->title }}
                                    </h4>
                                    @if ($task->description)
                                        <p
                                            class="text-sm text-gray-600 mt-1 {{ $task->is_done ? 'text-gray-400' : '' }}">
                                            {{ $task->description }}
                                        </p>
                                    @endif
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex items-center gap-2 flex-shrink-0">
                                    <!-- Edit Button (Pencil Icon) -->
                                    <a href="{{ route('tasks.edit', $task) }}"
                                        class="inline-flex items-center justify-center w-8 h-8 text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors duration-200"
                                        title="Edit task">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                            </path>
                                        </svg>
                                    </a>

                                    <!-- Delete Button (Trash Icon) -->
                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Are you sure you want to delete this task?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center justify-center w-8 h-8 text-gray-600 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors duration-200"
                                            title="Delete task">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                </path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
