@extends('layout')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="col-md-4">
        <div class="custom-card p-5 shadow">
            <div class="text-center mb-4">
                <h3 class="fw-bold accent-color">STUDENT LOGIN</h3>
                <p class="text-muted small">Access your KIU Task Manager</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-accent py-2">SIGN IN</button>
                </div>
            </form>
            <div class="text-center mt-4">
                <a href="{{ route('register') }}" class="small accent-color text-decoration-none">Create an account</a>
            </div>
        </div>
    </div>
</div>
@endsection