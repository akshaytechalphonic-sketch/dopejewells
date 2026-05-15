<x-layouts.backend title="My Shipments">
    <div class="container-fluid py-4">
        <div class="row align-items-center mb-4">
            <div class="col">
                <h2 class="fw-bold mb-1">My Shipments</h2>
                <p class="text-muted mb-0">Track and manage your sent products ({{ $shipments->total() }} total)</p>
            </div>
            <div class="col-auto d-flex gap-2">
                <button id="bulkDeliveredBtn" class="btn btn-success border-2 rounded-pill px-4 fw-bold shadow-sm d-none" type="button"
                    onclick="handleBulkDelivered()">
                    <i class="bi bi-check-circle me-1"></i> Mark Selected Delivered
                </button>
                <button class="btn btn-outline-primary border-2 rounded-pill px-4 fw-semibold" type="button"
                    data-bs-toggle="collapse" data-bs-target="#filterCollapse">
                    <i class="bi bi-funnel me-2"></i> Filters
                </button>
            </div>
        </div>

        <!-- Advanced Filters -->
        <div class="collapse {{ request()->anyFilled(['tracking_number', 'carrier', 'status', 'date_from', 'date_to']) ? 'show' : '' }} mb-4"
            id="filterCollapse">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <form action="{{ route('admin.shipments.index') }}" method="GET" id="filterForm">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-uppercase text-muted">Tracking #</label>
                                <input type="text" name="tracking_number" class="form-control rounded-3"
                                    placeholder="Search Tracking ID..." value="{{ request('tracking_number') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-uppercase text-muted">Carrier</label>
                                <input type="text" name="carrier" class="form-control rounded-3"
                                    placeholder="e.g. FedEx, BlueDart..." value="{{ request('carrier') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-uppercase text-muted">Status</label>
                                <select name="status" class="form-select rounded-3">
                                    <option value="">All Statuses</option>
                                    <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                    <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Returned</option>
                                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-muted text-uppercase">Date From</label>
                                <input type="date" name="date_from" class="form-control rounded-3" value="{{ request('date_from') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-muted text-uppercase">Date To</label>
                                <input type="date" name="date_to" class="form-control rounded-3" value="{{ request('date_to') }}">
                            </div>
                            <div class="col-md-3 d-flex align-items-end gap-2">
                                <button type="submit" class="btn btn-primary rounded-3 w-100 fw-semibold">Apply Filters</button>
                                <a href="{{ route('admin.shipments.index') }}" class="btn btn-light rounded-3 px-3"><i class="bi bi-arrow-counterclockwise"></i></a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Data Table -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="shipmentsTable">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3" style="width: 40px;">
                                    <div class="form-check">
                                        <input class="form-check-input select-all-checkbox" type="checkbox" id="selectAll">
                                    </div>
                                </th>
                                <th class="py-3">Tracking #</th>
                                <th class="py-3">Order info</th>
                                <th class="py-3">Customer</th>
                                <th class="py-3">Product</th>
                                <th class="py-3">Carrier</th>
                                <th class="py-3">Status</th>
                                <th class="py-3">Shipped Date</th>
                                <th class="py-3 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($shipments as $shipment)
                                <tr>
                                    <td class="ps-4">
                                        <div class="form-check">
                                            <input class="form-check-input shipment-checkbox" type="checkbox" value="{{ $shipment->id }}" 
                                                {{ $shipment->status == 'delivered' ? 'disabled' : '' }}>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-dark">{{ $shipment->tracking_number }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold text-primary">#{{ $shipment->order->order_number }}</span>
                                            <small class="text-muted">Item: #{{ $shipment->order_item_id }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="d-flex flex-column">
                                                <span class="fw-medium">{{ $shipment->order->customer->name }}</span>
                                                <small class="text-muted">{{ $shipment->order->customer->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if($shipment->item->variant->product->galleries->first())
                                                <img src="{{ asset('storage/' . $shipment->item->variant->product->galleries->first()->image_url) }}" 
                                                     class="rounded shadow-xs" style="width: 32px; height: 32px; object-fit: cover;">
                                            @endif
                                            <div class="d-flex flex-column" style="max-width: 150px;">
                                                <span class="fw-bold small text-truncate">{{ $shipment->item->variant->product->name }}</span>
                                                <small class="text-muted" style="font-size: 0.7rem;">SKU: {{ $shipment->item->variant->sku }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border px-3">
                                            {{ $shipment->carrier }}
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $statusClass = match ($shipment->status) {
                                                'delivered' => 'bg-success',
                                                'shipped' => 'bg-primary',
                                                'cancelled' => 'bg-danger',
                                                'returned' => 'bg-warning',
                                                default => 'bg-secondary'
                                            };
                                        @endphp
                                        <span class="badge {{ $statusClass }} bg-opacity-10 text-{{ str_replace('bg-', '', $statusClass) }} px-3 py-2 rounded-pill text-uppercase"
                                            style="font-size: 0.7rem; letter-spacing: 0.5px;">
                                            {{ ucfirst($shipment->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="text-dark">{{ $shipment->shipped_at ? $shipment->shipped_at->format('M d, Y') : 'N/A' }}</span>
                                            <small class="text-muted">{{ $shipment->shipped_at ? $shipment->shipped_at->format('h:i A') : '' }}</small>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light border rounded-circle p-2 dropdown-toggle-no-caret" type="button" data-bs-toggle="dropdown">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2">
                                                <li>
                                                    <a class="dropdown-item py-2 d-flex align-items-center" href="{{ route('admin.shipments.show', $shipment->id) }}">
                                                        <i class="bi bi-eye me-2 text-primary"></i> View Details
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item py-2 d-flex align-items-center" href="{{ route('admin.orders.show', $shipment->item->order_id) }}">
                                                        <i class="bi bi-receipt me-2 text-info"></i> View Order
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <div class="py-5">
                                            <i class="bi bi-truck fs-1 d-block mb-3 opacity-25"></i>
                                            <h5 class="fw-bold">No shipments found</h5>
                                            <p class="mb-0">You haven't shipped any products yet or check your filters.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($shipments->hasPages())
                <div class="card-footer bg-white border-top py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="small text-muted">
                            Showing {{ $shipments->firstItem() }} to {{ $shipments->lastItem() }} of {{ $shipments->total() }} shipments
                        </div>
                        <div>
                            {{ $shipments->links() }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const selectAll = document.getElementById('selectAll');
                const checkboxes = document.querySelectorAll('.shipment-checkbox:not(:disabled)');
                const bulkBtn = document.getElementById('bulkDeliveredBtn');

                if (selectAll) {
                    selectAll.addEventListener('change', function() {
                        checkboxes.forEach(cb => cb.checked = this.checked);
                        toggleBulkBtn();
                    });
                }

                checkboxes.forEach(cb => {
                    cb.addEventListener('change', toggleBulkBtn);
                });

                function toggleBulkBtn() {
                    const checkedCount = document.querySelectorAll('.shipment-checkbox:checked').length;
                    if (checkedCount > 0) {
                        bulkBtn.classList.remove('d-none');
                    } else {
                        bulkBtn.classList.add('d-none');
                    }
                }
            });

            function handleBulkDelivered() {
                const selectedIds = Array.from(document.querySelectorAll('.shipment-checkbox:checked')).map(cb => cb.value);
                
                if (selectedIds.length === 0) return;

                if (!confirm(`Are you sure you want to mark ${selectedIds.length} shipments as delivered?`)) return;

                const btn = document.getElementById('bulkDeliveredBtn');
                const originalContent = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';

                fetch("{{ route('admin.shipments.bulk-delivered') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ ids: selectedIds })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        window.location.reload();
                    } else {
                        alert('Error: ' + data.message);
                        btn.disabled = false;
                        btn.innerHTML = originalContent;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred. Please try again.');
                    btn.disabled = false;
                    btn.innerHTML = originalContent;
                });
            }
        </script>
    @endpush

    @push('styles')
        <style>
            .dropdown-toggle-no-caret::after {
                display: none !important;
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
            .cursor-pointer {
                cursor: pointer;
            }
            #shipmentsTable thead th {
                font-size: 0.75rem;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                font-weight: 700;
                color: #6c757d;
            }
        </style>
    @endpush
</x-layouts.backend>
