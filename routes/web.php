<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskApiController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('tasks.index');
    }
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::resource('tasks', TaskController::class);
    Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggleStatus'])->name('tasks.toggle');
    Route::get('/api/tasks', [TaskApiController::class, 'index'])->name('api.tasks.index');
    Route::get('/api/tasks/{task}', [TaskApiController::class, 'show'])->name('api.tasks.show');
});

Route::get('/dashboard', function () {
    return redirect()->route('tasks.index');
})->name('dashboard');

require __DIR__ . '/auth.php';
