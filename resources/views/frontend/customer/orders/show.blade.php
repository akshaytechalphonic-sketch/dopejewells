@extends('frontend.layouts.app')

@section('title', 'Order Details #' . $order->order_number . ' - E-Shop')

@section('content')
    <div class="bg-light py-4 border-bottom mb-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-2">
                            <li class="breadcrumb-item"><a href="{{ route('customer.dashboard') }}"
                                    class="text-decoration-none text-muted">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Order Details</li>
                        </ol>
                    </nav>
                    <h1 class="display-6 fw-bold mb-0">Order #{{ $order->order_number }}</h1>
                </div>
                <div class="text-end">
                    <div class="small text-muted mb-1">Ordered on</div>
                    <div class="fw-bold mb-2">{{ $order->created_at->format('M d, Y') }}</div>
                    @if(!in_array($order->status, ['shipped', 'delivered', 'cancelled','retured','refunded']))
                        <form action="{{ route('customer.orders.cancel', $order->order_number) }}" method="POST"
                            onsubmit="return confirm('Are you sure you want to cancel the entire order?')">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-bold">Cancel Order</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="container mb-5 pb-5">
        {{-- @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-4 mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-4 mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif --}}

        <div class="row g-5">
            <!-- Shipments Breakdown -->
            <div class="col-lg-8">
                <h4 class="fw-bold mb-4">Items & Shipments</h4>

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="card-header bg-white border-bottom-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2"
                                style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-box-seam fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Order Items</h6>
                                <p class="small text-muted mb-0">Total {{ $order->items->count() }} items</p>
                            </div>
                        </div>
                        <div>
                            <span class="badge bg-opacity-10 {{ $order->status == 'cancelled' ? 'bg-danger text-danger' : ($order->status == 'delivered' ? 'bg-success text-success' : 'bg-primary text-primary') }} px-3 py-2">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table class="table table-borderless align-middle mb-0">
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr>
                                            <td style="width: 80px;">
                                                @if($item->variant->product->galleries->first())
                                                    <img src="{{ asset('storage/' . $item->variant->product->galleries->first()->image_url) }}"
                                                        class="rounded shadow-sm"
                                                        style="width: 60px; height: 60px; object-fit: cover;">
                                                @else
                                                    <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                        style="width: 60px; height: 60px;"><i class="bi bi-image"></i></div>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="fw-bold mb-0">{{ $item->variant->product->name }}</div>
                                                <div class="text-muted small">Qty: {{ $item->quantity }}</div>
                                                <div class="text-muted small">Status: <span class="fw-medium text-dark">{{ ucfirst($item->status) }}</span></div>
                                            </td>
                                            <td class="text-end fw-bold">
                                                ${{ number_format($item->unit_price * $item->quantity, 2) }}</td>
                                            <td class="text-end" style="width: 150px;">
                                                @if($item->status === 'cancelled')
                                                    <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1">Cancelled</span>
                                                @elseif($item->status === 'delivered')
                                                    @php
                                                        $isReturnable = $item->variant->product->is_returnable;
                                                        $returnWindow = $item->variant->product->return_window_days ?? 0;
                                                        $deliveryDate = $order->updated_at; // Replace with actual shipment delivery date if needed
                                                        $isWithinWindow = $deliveryDate ? now()->diffInDays($deliveryDate) <= $returnWindow : true;
                                                    @endphp
                                                    @if($isReturnable && $isWithinWindow)
                                                        <button type="button" 
                                                            class="btn btn-primary btn-sm rounded-pill px-3 fw-bold initiate-return-btn"
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#returnModal"
                                                            data-item-id="{{ $item->id }}" 
                                                            data-product-name="{{ $item->variant->product->name }}">
                                                            Return/Replace
                                                        </button>
                                                    @endif
                                                @elseif(!in_array($item->status, ['shipped', 'delivered', 'cancelled', 'returned', 'refunded']) && $order->status !== 'cancelled')
                                                    <form action="{{ route('customer.orders.item.cancel', $item->id) }}" method="POST"
                                                        onsubmit="return confirm('Are you sure you want to cancel this item?')">
                                                        @csrf
                                                        <button type="submit" class="btn btn-link text-danger btn-sm p-0 text-decoration-none fw-bold">Cancel Item</button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Sidebar -->
            <div class="col-lg-4">
                <!-- Order Summary -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold border-bottom pb-3 mb-4">Order Summary</h5>
                        <div class="d-flex justify-content-between mb-3 text-muted">
                            <span>Items Total</span>
                            <span class="fw-medium text-dark">${{ number_format($order->total_amount - 10, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 text-muted">
                            <span>Shipping & Handling</span>
                            <span class="fw-medium text-dark">$10.00</span>
                        </div>
                        <hr class="my-4">
                        <div class="d-flex justify-content-between">
                            <span class="fw-bold fs-5 text-dark">Order Total</span>
                            <span class="fw-bold fs-4 text-primary">${{ number_format($order->total_amount, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Delivery Address -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3"><i class="bi bi-geo-alt me-2 text-primary"></i>Delivery Address</h6>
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

                <!-- Need Help? -->
                <div class="card border-0 shadow-sm rounded-4 bg-primary bg-opacity-10">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-2">Need Help?</h6>
                        <p class="small text-muted mb-3">If you have questions about your order or a specific shipment,
                            please contact our support.</p>
                        <a href="#" class="btn btn-primary w-100 rounded-pill fw-bold">Contact Support</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Return Request Modal -->
    <div class="modal fade" id="returnModal" tabindex="-1" aria-labelledby="returnModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <form id="returnForm" method="POST" action="">
                    @csrf
                    <div class="modal-header border-0 pb-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold" id="returnModalLabel">Return Request</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <p class="text-muted small mb-4">Requesting return for: <span id="modalProductName" class="fw-bold text-dark"></span></p>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-uppercase">Reason for Return</label>
                            <select name="reason_id" class="form-select rounded-3" required>
                                <option value="">Select a reason</option>
                                @foreach($returnReasons as $reason)
                                    <option value="{{ $reason->id }}">{{ $reason->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small text-uppercase">What would you like?</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="type" id="typeRefund" value="return" checked>
                                    <label class="form-check-label" for="typeRefund">Refund</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="type" id="typeReplace" value="replacement">
                                    <label class="form-check-label" for="typeReplace">Replacement</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-bold small text-uppercase">Additional Details</label>
                            <textarea name="description" class="form-control rounded-3" rows="3" placeholder="Please describe the issue..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Submit Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const returnButtons = document.querySelectorAll('.initiate-return-btn');
            const returnForm = document.getElementById('returnForm');
            const modalProductName = document.getElementById('modalProductName');

            returnButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const itemId = this.getAttribute('data-item-id');
                    const productName = this.getAttribute('data-product-name');
                    
                    modalProductName.textContent = productName;
                    returnForm.action = `/account/orders/item/${itemId}/return`;
                });
            });
        });
    </script>

    <style>
        .letter-spacing-1 {
            letter-spacing: 0.05rem;
        }

        .breadcrumb-item+.breadcrumb-item::before {
            content: "\F138";
            font-family: "bootstrap-icons";
            font-size: 0.7rem;
            color: #adb5bd;
        }

        .btn-link:hover {
            color: #dc3545 !important;
            text-decoration: underline !important;
        }
    </style>
@endsection