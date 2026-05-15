<x-layouts.backend title="My Orders">
    <div class="container-fluid py-4">
        <div class="row align-items-center mb-4">
            <div class="col">
                <h2 class="fw-bold mb-1">My Orders</h2>
                <p class="text-muted mb-0">Manage and track your product sales ({{ $orders->total() }} total)</p>
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-primary border-2 rounded-pill px-4 fw-semibold" type="button"
                    data-bs-toggle="collapse" data-bs-target="#filterCollapse">
                    <i class="bi bi-funnel me-2"></i> Filters
                </button>
            </div>
        </div>

        <!-- Advanced Filters -->
        <div class="collapse {{ request()->anyFilled(['order_number', 'status', 'customer', 'date_from', 'date_to', 'min_total', 'max_total']) ? 'show' : '' }} mb-4"
            id="filterCollapse">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <form action="{{ route('seller.orders.index') }}" method="GET" id="filterForm">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-uppercase text-muted">Order Number</label>
                                <input type="text" name="order_number" class="form-control rounded-3"
                                    placeholder="Search ID..." value="{{ request('order_number') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-uppercase text-muted">Customer</label>
                                <input type="text" name="customer" class="form-control rounded-3"
                                    placeholder="Name or Email..." value="{{ request('customer') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-uppercase text-muted">Status</label>
                                <select name="status" class="form-select rounded-3">
                                    <option value="">All Statuses</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending
                                    </option>
                                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>
                                        Confirmed</option>
                                    <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>
                                        Processing</option>
                                    <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped
                                    </option>
                                    <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>
                                        Delivered</option>
                                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>
                                        Cancelled</option>
                                    <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>
                                        Returned</option>
                                    <option value="refunded" {{ request('status') == 'refunded' ? 'selected' : '' }}>
                                        Refunded</option>
                                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>
                                        Completed</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-uppercase text-muted">Date From</label>
                                <input type="date" name="date_from" class="form-control rounded-3"
                                    value="{{ request('date_from') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-uppercase text-muted">Date To</label>
                                <input type="date" name="date_to" class="form-control rounded-3"
                                    value="{{ request('date_to') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-uppercase text-muted">Min Total</label>
                                <input type="number" name="min_total" class="form-control rounded-3" placeholder="0.00"
                                    value="{{ request('min_total') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-uppercase text-muted">Max Total</label>
                                <input type="number" name="max_total" class="form-control rounded-3"
                                    placeholder="10000.00" value="{{ request('max_total') }}">
                            </div>
                            <div class="col-md-3 d-flex align-items-end gap-2">
                                <button type="submit" class="btn btn-primary rounded-3 w-100 fw-semibold">Apply
                                    Filters</button>
                                <a href="{{ route('seller.orders.index') }}" class="btn btn-light rounded-3 px-3"><i
                                        class="bi bi-arrow-counterclockwise"></i></a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Active Filters -->
        @if(request()->anyFilled(['order_number', 'status', 'customer', 'date_from', 'date_to', 'min_total', 'max_total']))
            <div class="mb-4 d-flex flex-wrap gap-2 align-items-center">
                <span class="text-muted small fw-bold text-uppercase me-2">Active Filters:</span>
                @foreach(request()->only(['order_number', 'status', 'customer', 'date_from', 'date_to', 'min_total', 'max_total']) as $key => $value)
                    @if($value)
                        <span
                            class="badge bg-white text-dark border shadow-sm px-3 py-2 rounded-pill d-flex align-items-center gap-2">
                            <span class="text-muted small text-capitalize">{{ str_replace('_', ' ', $key) }}:</span> {{ $value }}
                            <a href="{{ request()->fullUrlWithQuery([$key => null]) }}" class="text-danger text-decoration-none"><i
                                    class="bi bi-x-circle-fill"></i></a>
                        </span>
                    @endif
                @endforeach
                <a href="{{ route('seller.orders.index') }}"
                    class="text-primary small fw-bold text-decoration-none ms-2">Reset All</a>
            </div>
        @endif

        <!-- Data Table -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="ordersTable">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3" style="width: 40px;">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="selectAll">
                                    </div>
                                </th>
                                <th class="py-3">Order ID</th>
                                <th class="py-3">Customer</th>
                                <th class="py-3">Items</th>
                                <th class="py-3">Total</th>
                                <th class="py-3">Status</th>
                                <th class="py-3">Date</th>
                                <th class="py-3 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $subOrder)
                                <tr class="order-row" data-id="{{ $subOrder->id }}">
                                    <td class="ps-4">
                                        <div class="form-check">
                                            <input class="form-check-input row-checkbox" type="checkbox"
                                                value="{{ $subOrder->id }}">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold text-dark">#{{ $subOrder->order_number }}</span>
                                            <small class="text-muted opacity-75">Master:
                                                #{{ $subOrder->order->order_number }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-3 bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                                style="width: 32px; height: 32px; font-size: 0.8rem;">
                                                {{ substr($subOrder->order->customer->name, 0, 1) }}
                                            </div>
                                            <div class="d-flex flex-column">
                                                <span class="fw-medium">{{ $subOrder->order->customer->name }}</span>
                                                <small class="text-muted">{{ $subOrder->order->customer->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill bg-light text-dark border px-3">
                                            {{ $subOrder->items->count() }} items
                                        </span>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-dark">${{ number_format($subOrder->total, 2) }}</span>
                                    </td>
                                    <td>
                                        @php
                                            $statusClass = match ($subOrder->status) {
                                                'delivered', 'completed' => 'bg-success',
                                                'pending' => 'bg-warning',
                                                'confirmed' => 'bg-info',
                                                'processing' => 'bg-info',
                                                'shipped' => 'bg-primary',
                                                'cancelled', 'refunded' => 'bg-danger',
                                                'returned' => 'bg-secondary',
                                                default => 'bg-secondary'
                                            };
                                        @endphp
                                        <span
                                            class="badge {{ $statusClass }} bg-opacity-10 text-{{ str_replace('bg-', '', $statusClass) }} px-3 py-2 rounded-pill text-uppercase"
                                            style="font-size: 0.7rem; letter-spacing: 0.5px;">
                                            {{ ucfirst($subOrder->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="text-dark">{{ $subOrder->created_at->format('M d, Y') }}</span>
                                            <small class="text-muted">{{ $subOrder->created_at->format('h:i A') }}</small>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button
                                                class="btn btn-sm btn-light border rounded-circle p-2 dropdown-toggle-no-caret shadow-sm d-inline-flex align-items-center justify-content-center"
                                                type="button" data-bs-toggle="dropdown" aria-expanded="false"
                                                style="width: 32px; height: 32px;">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2">
                                                <li>
                                                    <a class="dropdown-item py-2 d-flex align-items-center"
                                                        href="{{ route('seller.orders.fulfillment', $subOrder->id) }}">
                                                        <i class="bi bi-truck me-2"></i> Fulfillment
                                                    </a>
                                                </li>
                                                <li>
                                                    <button type="button"
                                                        class="dropdown-item py-2 manage-items-btn d-flex align-items-center"
                                                        data-id="{{ $subOrder->id }}">
                                                        <i class="bi bi-list-check me-2 text-info"></i> Manage Items
                                                    </button>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item py-2 d-flex align-items-center"
                                                        href="{{ route('seller.orders.show', $subOrder->id) }}">
                                                        <i class="bi bi-eye me-2 text-primary"></i> View Details
                                                    </a>
                                                </li>
                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>
                                                <li>
                                                    @if($subOrder->status === 'cancelled' || $subOrder->status === 'delivered')
                                                        <button
                                                            class="dropdown-item py-2 d-flex align-items-center text-muted opacity-50 cursor-not-allowed"
                                                            disabled>
                                                            <i class="bi bi-slash-circle me-2"></i> Cancel Order
                                                        </button>
                                                    @else
                                                        <a class="dropdown-item py-2 d-flex align-items-center text-danger"
                                                            href="javascript:void(0)"
                                                            onclick="handleCancelOrder({{ $subOrder->id }})">
                                                            <i class="bi bi-x-circle me-2"></i> Cancel Order
                                                        </a>
                                                    @endif
                                                </li>

                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <div class="py-5">
                                            <i class="bi bi-inbox fs-1 d-block mb-3 opacity-25"></i>
                                            <h5 class="fw-bold">No orders found</h5>
                                            <p class="mb-0">Try adjusting your filters to find what you're looking for.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($orders->hasPages())
                <div class="card-footer bg-white border-top py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="small text-muted">
                            Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }} of {{ $orders->total() }} orders
                        </div>
                        <div>
                            {{ $orders->links() }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Modal for Managing Items -->
    <div class="modal fade" id="manageItemsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="modalOrderTitle">Manage Order #0000</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div id="modalLoading" class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                    <div id="modalContent" class="d-none">
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-muted small fw-bold text-uppercase">Items in this sub-order</span>
                                <span id="modalSubOrderStatus" class="badge rounded-pill px-3 py-2 text-uppercase"
                                    style="font-size: 0.7rem;">PENDING</span>
                            </div>
                            <div class="table-responsive rounded-3 border">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="ps-3 py-2 small fw-bold text-muted">Item</th>
                                            <th class="py-2 small fw-bold text-muted">Qty</th>
                                            <th class="py-2 small fw-bold text-muted">Price</th>
                                            <th class="py-2 small fw-bold text-muted">Status</th>
                                            <th class="py-2 text-end pe-3 small fw-bold text-muted">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="itemsTableBody">
                                        <!-- Populated via JS -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 d-flex justify-content-between">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-semibold"
                        data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-danger rounded-pill px-4 fw-semibold d-none"
                        id="cancelSubOrderBtn">
                        Cancel Entire Sub-Order
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Action Toolbar (Sticky Bottom) -->
    <div id="bulkActionToolbar" class="position-fixed bottom-0 start-50 translate-middle-x mb-4 z-1050 d-none"
        style="width: fit-content; max-width: 95%;">
        <div
            class="card border-0 shadow-lg rounded-pill bg-dark text-white px-2 px-md-4 py-2 border-top border-4 border-primary">
            <div class="card-body py-1 d-flex align-items-center gap-2 gap-md-4">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-primary rounded-circle p-2 d-none d-sm-inline-flex"
                        id="selectedCount">0</span>
                    <span class="fw-medium small d-none d-md-inline-block">Items Selected</span>
                    <span class="fw-medium small d-md-none" id="selectedCountMobile">0 Selected</span>
                </div>
                <div class="vr bg-white opacity-25 d-none d-sm-block"></div>
                <div class="d-flex gap-1 gap-md-2">
                    <button class="btn btn-sm btn-success rounded-pill px-2 px-md-3 bulk-action-btn"
                        data-action="approve" title="Approve">
                        <i class="bi bi-check-circle me-md-1"></i> <span class="d-none d-sm-inline">Approve</span>
                    </button>
                    <button class="btn btn-sm btn-danger rounded-pill px-2 px-md-3 bulk-action-btn" data-action="cancel"
                        title="Cancel">
                        <i class="bi bi-x-circle me-md-1"></i> <span class="d-none d-sm-inline">Cancel</span>
                    </button>
                </div>
                <div class="vr bg-white opacity-25 d-none d-sm-block"></div>
                <button class="btn btn-sm btn-link text-white text-decoration-none p-0 small" id="clearSelection">
                    Clear
                </button>
            </div>
        </div>
    </div>

    @push('styles')
        <style>
            .order-row:hover {
                background-color: rgba(var(--bs-primary-rgb), 0.02) !important;
            }

            .order-row.selected {
                background-color: rgba(var(--bs-primary-rgb), 0.05) !important;
            }

            .avatar-sm {
                transition: all 0.3s ease;
            }

            .order-row:hover .avatar-sm {
                transform: scale(1.1);
            }

            .form-check-input:checked {
                background-color: var(--bs-primary);
                border-color: var(--bs-primary);
            }

            /* Simple Premium Transitions */
            #bulkActionToolbar {
                transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275), opacity 0.3s ease;
            }

            #bulkActionToolbar.d-none {
                display: none !important;
            }

            .pagination {
                margin-bottom: 0;
            }

            .page-link {
                border-radius: 8px !important;
                margin: 0 2px;
                border: none;
                color: var(--bs-dark);
                font-weight: 500;
            }

            .page-item.active .page-link {
                background-color: var(--bs-primary);
                color: white;
                box-shadow: 0 4px 10px rgba(var(--bs-primary-rgb), 0.3);
            }

            .dropdown-toggle-no-caret::after {
                display: none !important;
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const selectAll = document.getElementById('selectAll');
                const rowCheckboxes = document.querySelectorAll('.row-checkbox');
                const bulkToolbar = document.getElementById('bulkActionToolbar');
                const selectedCountSpan = document.getElementById('selectedCount');
                const clearSelection = document.getElementById('clearSelection');
                const bulkActionBtns = document.querySelectorAll('.bulk-action-btn');

                // Modal elements
                const manageModal = new bootstrap.Modal(document.getElementById('manageItemsModal'));
                const manageBtns = document.querySelectorAll('.manage-items-btn');
                const modalLoading = document.getElementById('modalLoading');
                const modalContent = document.getElementById('modalContent');
                const itemsTableBody = document.getElementById('itemsTableBody');
                const modalOrderTitle = document.getElementById('modalOrderTitle');
                const modalSubOrderStatus = document.getElementById('modalSubOrderStatus');
                const cancelSubOrderBtn = document.getElementById('cancelSubOrderBtn');

                const selectedCountMobile = document.getElementById('selectedCountMobile');

                const updateToolbar = () => {
                    const checkedCount = document.querySelectorAll('.row-checkbox:checked').length;
                    if (checkedCount > 0) {
                        bulkToolbar.classList.remove('d-none');
                        if (selectedCountSpan) selectedCountSpan.textContent = checkedCount;
                        if (selectedCountMobile) selectedCountMobile.textContent = `${checkedCount} Selected`;
                    } else {
                        bulkToolbar.classList.add('d-none');
                    }
                };

                selectAll.addEventListener('change', () => {
                    rowCheckboxes.forEach(cb => {
                        cb.checked = selectAll.checked;
                        const row = cb.closest('tr');
                        if (cb.checked) row.classList.add('selected');
                        else row.classList.remove('selected');
                    });
                    updateToolbar();
                });

                rowCheckboxes.forEach(cb => {
                    cb.addEventListener('change', () => {
                        const row = cb.closest('tr');
                        if (cb.checked) row.classList.add('selected');
                        else row.classList.remove('selected');

                        selectAll.checked = Array.from(rowCheckboxes).every(c => c.checked);
                        updateToolbar();
                    });
                });

                clearSelection.addEventListener('click', () => {
                    rowCheckboxes.forEach(cb => {
                        cb.checked = false;
                        cb.closest('tr').classList.remove('selected');
                    });
                    selectAll.checked = false;
                    updateToolbar();
                });

                // Manage Items Modal Logic
                manageBtns.forEach(btn => {
                    btn.addEventListener('click', async () => {
                        const subOrderId = btn.dataset.id;
                        modalOrderTitle.textContent = `Manage Order #${btn.closest('tr').querySelector('.fw-bold').innerText.replace('#', '')}`;

                        modalLoading.classList.remove('d-none');
                        modalContent.classList.add('d-none');
                        manageModal.show();

                        try {
                            const response = await fetch(`/seller/orders/${subOrderId}/items`);
                            const data = await response.json();

                            if (data.success) {
                                itemsTableBody.innerHTML = '';
                                const subOrder = data.sub_order;

                                // Set suborder status badge
                                modalSubOrderStatus.textContent = subOrder.status.toUpperCase();
                                modalSubOrderStatus.className = `badge rounded-pill px-3 py-2 text-uppercase ${getStatusClass(subOrder.status)}`;

                                // Cancel suborder button visibility & state
                                if (subOrder.status === 'cancelled' || subOrder.status === 'delivered') {
                                    cancelSubOrderBtn.classList.add('d-none');
                                } else {
                                    cancelSubOrderBtn.classList.remove('d-none');
                                    cancelSubOrderBtn.onclick = () => handleCancelOrder(subOrderId);
                                }

                                data.items.forEach(item => {
                                    const row = document.createElement('tr');
                                    const isCancelled = item.status === 'cancelled';
                                    const isDelivered = subOrder.status === 'delivered';
                                    const isDisabled = isCancelled || isDelivered;

                                    row.innerHTML = `
                                                                                                                <td class="ps-3 py-3">
                                                                                                                    <div class="fw-medium">${item.variant.product.name}</div>
                                                                                                                    <small class="text-muted">${item.variant.name || 'Standard'}</small>
                                                                                                                </td>
                                                                                                                <td>${item.quantity}</td>
                                                                                                                <td>$${parseFloat(item.unit_price).toFixed(2)}</td>
                                                                                                                <td>
                                                                                                                    <span class="badge ${getStatusClass(item.status || subOrder.status)} bg-opacity-10 text-${getStatusColor(item.status || subOrder.status)} text-uppercase" style="font-size: 0.65rem;">
                                                                                                                        ${(item.status || subOrder.status).toUpperCase()}
                                                                                                                    </span>
                                                                                                                </td>
                                                                                                                <td class="text-end pe-3">
                                                                                                                    <button class="btn btn-sm ${isCancelled ? 'btn-light' : 'btn-outline-danger'} rounded-pill px-3" 
                                                                                                                        ${isDisabled ? 'disabled' : ''} 
                                                                                                                        onclick="handleCancelItem(${item.id})">
                                                                                                                        ${isCancelled ? 'Cancelled' : 'Cancel Item'}
                                                                                                                    </button>
                                                                                                                </td>
                                                                                                            `;
                                    itemsTableBody.appendChild(row);
                                });

                                modalLoading.classList.add('d-none');
                                modalContent.classList.remove('d-none');
                            }
                        } catch (error) {
                            console.error('Error fetching items:', error);
                        }
                    });
                });

                const getStatusClass = (status) => {
                    switch (status) {
                        case 'delivered': case 'completed': return 'bg-success text-success bg-opacity-10';
                        case 'pending': return 'bg-warning text-dark bg-opacity-10';
                        case 'confirmed': return 'bg-info text-info bg-opacity-10';
                        case 'processing': return 'bg-info text-info bg-opacity-10';
                        case 'shipped': return 'bg-primary text-primary bg-opacity-10';
                        case 'cancelled': case 'refunded': return 'bg-danger text-danger bg-opacity-10';
                        case 'returned': return 'bg-secondary text-secondary bg-opacity-10';
                        default: return 'bg-secondary text-secondary bg-opacity-10';
                    }
                };

                const getStatusColor = (status) => {
                    switch (status) {
                        case 'delivered': case 'completed': return 'success';
                        case 'pending': return 'dark';
                        case 'confirmed': return 'info';
                        case 'processing': return 'info';
                        case 'shipped': return 'primary';
                        case 'cancelled': case 'refunded': return 'danger';
                        case 'returned': return 'secondary';
                        default: return 'secondary';
                    }
                };

                window.handleCancelItem = async (itemId) => {
                    if (confirm('Are you sure you want to cancel this item?')) {
                        try {
                            const response = await fetch(`/seller/orders/item/${itemId}/cancel`, {
                                method: 'POST',
                                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                            });
                            const data = await response.json();
                            if (data.success) {
                                alert(data.message);
                                window.location.reload();
                            }
                        } catch (error) { console.error(error); }
                    }
                };

                window.handleCancelOrder = async (subOrderId) => {
                    if (confirm('Are you sure you want to cancel the entire sub-order?')) {
                        try {
                            const response = await fetch(`/seller/orders/${subOrderId}/cancel`, {
                                method: 'POST',
                                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                            });
                            const data = await response.json();
                            if (data.success) {
                                alert(data.message);
                                window.location.reload();
                            }
                        } catch (error) { console.error(error); }
                    }
                };

                bulkActionBtns.forEach(btn => {
                    btn.addEventListener('click', async () => {
                        const action = btn.dataset.action;
                        const selectedIds = Array.from(document.querySelectorAll('.row-checkbox:checked')).map(cb => cb.value);

                        if (selectedIds.length === 0) return;

                        if (confirm(`Are you sure you want to ${action} selected orders?`)) {
                            try {
                                const response = await fetch('{{ route("seller.orders.bulk-action") }}', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                    body: JSON.stringify({
                                        ids: selectedIds,
                                        action: action
                                    })
                                });

                                const data = await response.json();

                                if (data.success) {
                                    alert(data.message);
                                    window.location.reload();
                                } else {
                                    alert('Something went wrong. Please try again.');
                                }
                            } catch (error) {
                                console.error('Error:', error);
                                alert('An error occurred.');
                            }
                        }
                    });
                });
            });
        </script>
    @endpush
</x-layouts.backend>