@extends('frontend.layouts.app')

@section('title', 'My Dashboard - E-Shop')

@section('content')
<div class="bg-white py-5 border-bottom mb-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="display-6 fw-bold mb-1 font-serif">My Dashboard</h1>
                <p class="text-muted mb-0 font-serif">Welcome back, <span class="text-dark fw-bold">{{ $customer->name }}</span>!</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('home') }}" class="btn btn-outline-dark rounded-0 px-4 font-serif text-uppercase letter-spacing-1" style="font-size: 0.8rem;">Continue Shopping</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-dark rounded-0 px-4 shadow-sm font-serif text-uppercase letter-spacing-1" style="font-size: 0.8rem;">Logout</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="container mb-5 pb-5">
   

    <div class="row g-4">
        <!-- Sidebar Navigation -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-0 position-sticky border-end" style="top: 100px;">
                <div class="list-group list-group-flush py-2 font-serif">
                    <a href="{{ route('customer.dashboard') }}" class="list-group-item list-group-item-action border-0 px-4 py-3 active border-start border-dark border-4">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                    <a href="#" class="list-group-item list-group-item-action border-0 px-4 py-3 d-flex justify-content-between align-items-center text-muted hover-gold transition">
                        <span><i class="bi bi-bag-check me-2"></i> My Orders</span>
                        <span class="badge bg-dark rounded-0 px-3">{{ $stats['total_orders'] }}</span>
                    </a>
                    <a href="{{ route('customer.profile') }}" class="list-group-item list-group-item-action border-0 px-4 py-3 text-muted hover-gold transition">
                        <i class="bi bi-person-gear me-2"></i> Account Settings
                    </a>
                    <a href="{{ route('customer.addresses.index') }}" class="list-group-item list-group-item-action border-0 px-4 py-3 text-muted hover-gold transition">
                        <i class="bi bi-geo-alt me-2"></i> Addresses
                    </a>
                    <a href="{{ route('frontend.wishlist.index') }}" class="list-group-item list-group-item-action border-0 px-4 py-3 text-muted hover-gold transition">
                        <i class="bi bi-heart me-2"></i> Wishlist
                    </a>
                    <div class="dropdown-divider mx-4 my-2"></div>
                    <form action="{{ route('logout') }}" method="POST" class="w-100">
                        @csrf
                        <button type="submit" class="list-group-item list-group-item-action border-0 px-4 py-3 text-dark bg-transparent border-0 text-start w-100 hover-gold transition">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="col-lg-9">
            <!-- Stats Grid -->
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-0 p-4 h-100 transition-all hover-translate-y">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-light text-dark rounded-0 border d-flex align-items-center justify-content-center shadow-sm" style="width: 60px; height: 60px;">
                                <i class="bi bi-bag-heart fs-3"></i>
                            </div>
                            <div>
                                <div class="text-muted small fw-bold text-uppercase letter-spacing-1 mb-1 font-serif">Total Orders</div>
                                <h3 class="fw-bold mb-0 counter-value font-serif">{{ $stats['total_orders'] }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-0 p-4 h-100 transition-all hover-translate-y">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-light text-dark rounded-0 border d-flex align-items-center justify-content-center shadow-sm" style="width: 60px; height: 60px;">
                                <i class="bi bi-wallet2 fs-3"></i>
                            </div>
                            <div>
                                <div class="text-muted small fw-bold text-uppercase letter-spacing-1 mb-1 font-serif">Total Spent</div>
                                <h3 class="fw-bold mb-0 font-serif">${{ number_format($stats['total_spent'], 2) }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-0 p-4 h-100 transition-all hover-translate-y border-start border-secondary border-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-light text-secondary rounded-0 border d-flex align-items-center justify-content-center shadow-sm" style="width: 60px; height: 60px;">
                                <i class="bi bi-clock-history fs-3"></i>
                            </div>
                            <div>
                                <div class="text-muted small fw-bold text-uppercase letter-spacing-1 mb-1 font-serif">Pending</div>
                                <h3 class="fw-bold mb-0 font-serif">{{ $stats['pending_orders'] }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Orders Section -->
            <div class="card border-0 shadow-sm rounded-0 mb-5">
                <div class="card-header bg-white py-4 px-4 border-bottom-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 font-serif"><i class="bi bi-journal-text me-2 text-dark"></i>Recent Orders</h5>
                    <a href="#" class="btn btn-sm btn-outline-dark rounded-0 px-3 font-serif text-uppercase letter-spacing-1 hover-gold transition" style="font-size: 0.75rem;">View History</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-muted small text-uppercase font-serif letter-spacing-1">
                                <tr>
                                    <th class="px-4 py-3 border-0">Order ID</th>
                                    <th class="py-3 border-0">Date</th>
                                    <th class="py-3 border-0">Total</th>
                                    <th class="py-3 border-0">Status</th>
                                    <th class="px-4 py-3 border-0 text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody class="font-serif">
                                @forelse($recentOrders as $order)
                                    <tr class="transition-all hover-bg-light">
                                        <td class="px-4 py-3 fw-bold text-dark">#{{ $order->order_number }}</td>
                                        <td class="text-muted small">{{ $order->created_at->format('M d, Y') }}</td>
                                        <td class="fw-bold text-dark">${{ number_format($order->total_amount, 2) }}</td>
                                        <td>
                                            @php
                                                $subOrderStatuses = $order->subOrders->groupBy('status');
                                            @endphp
                                            <div class="d-flex flex-wrap gap-1">
                                                @foreach($subOrderStatuses as $status => $group)
                                                    <span class="badge @if($status=='cancelled') bg-danger @elseif($status=='delivered') bg-dark @elseif($status=='pending') bg-secondary @else bg-light text-dark border @endif px-2 py-1 small rounded-0">
                                                        {{ count($group) }}x {{ ucfirst($status) }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        </td>
                                        <td class="px-4 text-end">
                                            <a href="{{ route('customer.orders.show', $order->order_number) }}" class="btn btn-sm btn-outline-dark rounded-0 px-4 font-serif text-uppercase letter-spacing-1 transition hover-gold" style="font-size: 0.75rem;">Track</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-5 text-center text-muted">
                                            <div class="py-5">
                                                <i class="bi bi-inbox fs-1 opacity-25 d-block mb-3"></i>
                                                <p class="mb-4 font-serif">No orders found in your history.</p>
                                                <a href="{{ route('frontend.products.index') }}" class="btn btn-dark rounded-0 px-5 font-serif text-uppercase letter-spacing-1">Start Shopping Now</a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-0 p-4 h-100 border-top border-dark border-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold mb-0 font-serif">Profile Overview</h5>
                            <a href="{{ route('customer.profile') }}" class="btn btn-sm btn-outline-dark rounded-0" style="width: 32px; height: 32px; padding: 0; display: flex; align-items: center; justify-content: center;"><i class="bi bi-pencil-fill small"></i></a>
                        </div>
                        <div class="d-flex align-items-center gap-3 mb-1">
                            <div class="bg-light rounded-0 border d-flex align-items-center justify-content-center shadow-sm" style="width: 60px; height: 60px;">
                                <i class="bi bi-person fs-2 text-dark"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1 font-serif">{{ $customer->name }}</h6>
                                <p class="text-muted small mb-0 font-serif">{{ $customer->email }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-0 p-4 h-100">
                        <h5 class="fw-bold mb-3 font-serif d-flex align-items-center gap-2">
                            <i class="bi bi-geo-alt text-dark"></i> Saved Addresses
                        </h5>
                        <p class="text-muted small mb-4 font-serif">Manage your shipping and billing addresses for a faster, seamless checkout experience.</p>
                        <a href="{{ route('customer.addresses.index') }}" class="btn btn-dark rounded-0 px-4 font-serif text-uppercase letter-spacing-1 transition hover-gold" style="font-size: 0.8rem;">Manage Addresses</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .transition-all { transition: all 0.3s ease; }
    .hover-translate-y:hover { transform: translateY(-8px); box-shadow: 0 1rem 3rem rgba(0,0,0,0.1) !important; }
    .hover-bg-light:hover { background-color: #fafafa; }
    .letter-spacing-1 { letter-spacing: 0.1em; }
    .list-group-item.active { 
        background-color: #fafafa; 
        color: var(--bs-dark) !important;
        font-weight: 700; 
    }
    .hover-gold:hover { color: var(--secondary-color) !important; }
    .counter-value { font-size: 2.2rem; line-height: 1; }
</style>
@endsection
