@extends('frontend.layouts.app')

@section('title', 'Checkout - E-Shop')

@section('content')
<div class="bg-white py-5 border-bottom mb-5">
    <div class="container text-center">
        <!-- Checkout Progress Bar -->
        <div class="d-flex justify-content-center align-items-center mb-4 gap-3">
            <div class="d-flex align-items-center gap-2 opacity-50">
                <div class="bg-light text-dark border rounded-circle d-flex align-items-center justify-content-center fw-bold font-serif" style="width: 30px; height: 30px; font-size: 0.85rem;"><i class="bi bi-check2"></i></div>
                <span class="fw-medium font-serif text-muted text-uppercase letter-spacing-1" style="font-size: 0.8rem;">Shopping Bag</span>
            </div>
            <div style="width: 40px; height: 1px; background-color: #dee2e6;"></div>
            <div class="d-flex align-items-center gap-2">
                <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center fw-bold font-serif" style="width: 30px; height: 30px; font-size: 0.85rem;">2</div>
                <span class="fw-bold font-serif text-dark text-uppercase letter-spacing-1" style="font-size: 0.8rem;">Details & Payment</span>
            </div>
            <div style="width: 40px; height: 1px; background-color: #dee2e6;"></div>
            <div class="d-flex align-items-center gap-2 opacity-50">
                <div class="bg-light text-dark border rounded-circle d-flex align-items-center justify-content-center fw-bold font-serif" style="width: 30px; height: 30px; font-size: 0.85rem;">3</div>
                <span class="fw-medium font-serif text-muted text-uppercase letter-spacing-1" style="font-size: 0.8rem;">Complete</span>
            </div>
        </div>

        <h1 class="display-5 fw-bold mb-2 font-serif text-dark">Checkout</h1>
        <p class="text-muted font-serif">Complete your order details securely.</p>
    </div>
</div>

