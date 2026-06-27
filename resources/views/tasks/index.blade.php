@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-5">
    <div>
        <h2 class="fw-bold mb-0">Academic Overview</h2>
        <p class="text-muted">Manage your Kutaisi International University assignments</p>
    </div>
    <div class="text-end">
        <div class="h4 fw-bold accent-color mb-0">{{ now()->format('D, M d') }}</div>
        <div class="small text-muted">Welcome back, Student</div>
    </div>
</div>

<!-- Filters -->
<div class="mb-4">
    <form action="{{ route('tasks.index') }}" method="GET" class="row g-2">
        <div class="col-md-4">
            <div class="input-group">
                <span class="input-group-text bg-sidebar border-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control bg-sidebar border-0 text-light" placeholder="Search tasks..." value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-md-2">
            <select name="priority" class="form-select bg-sidebar border-0 text-light">
                <option value="">All Priorities</option>
                <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select bg-sidebar border-0 text-light">
                <option value="">All Statuses</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="done" {{ request('status') == 'done' ? 'selected' : '' }}>Done</option>
            </select>
        </div>
        <div class="col-md-auto ps-3">
            <button type="submit" class="btn btn-accent px-4">Filter</button>
            @if(request()->anyFilled(['search', 'priority', 'status']))
            <a href="{{ route('tasks.index') }}" class="btn btn-link text-muted text-decoration-none">Reset</a>
            @endif
        </div>
    </form>
</div>

<!--Tasks table -->
<div class="custom-card p-4 shadow">
    <div class="table-responsive">
        <table class="table table-dark table-hover mb-0" style="--bs-table-bg: transparent;">
            <thead>
                <tr class="text-muted border-secondary">
                    <th>PRIORITY</th>
                    <th>TASK</th>
                    <th>DEADLINE</th>
                    <th>STATUS</th>
                    <th class="text-end">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tasks as $task)
                <tr class="align-middle border-secondary" style="border-bottom: 1px solid rgba(255,255,255,0.05) !important;">
                    <td>
                        <span class="priority-badge priority-{{ $task->priority }}">
                            {{ $task->priority }}
                        </span>
                    </td>
                    <td>
                        <!-- Task Title & Description -->
                        <div class="fw-bold mb-0 text-white">{{ $task->title }}
                            
                            @if($task->attachment)
                            <a href="{{ asset('storage/' . $task->attachment) }}" target="_blank" class="ms-2 text-decoration-none accent-color" title="View Attachment">
                                <i class="bi bi-paperclip" style="font-size: 1.1rem;"></i>
                            </a>
                            @endif
                        </div>
                        <div class="task-desc mb-2">{{ Str::limit($task->description, 35) }}</div>



                        <!-- Displaying the Many-to-Many Associated Courses (New Change) -->
                        @if($task->courses->count() > 0)
                        <div class="d-flex flex-wrap gap-1 mt-1">
                            @foreach($task->courses as $course)
                            <span class="badge bg-secondary text-light" style="font-size: 0.65rem; background-color: rgba(255,255,255,0.08) !important; border: 1px solid rgba(255,255,255,0.15); font-weight: 500; letter-spacing: 0.5px;">
                                {{ $course->code }}
                            </span>
                            @endforeach
                        </div>
                        @endif
                    </td>
                    <td>
                        <span class="small accent-color">
                            <i class="bi bi-clock-history me-1"></i> {{ $task->deadline ?? 'No deadline' }}
                        </span>
                    </td>
                    <td>
                        <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-sm py-1 px-3 rounded-pill {{ $task->status == 'done' ? 'btn-done' : 'btn-pending' }}">
                                {{ ucfirst($task->status) }}
                            </button>
                        </form>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm text-light"><i class="bi bi-pencil-square"></i></a>
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm text-danger"><i class="bi bi-trash3"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection