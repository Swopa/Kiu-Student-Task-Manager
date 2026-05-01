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
            <form action="{{ route('tasks.store') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">TASK TITLE</label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" 
                           placeholder="e.g. Networking Homework" value="{{ old('title') }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">DESCRIPTION</label>
                    <textarea name="description" class="form-control" rows="3" 
                              placeholder="Describe the task details...">{{ old('description') }}</textarea>
                </div>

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

                <div class="mb-4">
                    <label class="form-label text-muted small fw-bold">INITIAL STATUS</label>
                    <select name="status" class="form-select">
                        <option value="pending">Pending</option>
                        <option value="done">Done</option>
                    </select>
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