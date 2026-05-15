@extends('frontend.layouts.app')

@section('title', 'Shopping Cart - E-Shop')

@section('content')

<div class="bg-white py-5 border-bottom mb-5">
    <div class="container text-center">
        <!-- Checkout Progress Bar -->
        <div class="d-flex justify-content-center align-items-center mb-4 gap-3">
            <div class="d-flex align-items-center gap-2">
                <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center fw-bold font-serif" style="width: 30px; height: 30px; font-size: 0.85rem;">1</div>
                <span class="fw-bold font-serif text-dark text-uppercase letter-spacing-1" style="font-size: 0.8rem;">Shopping Bag</span>
            </div>
            <div style="width: 40px; height: 1px; background-color: #dee2e6;"></div>
            <div class="d-flex align-items-center gap-2 opacity-50">
                <div class="bg-light text-dark border rounded-circle d-flex align-items-center justify-content-center fw-bold font-serif" style="width: 30px; height: 30px; font-size: 0.85rem;">2</div>
                <span class="fw-medium font-serif text-muted text-uppercase letter-spacing-1" style="font-size: 0.8rem;">Details</span>
            </div>
            <div style="width: 40px; height: 1px; background-color: #dee2e6;"></div>
            <div class="d-flex align-items-center gap-2 opacity-50">
                <div class="bg-light text-dark border rounded-circle d-flex align-items-center justify-content-center fw-bold font-serif" style="width: 30px; height: 30px; font-size: 0.85rem;">3</div>
                <span class="fw-medium font-serif text-muted text-uppercase letter-spacing-1" style="font-size: 0.8rem;">Payment</span>
            </div>
        </div>

        <h1 class="display-5 fw-bold mb-2 font-serif text-dark">Your Bag</h1>
        <p class="text-muted font-serif">Review your items and proceed to checkout.</p>
    </div>
</div>

