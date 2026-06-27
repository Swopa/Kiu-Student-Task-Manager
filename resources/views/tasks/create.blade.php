@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('tasks.index') }}" class="btn btn-outline-light border-0 me-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h2 class="fw-bold mb-0">Create New Task</h2>
        </div>

        <div class="custom-card p-4 shadow">
            @if ($errors->any())
            <div class="alert alert-danger border-0 mb-4" style="background-color: rgba(255, 76, 76, 0.2); color: #ff4c4c;">
                <ul class="mb-0 fw-bold small">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            
            <!-- ADDED: enctype="multipart/form-data" -->
            <form action="{{ route('tasks.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Title -->
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">TASK TITLE</label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                        placeholder="e.g. Networking Homework" value="{{ old('title') }}" required>
                    @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">DESCRIPTION</label>
                    <textarea name="description" class="form-control" rows="3"
                        placeholder="Describe the task details...">{{ old('description') }}</textarea>
                </div>

                <!-- Priority & Deadline -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted small fw-bold">PRIORITY</label>
                        <select name="priority" class="form-select">
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted small fw-bold">DEADLINE</label>
                        <input type="date" name="deadline" class="form-control" value="{{ old('deadline') }}">
                    </div>
                </div>

                <!-- Initial Status -->
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">INITIAL STATUS</label>
                    <select name="status" class="form-select">
                        <option value="pending">Pending</option>
                        <option value="done">Done</option>
                    </select>
                </div>

                <!-- Associated Courses -->
                <div class="mb-4">
                    <label class="form-label">Associated KIU Courses</label>
                    <div class="row g-2">
                        @foreach($courses as $course)
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="courses[]" value="{{ $course->id }}" id="course_{{ $user_id ?? $course->id }}">
                                <label class="form-check-label text-light small" for="course_{{ $course->id }}">
                                    {{ $course->code }} - {{ $task->name ?? $course->name }}
                                </label>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- NEW: File Upload Field -->
                <div class="mb-4">
                    <label class="form-label text-muted small fw-bold">ATTACHMENT (Syllabus / Assignment)</label>
                    <input type="file" name="deadline_file" class="form-control" style="background-color: var(--bg-dark) !important;">
                    <div class="small text-muted mt-1" style="font-size: 0.7rem;">Allowed files: PDF, PNG, JPG (Max 2MB)</div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-accent py-2 mt-2">
                        <i class="bi bi-plus-circle me-2"></i> Create Task
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection