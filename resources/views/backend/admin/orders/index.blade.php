{{-- <x-layouts.backend title="Manage Orders">
    <div class="container-fluid py-4">
        <!-- Header & Search -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 fw-bold mb-0">Order Management</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Orders</li>
                </ol>
            </nav>
        </div>

        <!-- Filters Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <form action="{{ route('admin.orders.index') }}" method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted">Order Number</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                            <input type="text" name="order_number" class="form-control border-start-0" placeholder="ORD-123..." value="{{ request('order_number') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold text-muted">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processed" {{ request('status') == 'processed' ? 'selected' : '' }}>Processed</option>
                            <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted">Date Range</label>
                        <div class="input-group">
                            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                            <span class="input-group-text">to</span>
                            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold text-muted">Customer</label>
                        <input type="text" name="customer" class="form-control" placeholder="Name or Email" value="{{ request('customer') }}">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100 fw-bold">Apply Filters</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Orders Table Card -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase">
                            <tr>
                                <th class="px-4 py-3 border-0">Order ID</th>
                                <th class="py-3 border-0">Customer</th>
                                <th class="py-3 border-0 text-center">Sub-Orders</th>
                                <th class="py-3 border-0">Total</th>
                                <th class="py-3 border-0">Status</th>
                                <th class="py-3 border-0">Date</th>
                                <th class="px-4 py-3 border-0 text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td class="px-4 py-3 fw-bold text-dark">#{{ $order->order_number }}</td>
                                    <td>
                                        <div class="fw-bold">{{ $order->customer->name }}</div>
                                        <div class="small text-muted">{{ $order->customer->email }}</div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary rounded-pill px-3">{{ $order->subOrders->count() }} vendors</span>
                                    </td>
                                    <td class="fw-bold text-primary">${{ number_format($order->total_amount, 2) }}</td>
                                    <td>
                                        @php
                                            $badgeClass = match($order->status) {
                                                'pending' => 'bg-warning text-dark',
                                                'cancelled' => 'bg-danger',
                                                'delivered' => 'bg-success',
                                                default => 'bg-primary'
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }} bg-opacity-10 text-{{ $order->status == 'pending' ? 'dark' : ($order->status == 'cancelled' ? 'danger' : ($order->status == 'delivered' ? 'success' : 'primary')) }} px-3 py-2 border border-{{ $order->status == 'pending' ? 'warning' : ($order->status == 'cancelled' ? 'danger' : ($order->status == 'delivered' ? 'success' : 'primary')) }} border-opacity-10">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="small text-muted">{{ $order->created_at->format('M d, Y H:i') }}</td>
                                    <td class="px-4 text-end">
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold shadow-sm">Details</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-5 text-center text-muted">
                                        <i class="bi bi-inbox fs-1 opacity-25 d-block mb-3"></i>
                                        <p class="mb-0">No orders found matching the criteria.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Scalable Pagination Footer -->
            <div class="card-footer bg-white py-3 px-4 border-top">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="small text-muted">
                        Showing {{ $orders->firstItem() ?? 0 }} to {{ $orders->lastItem() ?? 0 }} of {{ $orders->total() }} results
                    </div>
                    <div>
                        {{ $orders->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.backend> --}}


<x-layouts.backend title="Manage Orders">
    <div class="container-fluid py-4">
        <!-- Header & Search -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 fw-bold mb-0">Order Management</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Orders</li>
                </ol>
            </nav>
        </div>

        <!-- Filters Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <form action="{{ route('admin.orders.index') }}" method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted">Order Number</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                            <input type="text" name="order_number" class="form-control border-start-0" placeholder="ORD-123..." value="{{ request('order_number') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold text-muted">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processed" {{ request('status') == 'processed' ? 'selected' : '' }}>Processed</option>
                            <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted">Date Range</label>
                        <div class="input-group">
                            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                            <span class="input-group-text">to</span>
                            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold text-muted">Customer</label>
                        <input type="text" name="customer" class="form-control" placeholder="Name or Email" value="{{ request('customer') }}">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100 fw-bold">Apply Filters</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Orders Table Card -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase">
                            <tr>
                                <th class="px-4 py-3 border-0">Order ID</th>
                                <th class="py-3 border-0">Customer</th>
                                {{-- <th class="py-3 border-0 text-center">Sub-Orders</th> --}}
                                <th class="py-3 border-0">Total</th>
                                <th class="py-3 border-0">Status</th>
                                <th class="py-3 border-0">Date</th>
                                <th class="px-4 py-3 border-0 text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td class="px-4 py-3 fw-bold text-dark">#{{ $order->order_number }}</td>
                                    <td>
                                        <div class="fw-bold">{{ $order->customer->name }}</div>
                                        <div class="small text-muted">{{ $order->customer->email }}</div>
                                    </td>
                                    {{-- <td class="text-center">
                                        <span class="badge bg-secondary rounded-pill px-3">{{ $order->subOrders->count() }} vendors</span>
                                    </td> --}}
                                    <td class="fw-bold text-primary">${{ number_format($order->total_amount, 2) }}</td>
                                    <td>
                                        @php
                                            $badgeClass = match($order->status) {
                                                'pending' => 'bg-warning text-dark',
                                                'cancelled' => 'bg-danger',
                                                'delivered' => 'bg-success',
                                                default => 'bg-primary'
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }} bg-opacity-10 text-{{ $order->status == 'pending' ? 'dark' : ($order->status == 'cancelled' ? 'danger' : ($order->status == 'delivered' ? 'success' : 'primary')) }} px-3 py-2 border border-{{ $order->status == 'pending' ? 'warning' : ($order->status == 'cancelled' ? 'danger' : ($order->status == 'delivered' ? 'success' : 'primary')) }} border-opacity-10">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="small text-muted">{{ $order->created_at->format('M d, Y H:i') }}</td>
                                    <td class="px-4 text-end">
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold shadow-sm">Details</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-5 text-center text-muted">
                                        <i class="bi bi-inbox fs-1 opacity-25 d-block mb-3"></i>
                                        <p class="mb-0">No orders found matching the criteria.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Scalable Pagination Footer -->
            <div class="card-footer bg-white py-3 px-4 border-top">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="small text-muted">
                        Showing {{ $orders->firstItem() ?? 0 }} to {{ $orders->lastItem() ?? 0 }} of {{ $orders->total() }} results
                    </div>
                    <div>
                        {{ $orders->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.backend>
