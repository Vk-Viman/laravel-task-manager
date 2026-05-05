<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index()
    {
        // Only fetch tasks that belong to the logged-in user
        $tasks = Auth::user()->tasks()->latest()->get();
        return view('tasks.index', compact('tasks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:pending,done',
        ]);

        $validated['is_done'] = ($validated['status'] ?? 'pending') === 'done';

        // Automatically assign this task to the logged-in user
        Auth::user()->tasks()->create($validated);

        return redirect()->route('tasks.index')->with('status', 'Task created!');
    }

    public function edit(Task $task)
    {
        // SECURITY: Block user if they try to edit someone else's task
        abort_if($task->user_id !== Auth::id(), 403);
        
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        abort_if($task->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:pending,done',
        ]);

        // Check if the 'is_done' checkbox was checked
        $validated['is_done'] = $request->has('is_done') || ($validated['status'] ?? 'pending') === 'done';

        $task->update($validated);

        return redirect()->route('tasks.index')->with('status', 'Task updated!');
    }

    public function destroy(Task $task)
    {
        abort_if($task->user_id !== Auth::id(), 403);
        
        $task->delete();

        return redirect()->route('tasks.index')->with('status', 'Task deleted!');
    }
}