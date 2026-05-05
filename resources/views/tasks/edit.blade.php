<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-900">
            {{ __('Edit Task') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-white">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-gray-100 rounded-2xl p-8 shadow-sm">
                <form action="{{ route('tasks.update', $task) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Title Field -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">Task Title</label>
                        <input type="text" name="title" value="{{ $task->title }}" required
                            placeholder="Enter task title..."
                            class="w-full px-4 py-2.5 border border-gray-100 rounded-2xl bg-white text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all duration-200">
                    </div>

                    <!-- Description Field -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">Description</label>
                        <textarea name="description" placeholder="Add task details..." rows="5"
                            class="w-full px-4 py-2.5 border border-gray-100 rounded-2xl bg-white text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all duration-200 resize-none">{{ $task->description }}</textarea>
                    </div>

                    <!-- Completion Checkbox -->
                    <div class="border border-gray-100 rounded-2xl p-4 bg-gray-50">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="is_done" value="1" {{ $task->is_done ? 'checked' : '' }}
                                class="w-5 h-5 rounded border-gray-300 text-indigo-600 focus:ring-2 focus:ring-indigo-500/20">
                            <span class="ml-3 text-sm font-medium text-gray-900">
                                Mark as Completed
                            </span>
                            @if ($task->is_done)
                                <span
                                    class="ml-auto inline-flex items-center px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">
                                    ✓ Done
                                </span>
                            @endif
                        </label>
                    </div>

                    <!-- Action Buttons -->
                    <div class="pt-6 border-t border-gray-100 space-y-3">
                        <button type="submit"
                            class="w-full py-4 px-6 bg-indigo-600 text-white text-lg font-bold rounded-xl hover:bg-indigo-700 active:bg-indigo-800 shadow-lg hover:shadow-xl transition-all duration-200">
                            ✓ Save Changes
                        </button>
                        <a href="{{ route('tasks.index') }}"
                            class="block w-full py-4 px-6 bg-gray-400 text-white text-lg font-bold rounded-xl hover:bg-gray-500 transition-all duration-200 text-center shadow-md">
                            ✕ Cancel
                        </a>
                    </div>
                </form>
            </div>

            <!-- Back Link -->
            <div class="mt-6 text-center">
                <a href="{{ route('tasks.index') }}"
                    class="inline-flex items-center gap-2 text-indigo-600 hover:text-indigo-700 font-medium transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                        </path>
                    </svg>
                    <span>Back to Tasks</span>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
