<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskApiController extends Controller
{
    // REMOVED THE __CONSTRUCT METHOD entirely

    // 1. GET /api/tasks
    public function index()
    {
        $tasks = Auth::user()->tasks()->with('courses')->get();

        return response()->json([
            'success' => true,
            'count'   => $tasks->count(),
            'tasks'   => $tasks
        ], 200);
    }

    // 2. GET /api/tasks/{task}
    public function show(Task $task)
    {
        // Authorization check
        if ($task->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized action.'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'task'    => $task->load('courses')
        ], 200);
    }
}