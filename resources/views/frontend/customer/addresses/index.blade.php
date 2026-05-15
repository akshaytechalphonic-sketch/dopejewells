@extends('frontend.layouts.app')

@section('title', 'Manage Addresses - E-Shop')

@section('content')
<div class="bg-light py-4 border-bottom mb-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="display-6 fw-bold mb-1">My Addresses</h1>
                <p class="text-muted mb-0">Manage your shipping and billing addresses.</p>
            </div>
            <a href="{{ route('customer.addresses.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
                <i class="bi bi-plus-lg me-2"></i> Add New Address
            </a>
        </div>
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
                    <a href="{{ route('customer.profile') }}" class="list-group-item list-group-item-action border-0 px-4 py-3 text-muted">
                        <i class="bi bi-person-gear me-2"></i> Account Settings
                    </a>
                    <a href="{{ route('customer.addresses.index') }}" class="list-group-item list-group-item-action border-0 px-4 py-3 active">
                        <i class="bi bi-geo-alt me-2"></i> Addresses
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
            @if($addresses->isEmpty())
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
                    <div class="mb-4">
                        <i class="bi bi-geo fs-1 text-muted opacity-25"></i>
                    </div>
                    <h4 class="fw-bold">No addresses found</h4>
                    <p class="text-muted mb-4">Please add a shipping or billing address for a faster checkout experience.</p>
                    <a href="{{ route('customer.addresses.create') }}" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-sm">Add Your First Address</a>
                </div>
            @else
                <div class="row g-4">
                    @foreach($addresses as $address)
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm rounded-4 h-100 @if($address->is_default) border-start border-primary border-4 @endif">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-geo-alt text-primary fs-4"></i>
                                            @if($address->is_default)
                                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill small">Default</span>
                                            @endif
                                        </div>
                                        <div class="dropdown">
                                            <button class="btn btn-link link-secondary p-0" type="button" data-bs-toggle="dropdown">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                                                <li><a class="dropdown-item py-2" href="{{ route('customer.addresses.edit', $address->id) }}"><i class="bi bi-pencil me-2"></i> Edit</a></li>
                                                @if(!$address->is_default)
                                                    <li>
                                                        <form action="{{ route('customer.addresses.set-default', $address->id) }}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="dropdown-item py-2"><i class="bi bi-check-circle me-2"></i> Set as Default</button>
                                                        </form>
                                                    </li>
                                                @endif
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <form action="{{ route('customer.addresses.destroy', $address->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this address?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item py-2 text-danger"><i class="bi bi-trash me-2"></i> Delete</button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    
                                    <p class="mb-1 fw-bold fs-5">{{ $address->full_name }}</p>
                                    <p class="mb-1 small text-muted">{{ $address->phone }}</p>
                                    <p class="mb-1 text-muted">{{ $address->street }}</p>
                                    <p class="mb-3 text-muted">{{ $address->city }}, {{ $address->state?->name }} {{ $address->postal_code }}</p>
                                    <p class="mb-0 text-uppercase small fw-bold letter-spacing-1 text-muted">{{ $address->country?->name }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

<style>
    .list-group-item.active { background-color: var(--bs-primary); border-color: var(--bs-primary); font-weight: 600; }
    .bg-primary-subtle { background-color: rgba(13, 110, 253, 0.1) !important; }
</style>
