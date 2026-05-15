@extends('frontend.layouts.app')

@section('title', 'Order Success - E-Shop')

@section('content')
<div class="container py-5 my-5">
    <div class="row justify-content-center py-5">
        <div class="col-md-8 col-lg-6 text-center">
            <div class="mb-4 position-relative d-inline-block">
                <div class="position-absolute bg-success rounded-circle" style="width: 120px; height: 120px; opacity: 0.1; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 0;"></div>
                <i class="bi bi-check-circle-fill position-relative z-1 text-success" style="font-size: 5rem;"></i>
            </div>
            
            <h1 class="display-5 fw-bold mb-3">Order Placed Successfully!</h1>
            <p class="text-muted fs-5 mb-4 lh-lg">Thank you for your purchase. Your order number is <span class="fw-bold text-dark">#{{ $orderNumber }}</span>.</p>
            
            {{-- <div class="card border-0 shadow-sm rounded-4 bg-light p-4 mb-5 mx-auto" style="max-width: 500px;">
                <div class="d-flex align-items-start gap-3 text-start">
                    <i class="bi bi-info-circle-fill text-primary fs-4 mt-1"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Multi-Vendor Fulfillment</h6>
                        <p class="small text-muted mb-0">Since you've ordered items from multiple vendors, your order has been split into separate shipments. You'll receive tracking information for each shipment as they are processed.</p>
                    </div>
                </div>
            </div> --}}

            <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center mt-4">
                <a href="{{ route('customer.dashboard') }}" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow-sm">View Status</a>
                <a href="{{ route('frontend.products.index') }}" class="btn btn-outline-dark btn-lg rounded-pill px-5 fw-bold">Continue Shopping</a>
            </div>
        </div>
    </div>
</div>
@endsection
