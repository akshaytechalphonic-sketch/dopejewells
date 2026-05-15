@extends('frontend.layouts.app')

@section('title', 'Create Account - E-Shop')

@section('content')
<div class="container py-5 my-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-body p-4 p-lg-5">
                    <div class="text-center mb-4">
                        <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="bi bi-person-plus-fill fs-3"></i>
                        </div>
                        <h2 class="fw-bold mb-1">Create Account</h2>
                        <p class="text-muted">Join our community and start shopping</p>
                    </div>

                    <form action="{{ route('register.submit') }}" method="POST">
                        @csrf
                        <div class="form-floating mb-3">
                            <input type="text" name="name" class="form-control rounded-3 @error('name') is-invalid @enderror" id="name" placeholder="John Doe" value="{{ old('name') }}" required autofocus>
                            <label for="name">Full Name</label>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating mb-3">
                            <input type="email" name="email" class="form-control rounded-3 @error('email') is-invalid @enderror" id="email" placeholder="name@example.com" value="{{ old('email') }}" required>
                            <label for="email">Email address</label>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating mb-3">
                            <input type="password" name="password" class="form-control rounded-3 @error('password') is-invalid @enderror" id="password" placeholder="Password" required>
                            <label for="password">Password</label>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating mb-4">
                            <input type="password" name="password_confirmation" class="form-control rounded-3" id="password_confirmation" placeholder="Confirm Password" required>
                            <label for="password_confirmation">Confirm Password</label>
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-3 fw-bold rounded-3 shadow-sm transition-transform hover-scale">
                            Create Account <i class="bi bi-arrow-right-short fs-5 ms-1"></i>
                        </button>

                        <div class="text-center mt-4 pt-3 border-top">
                            <p class="text-muted mb-0">Already have an account? <a href="{{ route('login') }}" class="text-primary text-decoration-none fw-bold">Sign In</a></p>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <p class="text-muted small">&copy; {{ date('Y') }} E-Shop. All rights reserved.</p>
            </div>
        </div>
    </div>
</div>

<style>
    .transition-transform { transition: transform 0.2s ease; }
    .hover-scale:hover { transform: translateY(-2px); }
    .card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); }
</style>
@endsection
