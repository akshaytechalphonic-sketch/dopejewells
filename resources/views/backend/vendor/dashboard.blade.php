<x-layouts.backend title="Seller Dashboard">
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Seller Dashboard</h2>
            <p class="text-muted">Welcome back, {{ Auth::guard('seller')->user()->store->name ?? Auth::guard('seller')->user()->name }}!</p>
        </div>
        <div>
            <span class="badge {{ Auth::guard('seller')->user()->status == 'active' ? 'bg-success' : 'bg-warning' }} px-3 py-2">
                Status: {{ ucfirst(Auth::guard('seller')->user()->status) }}
            </span>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="bi bi-box-seam fs-4"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-0">{{ $stats['total_products'] }}</h3>
                        <p class="text-muted small mb-0">Total Products</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="bi bi-cart-check fs-4"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-0">{{ $stats['total_orders'] }}</h3>
                        <p class="text-muted small mb-0">Total Orders</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="bi bi-currency-dollar fs-4"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-0">${{ number_format($stats['total_sales'], 2) }}</h3>
                        <p class="text-muted small mb-0">Total Revenue</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="bi bi-check2-circle fs-4"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-0">{{ $stats['active_products'] }}</h3>
                        <p class="text-muted small mb-0">Active Products</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h5 class="fw-bold mb-4">Recent Products</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(\App\Models\Product::where('vendor_id', Auth::guard('seller')->id())->latest()->take(5)->get() as $product)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($product->galleries->first())
                                            <img src="{{ asset('storage/'.$product->galleries->first()->image_url) }}" class="rounded" style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="bi bi-image text-muted"></i>
                                            </div>
                                        @endif
                                        <span class="fw-medium">{{ $product->name }}</span>
                                    </div>
                                </td>
                                <td>{{ $product->categories->first()->name ?? 'N/A' }}</td>
                                <td>${{ number_format($product->base_price, 2) }}</td>
                                <td>
                                    <span class="badge {{ $product->status == 'active' ? 'bg-success' : 'bg-secondary' }}">
                                        {{ ucfirst($product->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">No products found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-4">
             <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h5 class="fw-bold mb-4">Shop Quick Actions</h5>
                <div class="d-grid gap-3">
                    <a href="{{ route('seller.products.create') }}" class="btn btn-primary py-3 rounded-3 fw-bold">
                        <i class="bi bi-plus-lg me-2"></i> Add New Product
                    </a>
                    <a href="{{ route('seller.products.index') }}" class="btn btn-outline-primary py-3 rounded-3 fw-bold">
                        <i class="bi bi-box-seam me-2"></i> Manage Products
                    </a>
                    <a href="{{ route('seller.profile.edit') }}" class="btn btn-outline-secondary py-3 rounded-3 fw-bold">
                        <i class="bi bi-gear me-2"></i> Shop Settings
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
</x-layouts.backend>
