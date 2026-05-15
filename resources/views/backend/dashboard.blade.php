<x-layouts.backend title="Dashboard">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1 text-body-emphasis fw-bold">Overview</h4>
            <p class="text-muted small mb-0">Welcome back, here is what's happening with your store today.</p>
        </div>
        <div>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary shadow-sm"><i class="bi bi-plus-lg me-2"></i>New Product</a>
        </div>
    </div>



    <div class="row g-4 mb-4">
        <!-- Sales Card -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-muted fw-semibold mb-0">Total Sales</h6>
                        <div class="bg-primary-subtle text-primary rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="bi bi-currency-dollar fs-5"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-2">${{ number_format($metrics['totalSales'], 2) }}</h3>
                    <p class="text-muted small mb-0"><span class="text-success fw-medium"><i class="bi bi-arrow-up-short"></i>0%</span> since last month</p>
                </div>
            </div>
        </div>

        <!-- Orders Card -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-muted fw-semibold mb-0">Total Orders</h6>
                        <div class="bg-success-subtle text-success rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="bi bi-bag-check fs-5"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-2">{{ number_format($metrics['totalOrders']) }}</h3>
                    <p class="text-muted small mb-0"><span class="text-success fw-medium"><i class="bi bi-arrow-up-short"></i>0%</span> since last month</p>
                </div>
            </div>
        </div>

        <!-- Products Card -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-muted fw-semibold mb-0">Total Products</h6>
                        <div class="bg-warning-subtle text-warning rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="bi bi-box-seam fs-5"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-2">{{ number_format($metrics['totalProducts']) }}</h3>
                    <p class="text-muted small mb-0">Across all categories</p>
                </div>
            </div>
        </div>

        <!-- Alerts Card -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-muted fw-semibold mb-0">Low Stock Alerts</h6>
                        <div class="bg-danger-subtle text-danger rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="bi bi-exclamation-triangle fs-5"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-2 text-danger">{{ number_format($metrics['lowStockProducts']) }}</h3>
                    <p class="text-muted small mb-0">Variants needing restock</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional dynamic rows can go here (charts, recent orders table) -->
</x-layouts.backend>
