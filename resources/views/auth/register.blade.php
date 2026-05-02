@extends('layout')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="col-md-5">
        <div class="custom-card p-5 shadow">
            <div class="text-center mb-4">
                <h3 class="fw-bold accent-color">CREATE ACCOUNT</h3>
                <p class="text-muted small">Join the KIU Task Manager</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Confirm</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>
                @error('password') <small class="text-danger d-block mb-3">{{ $message }}</small> @enderror

                <div class="d-grid mt-3">
                    <button type="submit" class="btn btn-accent py-2">REGISTER</button>
                </div>
            </form>
            
            <!-- THE FIX: Link back to login -->
            <div class="text-center mt-4 border-top border-secondary pt-3">
                <p class="small text-muted mb-0">Already have an account? 
                    <a href="{{ route('login') }}" class="accent-color text-decoration-none fw-bold">Login Here</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection