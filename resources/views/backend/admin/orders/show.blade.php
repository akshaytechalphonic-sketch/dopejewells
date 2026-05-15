<x-layouts.backend title="Order Details #{{ $order->order_number }}">
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.orders.index') }}">Orders</a></li>
                        <li class="breadcrumb-item active">#{{ $order->order_number }}</li>
                    </ol>
                </nav>
                <h1 class="h3 fw-bold mb-0">Order #{{ $order->order_number }}</h1>
            </div>
            <div class="d-flex gap-3 align-items-center">
                <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="d-flex gap-2 align-items-center">
                    @csrf
                    <select name="status" class="form-select form-select-sm" style="width: 150px;">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm">Update Status</button>
                </form>
                <span class="badge @if($order->status=='cancelled') bg-danger @elseif($order->status=='delivered') bg-success @elseif($order->status=='pending') bg-warning text-dark @else bg-primary @endif px-3 py-2 fs-6">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left Column: Shipments (Sub-Orders) -->
            <div class="col-lg-8">
                <h5 class="fw-bold mb-3"><i class="bi bi-box-seam me-2 text-primary"></i>Shipment Packages</h5>
                
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 border-start border-4 @if($order->status=='cancelled') border-danger @elseif($order->status=='delivered') border-success @else border-primary @endif">
                    <div class="card-header bg-white border-bottom-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="fw-bold mb-0">Order Items</h6>
                        </div>
                    </div>
                    
                    <div class="card-body px-4">
                        <div class="table-responsive">
                            <table class="table table-sm table-borderless align-middle mb-0">
                                <thead class="text-muted small">
                                    <tr>
                                        <th>Product</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-end">Unit Price</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-end">Total</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr>
                                            <td class="py-2">
                                                <div class="d-flex align-items-center gap-2">
                                                    @if($item->variant->product->galleries->first())
                                                        <img src="{{ asset('storage/'.$item->variant->product->galleries->first()->image_url) }}" class="rounded shadow-xs" style="width: 40px; height: 40px; object-fit: cover;">
                                                    @endif
                                                    <div>
                                                        <div class="fw-bold small">{{ $item->variant->product->name }}</div>
                                                        <div class="text-muted" style="font-size: 0.75rem;">SKU: {{ $item->variant->sku }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">{{ $item->quantity }}</td>
                                            <td class="text-end small">${{ number_format($item->unit_price, 2) }}</td>
                                            <td class="text-center">
                                                <span class="badge @if($item->status=='cancelled') bg-danger @elseif($item->status=='delivered') bg-success @elseif($item->status=='pending') bg-warning text-dark @else bg-primary @endif bg-opacity-10 text-{{ $item->status=='pending'?'dark':($item->status=='cancelled'?'danger':($item->status=='delivered'?'success':'primary')) }} px-2 py-1 border">
                                                    {{ ucfirst($item->status) }}
                                                </span>
                                            </td>
                                            <td class="text-end ">${{ number_format($item->unit_price * $item->quantity, 2) }}</td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3"
                                                        data-bs-toggle="modal" data-bs-target="#itemStatusModal"
                                                        data-item-name="{{ $item->variant->product->name }}"
                                                        data-item-status="{{ ucfirst($item->status) }}"
                                                        data-item-id="{{ $item->id }}">
                                                    <i class="bi bi-info-circle me-1"></i> Status
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Order Info -->
            <div class="col-lg-4">
                <!-- Customer Details -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                            <i class="bi bi-person text-primary"></i> Customer Info
                        </h6>
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="bi bi-person-fill fs-4"></i>
                            </div>
                            <div>
                                <div class="fw-bold">{{ $order->customer->name }}</div>
                                <div class="small text-muted">{{ $order->customer->email }}</div>
                            </div>
                        </div>
                        <div class="small text-muted py-2 border-top">
                            <i class="bi bi-telephone me-2"></i> {{ $order->customer->phone ?? 'N/A' }}
                        </div>
                        <div class="small text-muted py-2">
                            <i class="bi bi-calendar-event me-2"></i> Registered: {{ $order->customer->created_at->format('M Y') }}
                        </div>
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                            <i class="bi bi-geo-alt text-danger"></i> Shipping Address
                        </h6>
                       @if($order->shippingAddress)
                            <div class="fw-bold mb-1">
                                {{ $order->shippingAddress->full_name ?? Auth::guard('buyer')->user()->name }}
                            </div>
                            <div class="small text-muted mb-3">{{ $order->shippingAddress->phone }}</div>
                            <div class="small lh-sm text-dark">
                                {{ $order->shippingAddress->street }},<br>
                                {{ $order->shippingAddress->city }},
                                {{ $order->shippingAddress->state?->name ?? $order->shippingAddress->state_name }}
                                {{ $order->shippingAddress->postal_code }}<br>
                                {{ $order->shippingAddress->country?->name ?? $order->shippingAddress->country_name }}
                            </div>
                        @else
                            <p class="text-muted small mb-0">No address details available.</p>
                        @endif
                    </div>
                </div>

                <!-- Order Totals -->
                <div class="card border-0 shadow-sm rounded-4 bg-primary text-white overflow-hidden">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-4 opacity-75">Master Order Summary</h6>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="opacity-75">Items Total</span>
                            <span>${{ number_format($order->total_amount - 10, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 border-bottom border-white border-opacity-25 pb-3">
                            <span class="opacity-75">Global Shipping</span>
                            <span>$10.00</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="fw-bold mb-0">Total Amount</h4>
                            <h6 class="fw-bold mb-0">${{ number_format($order->total_amount, 2) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Item Status Modal -->
    <div class="modal fade" id="itemStatusModal" tabindex="-1" aria-labelledby="itemStatusModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title fw-bold" id="itemStatusModalLabel">Item Fulfillment Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="text-muted small text-uppercase fw-bold mb-1 d-block">Product</label>
                        <h6 class="fw-bold mb-0" id="modalItemName"></h6>
                    </div>
                    <div class="mb-4">
                        <label class="text-muted small text-uppercase fw-bold mb-1 d-block">Current Status</label>
                        <span id="modalItemStatus" class="badge px-3 py-2"></span>
                    </div>

                    <div id="statusUpdateCard" class="card border-0 bg-light rounded-4 mt-4">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3">Update Fulfillment Status</h6>
                            <form id="itemStatusForm" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-muted text-uppercase">Status</label>
                                    <select name="status" id="modalStatusSelect" class="form-select" onchange="toggleItemTrackingFields(this.value)">
                                        <option value="pending" disabled>Pending</option>
                                        <option value="confirmed" >Confirmed</option>
                                        <option value="processing">Processing</option>
                                        <option value="shipped">Shipped</option>
                                        <option value="delivered">Delivered</option>
                                    </select>
                                </div>
                                <div id="itemTrackingFields" class="d-none">
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold text-muted text-uppercase">Carrier</label>
                                        <input type="text" name="carrier" class="form-control" placeholder="e.g. FedEx, BlueDart">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold text-muted text-uppercase">Tracking Number</label>
                                        <input type="text" name="tracking_number" class="form-control" placeholder="e.g. 1Z999AA10123456784">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 rounded-pill">Update Status</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function toggleItemTrackingFields(status) {
            const fields = document.getElementById('itemTrackingFields');
            if (status === 'shipped') {
                fields.classList.remove('d-none');
            } else {
                fields.classList.add('d-none');
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const itemStatusModal = document.getElementById('itemStatusModal');
            if (itemStatusModal) {
                itemStatusModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    const itemName = button.getAttribute('data-item-name');
                    const itemStatus = button.getAttribute('data-item-status');
                    const itemId = button.getAttribute('data-item-id');

                    document.getElementById('modalItemName').textContent = itemName;

                    const statusBadge = document.getElementById('modalItemStatus');
                    statusBadge.textContent = itemStatus;

                    const form = document.getElementById('itemStatusForm');
                    const statusSelect = document.getElementById('modalStatusSelect');
                    const updateCard = document.getElementById('statusUpdateCard');

                    form.action = `/admin/orders/item/${itemId}/update-status`;
                    statusSelect.value = itemStatus.toLowerCase();
                    toggleItemTrackingFields(itemStatus.toLowerCase());

                    statusBadge.className = 'badge px-3 py-2';

                    if (itemStatus.toLowerCase() === 'cancelled') {
                        statusBadge.classList.add('bg-danger', 'bg-opacity-10', 'text-danger');
                        updateCard.classList.add('d-none');
                    } else {
                        updateCard.classList.remove('d-none');
                        if (itemStatus.toLowerCase() === 'delivered') {
                            statusBadge.classList.add('bg-success', 'bg-opacity-10', 'text-success');
                        } else {
                            statusBadge.classList.add('bg-info', 'bg-opacity-10', 'text-info');
                        }
                    }
                });
            }
        });
    </script>
    @endpush
</x-layouts.backend>
