@extends('frontend.layouts.app')

@section('title', 'Login - E-Shop')

@section('content')
<div class="container py-5 my-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-body p-4 p-lg-5">
                    <div class="text-center mb-4">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="bi bi-person-fill fs-3"></i>
                        </div>
                        <h2 class="fw-bold mb-1">Welcome Back</h2>
                        <p class="text-muted">Login to your account to continue</p>
                    </div>

                    <form action="{{ route('login.submit') }}" method="POST">
                        @csrf
                        <div class="form-floating mb-3">
                            <input type="email" name="email" class="form-control rounded-3 @error('email') is-invalid @enderror" id="email" placeholder="name@example.com" value="{{ old('email') }}" required autofocus>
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

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label text-muted small" for="remember">
                                    Remember me
                                </label>
                            </div>
                            <a href="#" class="text-primary text-decoration-none small fw-medium">Forgot password?</a>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-3 shadow-sm transition-transform hover-scale">
                            Sign In <i class="bi bi-arrow-right-short fs-5 ms-1"></i>
                        </button>

                        <div class="text-center mt-4 pt-3 border-top">
                            <p class="text-muted mb-0">Don't have an account? <a href="{{ route('register') }}" class="text-primary text-decoration-none fw-bold">Sign Up</a></p>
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
