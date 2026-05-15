<x-layouts.backend title="Sub-Order Details #{{ $order->order_number }}">
    <div class="container-fluid py-4">
        <div class="mb-4 d-flex justify-content-between align-items-center">
            <div>
                <a href="{{ route('seller.orders.index') }}"
                    class="text-decoration-none text-muted mb-2 d-inline-block">
                    <i class="bi bi-arrow-left me-1"></i> Back to Orders
                </a>
                <h2 class="fw-bold">Sub-Order #{{ $order->order_number }}</h2>
                <p class="text-muted mb-0">Part of Master Order #{{ $order->order->order_number }}</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('seller.orders.print-label', [$order->id, 'shipping']) }}" target="_blank"
                    class="btn btn-primary btn-sm rounded-pill px-4">
                    <i class="bi bi-printer me-1"></i> Print Shipping Label
                </a>
                <a href="{{ route('seller.orders.print-label', [$order->id, 'return']) }}" target="_blank"
                    class="btn btn-outline-dark btn-sm rounded-pill px-4">
                    <i class="bi bi-arrow-left-right me-1"></i> Print Return Label
                </a>
                @if($order->status !== 'cancelled' && $order->status !== 'delivered')
                    <form action="{{ route('seller.orders.cancel', $order->id) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Are you sure you want to cancel this order?')">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-4">Cancel Order</button>
                    </form>
                @endif
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-8">
                <!-- Order Status & Tracking Form -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom p-4">
                        <h5 class="fw-bold mb-0">Fulfillment Status</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('seller.orders.update-status', $order->id) }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-muted text-uppercase">Update
                                        Status</label>
                                    <select name="status" id="orderStatus" class="form-select"
                                        onchange="toggleTrackingFields(this.value)">
                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}
                                            disabled>Pending</option>
                                        <option value="processed" {{ $order->status == 'processed' ? 'selected' : '' }}>
                                            Processed</option>
                                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>
                                            Shipped</option>
                                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>
                                            Delivered</option>
                                    </select>
                                </div>
                                <div id="trackingFields"
                                    class="col-md-8 {{ $order->status == 'shipped' || $order->status == 'delivered' ? '' : 'd-none' }}">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold text-muted text-uppercase">Tracking
                                                Number</label>
                                            <input type="text" name="tracking_number" class="form-control"
                                                value="{{ $order->tracking_number }}"
                                                placeholder="e.g. 1Z999AA10123456784">
                                        </div>
                                        <div class="col-md-6">
                                            <label
                                                class="form-label small fw-bold text-muted text-uppercase">Carrier</label>
                                            <input type="text" name="carrier_name" class="form-control"
                                                value="{{ $order->carrier_name }}" placeholder="e.g. FedEx, BlueDart">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 mt-3">
                                    <button type="submit" class="btn btn-primary rounded-pill px-4">Save
                                        Changes</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom p-4">
                        <h5 class="fw-bold mb-0">Products in this Sub-Order</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">Product</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th class="text-end pe-4">Subtotal</th>
                                        <th class="">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr>
                                            <td class="ps-4 py-3">
                                                <div class="d-flex align-items-center gap-3">
                                                    @if($item->variant->product->galleries->first())
                                                        <img src="{{ asset('storage/' . $item->variant->product->galleries->first()->image_url) }}"
                                                            class="rounded shadow-sm"
                                                            style="width: 50px; height: 50px; object-fit: cover;">
                                                    @endif
                                                    <div>
                                                        <span
                                                            class="fw-bold d-block">{{ $item->variant->product->name }}</span>
                                                        <small class="text-muted">SKU: {{ $item->variant->sku }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>${{ number_format($item->unit_price, 2) }}</td>
                                            <td class="text-end pe-4 fw-bold">
                                                ${{ number_format($item->quantity * $item->unit_price, 2) }}</td>
                                            <td class="fw-bold">
                                                @php
                                                    $statusClass = match ($item->status) {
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
                                                    {{ ucfirst($item->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-light">
                                    <tr>
                                        <td colspan="3" class="ps-4 fw-bold">Sub-Order Total:</td>
                                        <td class="text-end pe-4 fw-bold fs-5 text-primary">
                                            ${{ number_format($order->total, 2) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom p-4">
                        <h5 class="fw-bold mb-0">Customer Information</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3 me-3">
                                <i class="bi bi-person fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">{{ $order->order->customer->name }}</h6>
                                <p class="text-muted small mb-0">{{ $order->order->customer->email }}</p>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="text-muted small text-uppercase fw-bold mb-1 d-block">Current Status</label>
                            <span
                                class="badge bg-opacity-10 {{ $order->status == 'delivered' ? 'bg-success text-success' : ($order->status == 'pending' ? 'bg-warning text-dark' : 'bg-info text-info') }} px-3 py-2">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                        <div>
                            <label class="text-muted small text-uppercase fw-bold mb-1 d-block">Order Date</label>
                            <p class="fw-medium mb-0">{{ $order->created_at->format('d M Y, h:i A') }}</p>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-bottom p-4">
                        <h5 class="fw-bold mb-0">Shipping Address</h5>
                    </div>
                    <div class="card-body p-4">
                        @if($order->order->shippingAddress)
                            <div class="d-flex align-items-start gap-3">
                                <i class="bi bi-geo-alt text-primary fs-4 mt-1"></i>
                                <div>
                                    <p class="mb-1 fw-bold">
                                        {{ $order->order->shippingAddress->full_name ?? $order->order->customer->name }}
                                    </p>
                                    <p class="mb-0 text-muted small">
                                        {{ $order->order->shippingAddress->street }}<br>
                                        {{ $order->order->shippingAddress->city }},
                                        {{ $order->order->shippingAddress->state?->name ?? $order->order->shippingAddress->state_name }}
                                        {{ $order->order->shippingAddress->postal_code }}<br>
                                        {{ $order->order->shippingAddress->country?->name ?? $order->order->shippingAddress->country_name }}<br>
                                        {{ $order->order->shippingAddress->phone }}
                                    </p>
                                </div>
                            </div>
                        @else
                            <p class="text-muted mb-0">No shipping address provided.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleTrackingFields(status) {
            const fields = document.getElementById('trackingFields');
            if (status === 'shipped' || status === 'delivered') {
                fields.classList.remove('d-none');
            } else {
                fields.classList.add('d-none');
            }
        }
    </script>
</x-layouts.backend>