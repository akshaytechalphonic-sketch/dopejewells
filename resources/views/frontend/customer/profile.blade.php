@extends('frontend.layouts.app')

@section('title', 'Account Settings - E-Shop')

@section('content')
<div class="bg-light py-4 border-bottom mb-5">
    <div class="container">
        <h1 class="display-6 fw-bold mb-1">Account Settings</h1>
        <p class="text-muted mb-0">Manage your personal information and security.</p>
    </div>
</div>

<div class="container mb-5 pb-5">
    <div class="row g-4">
        <!-- Sidebar Navigation -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="list-group list-group-flush py-2">
                    <a href="{{ route('customer.dashboard') }}" class="list-group-item list-group-item-action border-0 px-4 py-3 text-muted">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                    <a href="#" class="list-group-item list-group-item-action border-0 px-4 py-3 d-flex justify-content-between align-items-center text-muted">
                        <span><i class="bi bi-bag-check me-2"></i> My Orders</span>
                        <span class="badge bg-light text-dark rounded-pill border">0</span>
                    </a>
                    <a href="{{ route('customer.profile') }}" class="list-group-item list-group-item-action border-0 px-4 py-3 active">
                        <i class="bi bi-person-gear me-2"></i> Account Settings
                    </a>
                    <a href="{{ route('frontend.wishlist.index') }}" class="list-group-item list-group-item-action border-0 px-4 py-3 text-muted">
                        <i class="bi bi-heart me-2"></i> Wishlist
                    </a>
                    <div class="dropdown-divider mx-4"></div>
                    <form action="{{ route('logout') }}" method="POST" class="w-100">
                        @csrf
                        <button type="submit" class="list-group-item list-group-item-action border-0 px-4 py-3 text-danger bg-transparent border-0 text-start w-100">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-lg-5">
                <h4 class="fw-bold mb-4">Personal Information</h4>
                
                <form action="{{ route('customer.profile.update') }}" method="POST">
                    @csrf
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-bold small text-uppercase letter-spacing-1">Full Name</label>
                            <input type="text" name="name" id="name" class="form-control rounded-3 @error('name') is-invalid @enderror" value="{{ old('name', $customer->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-bold small text-uppercase letter-spacing-1">Email Address</label>
                            <input type="email" id="email" class="form-control rounded-3 bg-light" value="{{ $customer->email }}" readonly>
                            <div class="form-text">Email cannot be changed.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-bold small text-uppercase letter-spacing-1">Phone Number</label>
                            <input type="text" name="phone" id="phone" class="form-control rounded-3 @error('phone') is-invalid @enderror" value="{{ old('phone', $customer->phone) }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <h4 class="fw-bold mb-4 mt-5 pt-3 border-top">Security</h4>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-bold small text-uppercase letter-spacing-1">New Password</label>
                            <input type="password" name="password" id="password" class="form-control rounded-3 @error('password') is-invalid @enderror" placeholder="Leave blank to keep current">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label fw-bold small text-uppercase letter-spacing-1">Confirm New Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control rounded-3" placeholder="Confirm new password">
                        </div>
                    </div>

                    <div class="pt-3">
                        <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-sm">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .list-group-item.active { background-color: var(--bs-primary); border-color: var(--bs-primary); font-weight: 600; }
</style>
@endsection
