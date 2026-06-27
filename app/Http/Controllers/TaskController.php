<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;
use App\Models\User;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // "with('courses')" eager loads the relationship
        $query = $user->tasks()->with('courses');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tasks = $query->latest()->get();
        return view('tasks.index', compact('tasks'));
    }

    // Pass all courses to the view
    public function create()
    {
        $courses = Course::all();
        return view('tasks.create', compact('courses'));
    }

    // Sync selected courses after creating the task
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'priority' => 'required|in:low,medium,high',
            'status' => 'required|in:pending,done',
            'deadline' => 'nullable|date',
            'description' => 'nullable|string',
            'courses' => 'nullable|array',
            'courses.*' => 'exists:courses,id',
            'attachment' => 'nullable|file|mimes:pdf,png,jpg,jpeg,zip|max:2048', // Max 2MB (Validation)
        ]);

        // Handle File Upload
        if ($request->hasFile('attachment')) {
            // Store the file in the "attachments" folder under public disk
            $path = $request->file('attachment')->store('attachments', 'public');
            $validated['attachment'] = $path;
        }

        $task = auth()->user()->tasks()->create($validated);

        if ($request->has('courses')) {
            $task->courses()->sync($request->courses);
        }

        return redirect()->route('tasks.index')->with('success', 'Task created with attachment!');
    }

    // Pass both the task and all courses
    public function edit(Task $task)
    {
        $courses = Course::all();
        return view('tasks.edit', compact('task', 'courses'));
    }

    // Sync selected courses on edit
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'priority' => 'required|in:low,medium,high',
            'status' => 'required|in:pending,done',
            'deadline' => 'nullable|date',
            'description' => 'nullable|string',
            'courses' => 'nullable|array',
            'courses.*' => 'exists:courses,id',
            'attachment' => 'nullable|file|mimes:pdf,png,jpg,jpeg,zip|max:2048',
        ]);

        // Handle File Upload on Update
        if ($request->hasFile('attachment')) {
            // Delete old file if it exists to save space
            if ($task->attachment) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($task->attachment);
            }

            $path = $request->file('attachment')->store('attachments', 'public');
            $validated['attachment'] = $path;
        }

        $task->update($validated);

        if ($request->has('courses')) {
            $task->courses()->sync($request->courses);
        } else {
            $task->courses()->detach();
        }

        return redirect()->route('tasks.index')->with('success', 'Task updated!');
    }
    
    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task deleted!');
    }

    public function toggleStatus(Task $task)
    {
        $task->status = ($task->status === 'pending') ? 'done' : 'pending';
        $task->save();

        return back();
    }
}
