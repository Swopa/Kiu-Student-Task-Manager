@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('tasks.index') }}" class="btn btn-outline-light border-0 me-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h2 class="fw-bold mb-0">Edit Task</h2>
        </div>

        <div class="custom-card p-4 shadow border-top border-accent border-4">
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
            <form action="{{ route('tasks.update', $task) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Title -->
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">TASK TITLE</label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                        value="{{ old('title', $task->title) }}" required>
                    @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">DESCRIPTION</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $task->description) }}</textarea>
                </div>

                <!-- Priority & Deadline -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted small fw-bold">PRIORITY</label>
                        <select name="priority" class="form-select">
                            <option value="low" {{ $task->priority == 'low' ? 'selected' : '' }}>Low</option>
                            <option value="medium" {{ $task->priority == 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="high" {{ $task->priority == 'high' ? 'selected' : '' }}>High</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted small fw-bold">DEADLINE</label>
                        <input type="date" name="deadline" class="form-control" value="{{ old('deadline', $task->deadline) }}">
                    </div>
                </div>

                <!-- Status Dropdown -->
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">STATUS</label>
                    <select name="status" class="form-select">
                        <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="done" {{ $task->status == 'done' ? 'selected' : '' }}>Done</option>
                    </select>
                </div>

                <!-- Associated Courses -->
                <div class="mb-4">
                    <label class="form-label">Associated KIU Courses</label>
                    <div class="row g-2">
                        @foreach($courses as $course)
                        <div class="col-md-6">
                            <div class="form-check p-3 rounded bg-dark border border-secondary" style="margin-left: 0; padding-left: 2.5em !important;">
                                <input class="form-check-input" type="checkbox" name="courses[]" value="{{ $course->id }}" id="course_{{ $course->id }}"
                                    {{ $task->courses->contains($course->id) ? 'checked' : '' }}>
                                <label class="form-check-label text-light fw-normal text-none" for="course_{{ $course->id }}" style="text-transform: none !important; font-size: 0.85rem !important;">
                                    <strong>{{ $course->code }}</strong> - {{ $course->name }}
                                </label>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- NEW: File Upload Field (with current attachment display) -->
                <div class="mb-4">
                    <label class="form-label text-muted small fw-bold">ATTACHMENT (Syllabus / Assignment)</label>
                    
                    @if($task->attachment)
                        <div class="p-2 mb-2 rounded bg-dark border border-secondary d-flex justify-content-between align-items-center">
                            <span class="small text-muted"><i class="bi bi-paperclip accent-color"></i> Current file is saved</span>
                            <a href="{{ asset('storage/' . $task->attachment) }}" target="_blank" class="btn btn-sm btn-outline-light py-0">View Current</a>
                        </div>
                    @endif

                    <input type="file" name="attachment" class="form-control" style="background-color: var(--bg-dark) !important;">
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-accent py-2 mt-2 text-uppercase">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection