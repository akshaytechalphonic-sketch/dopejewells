<x-layouts.backend title="Shipment Details #{{ $shipment->tracking_number }}">
    <div class="container-fluid py-4">
        <div class="mb-4">
            <a href="{{ route('admin.shipments.index') }}" class="text-decoration-none text-muted mb-2 d-inline-block">
                <i class="bi bi-arrow-left me-1"></i> Back to Shipments
            </a>
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-0">Shipment Details</h2>
                    <p class="text-muted mb-0">Tracking #: <span class="text-dark fw-bold">{{ $shipment->tracking_number }}</span></p>
                </div>
                <div class="d-flex gap-2 align-items-center">
                    @if($shipment->status === 'shipped')
                        <form action="{{ route('admin.shipments.mark-delivered', $shipment->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to mark this shipment as delivered? This will also settle funds in your wallet.')">
                            @csrf
                            <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm">
                                <i class="bi bi-check-circle me-1"></i> Mark Delivered
                            </button>
                        </form>
                    @endif
                    <span class="badge @if($shipment->status=='delivered') bg-success @elseif($shipment->status=='shipped') bg-primary @else bg-secondary @endif px-4 py-2 fs-6 rounded-pill">
                        {{ ucfirst($shipment->status) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left Column: Shipment Info -->
            <div class="col-lg-8">
                <!-- Status Timeline (Premium Visual) -->
                <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Shipment Progress</h5>
                        <div class="position-relative pt-3 ps-4 border-start border-2 ms-2">
                            <div class="mb-4 position-relative">
                                <div class="position-absolute translate-middle-x start-0 bg-primary rounded-circle" style="width: 12px; height: 12px; left: -12.5px; top: 5px;"></div>
                                <div class="ps-3">
                                    <h6 class="fw-bold mb-0">Shipped</h6>
                                    <p class="text-muted small mb-0">{{ $shipment->shipped_at ? $shipment->shipped_at->format('M d, Y - h:i A') : 'N/A' }}</p>
                                    <p class="small mt-1 text-muted">Package has been handed over to <span class="text-dark fw-medium">{{ $shipment->carrier }}</span></p>
                                </div>
                            </div>
                            
                            @if($shipment->delivered_at)
                            <div class="mb-0 position-relative">
                                <div class="position-absolute translate-middle-x start-0 bg-success rounded-circle" style="width: 12px; height: 12px; left: -12.5px; top: 5px;"></div>
                                <div class="ps-3">
                                    <h6 class="fw-bold mb-0 text-success">Delivered</h6>
                                    <p class="text-muted small mb-0">{{ $shipment->delivered_at->format('M d, Y - h:i A') }}</p>
                                    <p class="small mt-1 text-muted">Package has been successfully delivered to the customer.</p>
                                </div>
                            </div>
                            @else
                            <div class="mb-0 position-relative opacity-50">
                                <div class="position-absolute translate-middle-x start-0 bg-secondary rounded-circle" style="width: 12px; height: 12px; left: -12.5px; top: 5px;"></div>
                                <div class="ps-3">
                                    <h6 class="fw-bold mb-0">Delivered</h6>
                                    <p class="text-muted small mb-0">Pending delivery</p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Product Detail -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header bg-white border-bottom p-4">
                        <h5 class="fw-bold mb-0">Product Information</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-4">
                            @if($shipment->item->variant->product->galleries->first())
                                <img src="{{ asset('storage/' . $shipment->item->variant->product->galleries->first()->image_url) }}" 
                                     class="rounded shadow-sm" style="width: 100px; height: 100px; object-fit: cover;">
                            @endif
                            <div class="flex-grow-1">
                                <h5 class="fw-bold mb-1">{{ $shipment->item->variant->product->name }}</h5>
                                <div class="text-muted mb-2">SKU: <span class="text-dark fw-medium">{{ $shipment->item->variant->sku }}</span></div>
                                <div class="d-flex gap-4 mt-3">
                                    <div>
                                        <div class="small text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Quantity</div>
                                        <div class="fw-bold fs-5">{{ $shipment->item->quantity }}</div>
                                    </div>
                                    <div>
                                        <div class="small text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Price</div>
                                        <div class="fw-bold fs-5">${{ number_format($shipment->item->unit_price, 2) }}</div>
                                    </div>
                                    <div>
                                        <div class="small text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Total</div>
                                        <div class="fw-bold fs-5 text-primary">${{ number_format($shipment->item->unit_price * $shipment->item->quantity, 2) }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-lg-4">
                <!-- Order Context -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-4 d-flex align-items-center gap-2">
                            <i class="bi bi-receipt text-primary"></i> Order Context
                        </h6>
                        <div class="mb-3">
                            <label class="small text-muted text-uppercase fw-bold mb-1 d-block">Master Order</label>
                            <a href="{{ route('admin.orders.show', $shipment->item->order_id) }}" class="fw-bold text-primary text-decoration-none fs-5">
                                #{{ $shipment->order->order_number }} <i class="bi bi-box-arrow-up-right small"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Customer Details -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-4 d-flex align-items-center gap-2">
                            <i class="bi bi-person text-secondary"></i> Customer Info
                        </h6>
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center fw-bold text-primary" style="width: 48px; height: 48px; font-size: 1.2rem;">
                                {{ substr($shipment->order->customer->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="fw-bold">{{ $shipment->order->customer->name }}</div>
                                <div class="small text-muted">{{ $shipment->order->customer->email }}</div>
                            </div>
                        </div>
                        
                        <div class="bg-light rounded-4 p-3 mt-3">
                            <h6 class="small fw-bold text-muted text-uppercase border-bottom pb-2 mb-2">Shipping Address</h6>
                            @if($shipment->order->shippingAddress)
                                <div class="small">
                                    <strong>{{ $shipment->order->shippingAddress->full_name }}</strong><br>
                                    {{ $shipment->order->shippingAddress->street }}<br>
                                    {{ $shipment->order->shippingAddress->city }}, {{ $shipment->order->shippingAddress->state_name }} {{ $shipment->order->shippingAddress->postal_code }}<br>
                                    <i class="bi bi-telephone me-1 text-muted"></i> {{ $shipment->order->shippingAddress->phone }}
                                </div>
                            @else
                                <div class="small text-muted">No address provided</div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Carrier Info -->
                <div class="card border-0 bg-primary text-white shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3 d-flex align-items-center gap-2 opacity-75">
                            <i class="bi bi-truck"></i> Carrier Details
                        </h6>
                        <div class="mb-3">
                            <label class="small text-uppercase fw-bold mb-1 d-block opacity-75">Carrier Name</label>
                            <div class="fw-bold fs-5">{{ $shipment->carrier }}</div>
                        </div>
                        <div>
                            <label class="small text-uppercase fw-bold mb-1 d-block opacity-75">Tracking ID</label>
                            <div class="fw-bold fs-5 border-top border-white border-opacity-25 pt-2 mt-2">{{ $shipment->tracking_number }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.backend>