<div class="container mb-5 pb-5">
    @if($cart && $cart->items->count() > 0)
        <div class="row gx-lg-5">
            
            <!-- Cart Items -->
            <div class="col-lg-8 mb-5 mb-lg-0">
                <div class="card border-0 rounded-0 overflow-hidden mb-4">
                    <div class="card-header bg-white border-bottom pb-3 px-0 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0 font-serif">Your Items ({{ $cart->items->count() }})</h5>
                        <a href="{{ route('frontend.products.index') }}" class="text-dark text-decoration-none hover-gold font-serif text-uppercase letter-spacing-1 border-bottom border-dark pb-1" style="font-size: 0.8rem;">Continue Shopping</a>
                    </div>
                    <div class="card-body px-0 pt-4">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 border-top">
                                <thead class="table-light text-muted small letter-spacing-1 text-uppercase">
                                    <tr>
                                        <th scope="col" class="ps-4 fw-bold py-3" style="min-width: 300px;">Product Details</th>
                                        <th scope="col" class="fw-bold py-3 text-center" style="width: 150px;">Quantity</th>
                                        <th scope="col" class="fw-bold py-3 text-end" style="width: 120px;">Price</th>
                                        <th scope="col" class="fw-bold py-3 text-end pe-4" style="width: 120px;">Total</th>
                                        <th scope="col" class="fw-bold py-3 text-center" style="width: 60px;"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $subtotal = 0; @endphp
                                    @foreach($cart->items as $item)
                                        @php
                                            $itemTotal = $item->variant->discounted_price * $item->quantity;
                                            $subtotal += $itemTotal;
                                        @endphp
                                        <tr class="transition cart-row">
                                            <td class="ps-4 py-4">
                                                <div class="d-flex align-items-center gap-3">
                                                    <a href="{{ route('frontend.products.show', $item->variant->product->slug) }}" class="rounded-3 border overflow-hidden flex-shrink-0 bg-light" style="width: 80px; height: 80px;">
                                                        @if($item->variant->product->galleries->count() > 0)
                                                            <img src="{{ asset('storage/' . $item->variant->product->galleries->first()->image_url) }}" class="w-100 h-100 object-fit-cover" alt="{{ $item->variant->product->name }}">
                                                        @else
                                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted"><i class="bi bi-image fs-4"></i></div>
                                                        @endif
                                                    </a>
                                                    <div>
                                                        @if($item->variant->product->brand)
                                                            <span class="badge bg-light text-secondary mb-1 fw-medium border shadow-sm">{{ $item->variant->product->brand->name }}</span>
                                                        @endif
                                                        <h6 class="fw-bold mb-1"><a href="{{ route('frontend.products.show', $item->variant->product->slug) }}" class="text-dark text-decoration-none hover-primary transition">{{ $item->variant->product->name }}</a></h6>
                                                        <p class="text-muted small mb-0">
                                                            @if($item->variant->attributeValues->count() > 0)
                                                                @foreach($item->variant->attributeValues as $av)
                                                                    <span class="fw-medium text-dark">{{ $av->attribute->name }}:</span> {{ $av->value }}{{ !$loop->last ? ' | ' : '' }}
                                                                @endforeach
                                                            @else
                                                                Default
                                                            @endif
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-4 text-center">
                                                <div class="input-group input-group-sm border rounded-pill bg-white d-inline-flex mx-auto overflow-hidden shadow-sm" style="width: 120px;">
                                                    <button class="btn btn-light text-dark px-3 shadow-none border-0 fw-bold" type="button" onclick="updateQuantity({{ $item->id }}, {{ $item->quantity - 1 }})"><i class="bi bi-dash"></i></button>
                                                    <input type="number" class="form-control border-0 text-center bg-transparent fw-bold p-0 shadow-none fs-6" value="{{ $item->quantity }}" min="1" readonly>
                                                    <button class="btn btn-light text-dark px-3 shadow-none border-0 fw-bold" type="button" onclick="updateQuantity({{ $item->id }}, {{ $item->quantity + 1 }})"><i class="bi bi-plus"></i></button>
                                                </div>
                                            </td>
                                            <td class="py-4 text-end fw-medium">
                                                @if($item->variant->discounted_price < $item->variant->price)
                                                    <span class="text-muted text-decoration-line-through small d-block">${{ number_format(ceil($item->variant->price), 0) }}</span>
                                                    <span class="text-danger fw-bold">${{ number_format(ceil($item->variant->discounted_price), 0) }}</span>
                                                @else
                                                    <span class="text-muted">${{ number_format(ceil($item->variant->price), 0) }}</span>
                                                @endif
                                            </td>
                                            <td class="py-4 text-end fw-bold text-dark pe-4 fs-6">${{ number_format(ceil($itemTotal), 0) }}</td>
                                            <td class="py-4 text-center pe-4">
                                                <form action="{{ route('frontend.cart.remove') }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="cart_item_id" value="{{ $item->id }}">
                                                    <button type="submit" class="btn btn-light text-danger btn-sm rounded-circle d-flex align-items-center justify-content-center mx-auto shadow-sm btn-remove-item border transition" style="width: 35px; height: 35px;" title="Remove Item"><i class="bi bi-trash3"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 position-sticky" style="top: 100px;">
                    <div class="card-body p-4 p-xl-5">
                        <h4 class="fw-bold border-bottom pb-3 mb-4">Order Summary</h4>
                        
                        <div class="d-flex justify-content-between mb-3 text-muted">
                            <span>Subtotal</span>
                            <span class="fw-medium text-dark">${{ number_format(ceil($promotionData['subtotal']), 0) }}</span>
                        </div>
                        
                        @if($promotionData['total_discount'] > 0)
                            <div class="d-flex justify-content-between mb-3 text-success">
                                <span>Total Discount</span>
                                <span class="fw-medium">-${{ number_format(ceil($promotionData['total_discount']), 0) }}</span>
                            </div>
                            
                            @if(count($promotionData['applied_promotions']) > 0)
                                <div class="mb-3">
                                    <p class="small text-muted mb-1 text-uppercase letter-spacing-1 fw-bold" style="font-size: 0.7rem;">Applied Offers:</p>
                                    @foreach($promotionData['applied_promotions'] as $promoName)
                                        <div class="badge bg-success-subtle text-success border border-success-subtle rounded-pill mb-1 d-block text-start py-2 px-3 fw-medium">
                                            <i class="bi bi-check2-circle me-1"></i> {{ $promoName }}
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @endif

                        <div class="d-flex justify-content-between mb-3 text-muted">
                            <span>Shipping</span>
                            @php $shipping = $promotionData['total_shipping'] ?? 0; @endphp
                            <span class="fw-medium text-dark">{{ $shipping > 0 ? '$'.number_format(ceil($shipping), 0) : 'Free' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 text-muted">
                            <span>Tax (Included)</span>
                            @php $tax = $promotionData['total_tax'] ?? 0; @endphp
                            <span class="fw-medium text-dark">${{ number_format(ceil($tax), 0) }}</span>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="d-flex justify-content-between mb-4 mt-2">
                            <span class="fw-bold fs-5 text-dark">Total</span>
                            <span class="fw-bold fs-4 text-primary">${{ number_format(ceil($promotionData['total'] ?? 0), 0) }}</span>
                        </div>
                        <p class="text-muted x-small text-end mt-n2 mb-3">Inclusive of all taxes</p>
                        
                        <a href="{{ route('frontend.checkout.index') }}" class="btn btn-primary w-100 rounded-0 py-3 fw-bold shadow-none d-flex align-items-center justify-content-center gap-2 mb-3 font-serif text-uppercase letter-spacing-1 transition hover-gold">
                            <span>Proceed to Checkout</span> <i class="bi bi-arrow-right-short fs-4"></i>
                        </a>
                        
                        <!-- Promo Code -->
                        <div class="mt-4 pt-3 border-top">
                            <p class="fw-bold text-muted small mb-2 text-uppercase letter-spacing-1">Have a promo code?</p>
                            
                            @if(session('applied_coupon'))
                                <div class="d-flex align-items-center justify-content-between p-3 bg-light rounded-4 border mb-2">
                                    <div>
                                        <div class="fw-bold text-dark small">Coupon: {{ session('applied_coupon') }}</div>
                                        <div class="text-success x-small"><i class="bi bi-check-circle-fill me-1"></i> Coupon Applied</div>
                                    </div>
                                    <form action="{{ route('frontend.cart.remove-coupon') }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-link text-danger p-0 shadow-none"><i class="bi bi-x-circle-fill fs-5"></i></button>
                                    </form>
                                </div>
                            @else
                                <form action="{{ route('frontend.cart.coupon') }}" method="POST" class="d-flex gap-2">
                                    @csrf
                                    <input type="text" name="coupon_code" class="form-control rounded-pill bg-light border-0 px-3" placeholder="Enter code" required>
                                    <button type="submit" class="btn btn-dark rounded-pill px-4 fw-medium shadow-sm">Apply</button>
                                </form>
                            @endif
                        </div>

                    </div>
                    
                    <div class="card-footer bg-white border-0 p-4 text-center">
                        <div class="d-flex flex-column align-items-center justify-content-center gap-3">
                            <small class="text-muted font-serif text-uppercase letter-spacing-1">100% Secure Checkout</small>
                            <div class="d-flex gap-3 text-secondary opacity-75">
                                <i class="bi bi-shield-check fs-3"></i>
                                <i class="bi bi-lock-fill fs-3"></i>
                                <i class="bi bi-patch-check fs-3"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    @else
        <!-- Empty State -->
        <div class="row min-vh-50 align-items-center justify-content-center py-5">
            <div class="col-md-8 col-lg-6 text-center">
                <div class="mb-4 position-relative d-inline-block">
                    <div class="position-absolute bg-primary rounded-circle" style="width: 120px; height: 120px; opacity: 0.1; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 0;"></div>
                    <i class="bi bi-cart-x position-relative z-1 text-primary" style="font-size: 5rem;"></i>
                </div>
                <h2 class="fw-bold mb-3 display-6">Your Cart is Empty</h2>
                <p class="text-muted fs-5 mb-5 lh-lg">Looks like you haven't added anything to your cart yet. Discover our premium collection and find something you love!</p>
                <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                    @if(!auth('buyer')->check())
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg rounded-pill px-5 fw-bold shadow-sm">Sign In</a>
                    @endif
                    <a href="{{ route('frontend.products.index') }}" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow-sm">Start Shopping <i class="bi bi-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>
    @endif
</div>

<style>
    .transition { transition: all 0.2s ease; }
    .hover-primary:hover { color: var(--primary-color) !important; }
    .cart-row:hover { background-color: var(--bg-light); }
    .btn-remove-item:hover { background-color: var(--danger-color) !important; color: white !important; transform: scale(1.1);}
    
    /* Chrome, Safari, Edge, Opera */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }
    /* Firefox */
    input[type=number] {
      -moz-appearance: textfield;
    }
</style>

<script>
    function updateQuantity(itemId, newQuantity) {
        if (newQuantity < 1) return;

        // I'll use a simple form submission for now as it's more reliable than ad-hoc AJAX without a global handler
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = "{{ route('frontend.cart.update') }}";
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        const inputs = {
            '_token': csrfToken,
            'cart_item_id': itemId,
            'quantity': newQuantity
        };

        for (const [name, value] of Object.entries(inputs)) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = name;
            input.value = value;
            form.appendChild(input);
        }

        document.body.appendChild(form);
        form.submit();
    }
</script>
@endsection