<div class="container mb-5 pb-5">
    <form id="checkoutForm" action="{{ route('frontend.checkout.store') }}" method="POST">
        @csrf
        <div class="row gx-lg-5">
            
            <!-- Delivery Details -->
            <div class="col-lg-7 mb-5 mb-lg-0">
                <div class="card border-0 rounded-0 overflow-hidden mb-4 border-bottom pb-4">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-0">
                        <h5 class="fw-bold mb-0 font-serif text-uppercase letter-spacing-1" style="font-size: 1rem;">1. Shipping Address</h5>
                    </div>
                    <div class="card-body p-4">
                        @if($addresses && $addresses->count() > 0)
                            <div class="row g-3">
                                @foreach($addresses as $address)
                                    <div class="col-md-6">
                                        <div class="address-card p-3 border rounded-3 transition cursor-pointer h-100 position-relative shadow-hover">
                                            <input type="radio" name="shipping_address_id" value="{{ $address->id }}" id="addr_{{ $address->id }}" class="form-check-input position-absolute top-0 end-0 m-3" {{ $loop->first ? 'checked' : '' }}>
                                            <label for="addr_{{ $address->id }}" class="w-100 mb-0 cursor-pointer">
                                                <div class="fw-bold mb-1">{{ $address->full_name }}</div>
                                                <div class="small text-muted mb-2">{{ $address->phone }}</div>
                                                <div class="small lh-sm">{{ $address->street }}, {{ $address->city }}, {{ $address->state?->name }}, {{ $address->country?->name }} - {{ $address->postal_code }}</div>
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-4 border rounded-3 bg-light">
                                <p class="text-muted mb-3">No saved addresses found.</p>
                                <a href="{{ route('customer.addresses.create') }}" class="btn btn-outline-primary btn-sm rounded-pill px-4">Add New Address</a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Payment Method Selection -->
                <div class="card border-0 rounded-0 overflow-hidden mb-4 border-bottom pb-4">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-0">
                        <h5 class="fw-bold mb-0 font-serif text-uppercase letter-spacing-1" style="font-size: 1rem;">2. Payment Method</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <!-- Cash on Delivery -->
                            <div class="col-md-6">
                                <div class="payment-card p-3 border rounded-3 transition cursor-pointer h-100 position-relative shadow-hover {{ !isset($paymentGateways) || $paymentGateways->isEmpty() ? 'active' : '' }}">
                                    <input type="radio" name="payment_method" value="cod" id="pm_cod" class="form-check-input position-absolute top-0 end-0 m-3" checked>
                                    <label for="pm_cod" class="w-100 mb-0 cursor-pointer d-flex align-items-center">
                                        <div class="bg-light rounded p-2 me-3"><i class="bi bi-cash fs-4 text-primary"></i></div>
                                        <div>
                                            <div class="fw-bold">Cash on Delivery</div>
                                            <div class="small text-muted">Pay when you receive your order.</div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                            <!-- Online Gateways -->
                            @if(isset($paymentGateways))
                                @foreach($paymentGateways as $gateway)
                                <div class="col-md-6">
                                    <div class="payment-card p-3 border rounded-3 transition cursor-pointer h-100 position-relative shadow-hover">
                                        <input type="radio" name="payment_method" value="{{ $gateway->slug }}" id="pm_{{ $gateway->slug }}" class="form-check-input position-absolute top-0 end-0 m-3">
                                        <label for="pm_{{ $gateway->slug }}" class="w-100 mb-0 cursor-pointer d-flex align-items-center">
                                            <div class="bg-light rounded p-2 me-3"><i class="bi bi-credit-card-2-front fs-4 text-primary"></i></div>
                                            <div>
                                                <div class="fw-bold">{{ $gateway->name }}</div>
                                                <div class="small text-muted">Pay securely via {{ $gateway->name }}.</div>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Vendor Specific Information -->
                <div class="card border-0 rounded-0 overflow-hidden">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-0">
                        <h5 class="fw-bold mb-0 font-serif text-uppercase letter-spacing-1" style="font-size: 1rem;">Order Overview</h5>
                        <p class="small text-muted mt-1 font-serif">Review your selections.</p>
                    </div>
                    <div class="card-body p-4 pt-2">
                        @php $itemsByVendor = $cart->items->groupBy(fn($i) => $i->variant->product->vendor->shop_name ?? 'Unknown Vendor'); @endphp
                        
                        @foreach($itemsByVendor as $shopName => $items)
                            <div class="vendor-group mb-4 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-shop-window fs-5"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-0 text-uppercase letter-spacing-1 small" style="font-size: 0.65rem;">Vendor Store</h6>
                                        <div class="text-dark fw-bold">{{ $shopName }}</div>
                                    </div>
                                </div>
                                <div class="ps-5">
                                @foreach($items as $item)
                                    @php
                                        $itemFinalTotal = ($item->variant->discounted_price * $item->quantity) - ($promotionData['item_discounts'][$item->id] ?? 0);
                                    @endphp
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="d-flex gap-3 align-items-center">
                                            <div class="text-muted small fw-medium" style="width: 40px;">qty: {{ $item->quantity }}</div>
                                            <div class="small fw-medium">{{ $item->variant->product->name }}</div>
                                        </div>
                                        <div class="text-end small fw-bold">${{ number_format(ceil($itemFinalTotal), 0) }}</div>
                                    </div>
                                @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Summary & Finalization -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-0 position-sticky" style="top: 100px;">
                    <div class="card-body p-4 p-xl-5 bg-light">
                        <h4 class="fw-bold border-bottom border-dark pb-3 mb-4 font-serif text-uppercase letter-spacing-1" style="font-size: 1.1rem;">Order Summary</h4>
                        
                        @php 
                            $shipping = $promotionData['total_shipping'] ?? 0;
                            $tax = $promotionData['total_tax'] ?? 0;
                            $finalAmount = $promotionData['total'] ?? 0;
                        @endphp
                        
                        <div class="d-flex justify-content-between mb-3 text-muted">
                            <span>Subtotal</span>
                            <span class="fw-bold text-dark">${{ number_format(ceil($promotionData['subtotal']), 0) }}</span>
                        </div>
                        
                        @if($promotionData['total_discount'] > 0)
                            <div class="d-flex justify-content-between mb-3 text-success">
                                <span>Discount</span>
                                <span class="fw-bold">-${{ number_format(ceil($promotionData['total_discount']), 0) }}</span>
                            </div>
                        @endif

                        <div class="d-flex justify-content-between mb-3 text-muted">
                            <span>Shipping</span>
                            <span class="fw-bold text-dark">{{ $shipping > 0 ? '$'.number_format(ceil($shipping), 0) : 'Free' }}</span>
                        </div>
                        
                        <hr class="my-4 op-10">
                        
                        <div class="d-flex justify-content-between align-items-end mb-4">
                            <div>
                                <span class="fw-bold fs-4 text-dark d-block">Grand Total</span>
                                <span class="small text-muted x-small">Inclusive of all taxes</span>
                            </div>
                            <span class="fw-bold fs-2 text-primary lh-1">${{ number_format(ceil($finalAmount), 0) }}</span>
                        </div>

                        <button id="submitBtn" type="submit" class="btn btn-primary w-100 rounded-0 py-3 fw-bold shadow-none d-flex align-items-center justify-content-center gap-2 mb-4 font-serif text-uppercase letter-spacing-1 transition hover-gold">
                            <span id="btnText">Complete Order</span>
                            <div id="btnLoader" class="spinner-border spinner-border-sm d-none" role="status"></div>
                            <i class="bi bi-shield-lock" id="btnIcon"></i>
                        </button>
                        
                        <div class="text-center mt-3 pt-3 border-top border-dark border-opacity-10">
                            <small class="text-muted font-serif text-uppercase letter-spacing-1 d-block mb-3">100% Secure Payment</small>
                            <div class="d-flex justify-content-center gap-4 opacity-75 mb-2 grayscale">
                                <i class="bi bi-credit-card fs-3"></i>
                                <i class="bi bi-paypal fs-3"></i>
                                <i class="bi bi-stripe fs-3"></i>
                            </div>
                            <p class="x-small text-muted mb-0 font-serif"><i class="bi bi-lock-fill text-success"></i> 256-bit SSL Encrypted Checkout</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const checkoutForm = document.getElementById('checkoutForm');
        const submitBtn = document.getElementById('submitBtn');
        const btnText = document.getElementById('btnText');
        const btnLoader = document.getElementById('btnLoader');
        const btnIcon = document.getElementById('btnIcon');

        function setLoading(loading) {
            if (loading) {
                submitBtn.disabled = true;
                btnText.textContent = 'Processing...';
                btnLoader.classList.remove('d-none');
                btnIcon.classList.add('d-none');
            } else {
                submitBtn.disabled = false;
                btnText.textContent = 'Place Order Now';
                btnLoader.classList.add('d-none');
                btnIcon.classList.remove('d-none');
            }
        }

        checkoutForm.addEventListener('submit', function(e) {
            e.preventDefault();
            setLoading(true);

            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    if (data.payment_required && data.payment_method === 'razorpay') {
                        // Razorpay Popup
                        console.log('Initiating Razorpay with:', data);
                        const options = {
                            "key": data.key,
                            "amount": data.amount,
                            "currency": "INR",
                            "name": "{{ get_setting('site_title', 'E-Shop') }}",
                            "description": "Payment for Order " + data.order_number,
                            "order_id": data.razorpay_order_id,
                            "handler": function (response) {
                                console.log('Razorpay Response:', response);
                                verifyPayment(data.order_number, 'razorpay', response);
                            },
                            "prefill": {
                                "name": data.customer.name,
                                "email": data.customer.email,
                                "contact": data.customer.contact
                            },
                            "theme": {
                                "color": "#2c6bed"
                            },
                            "modal": {
                                "ondismiss": function() {
                                    setLoading(false);
                                    console.log('Razorpay Modal Closed');
                                }
                            }
                        };
                        const rzp = new Razorpay(options);
                        rzp.open();
                    } else if (data.redirect_url) {
                        window.location.href = data.redirect_url;
                    }
                } else {
                    setLoading(false);
                    console.error('Order Creation Error:', data);
                    alert(data.message || 'Something went wrong. Please check console for details.');
                }
            })
            .catch(error => {
                setLoading(false);
                console.error('Fetch Error:', error);
                alert('Request failed. Please check your connection.');
            });
        });

        function verifyPayment(orderNumber, method, response) {
            console.log('Sending verification request...', { orderNumber, method, response });
            fetch("{{ route('frontend.checkout.payment.verify') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    order_number: orderNumber,
                    payment_method: method,
                    payment_details: response
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    window.location.href = data.redirect_url;
                } else {
                    alert(data.message);
                    setLoading(false);
                }
            })
            .catch(err => {
                console.error('Verification Error:', err);
                alert('Verification failed. Contact support.');
                setLoading(false);
            });
        }
    });
</script>

<style>
    .transition { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    .shadow-hover:hover { border-color: var(--bs-dark) !important; background-color: var(--bg-light) !important; }
    .payment-card label, .address-card label { cursor: pointer; }
    .grayscale { filter: grayscale(1); opacity: 0.5; transition: all 0.3s; }
    .grayscale:hover { filter: grayscale(0); opacity: 1; }
    .x-small { font-size: 0.75rem; }
    input[type="radio"]:checked + label + div, 
    .address-card:has(input:checked), .payment-card:has(input:checked) {
        border-color: var(--bs-dark) !important;
        background-color: var(--bg-light);
    }
</style>
@endsection
