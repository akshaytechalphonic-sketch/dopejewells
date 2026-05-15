@props(['product'])

<div class="card h-100 shadow-sm border-0 product-card position-relative bg-transparent">
    <!-- Badges -->
    <div class="position-absolute top-0 end-0 p-3 z-1 d-flex flex-column gap-2">
        @if($product->created_at > now()->subDays(7))
            <span class="badge bg-dark rounded-0 fw-medium px-2 py-1 shadow-sm letter-spacing-1" style="font-size: 0.65rem;">NEW</span>
        @endif
        @php $discount = $product->discount_info; @endphp
        @if($discount && isset($discount['label']) && $discount['label'] !== 'BOGO')
            <span class="badge bg-secondary rounded-0 fw-medium px-2 py-1 shadow-sm letter-spacing-1 text-dark" style="font-size: 0.65rem;">{{ $discount['label'] }}</span>
        @endif
    </div>

    <!-- Image Wrapper with Hover Image -->
    @php 
        $targetUrl = $product->slug ? route('frontend.products.show', $product->slug) : '#'; 
        $galleries = $product->galleries;
    @endphp
    <div class="card-img-wrapper">
        <a href="{{ $targetUrl }}" class="d-block w-100 h-100 position-relative bg-light">
            @if($galleries->count() > 0)
                <img src="{{ asset('storage/' . $galleries[0]->image_url) }}" class="card-img-top object-fit-cover w-100 h-100" alt="{{ $product->name }}" loading="lazy">
                @if($galleries->count() > 1)
                    <img src="{{ asset('storage/' . $galleries[1]->image_url) }}" class="card-img-hover object-fit-cover w-100 h-100" alt="{{ $product->name }} Alternate View" loading="lazy">
                @endif
            @else
                <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light">
                    <i class="bi bi-gem text-secondary opacity-25" style="font-size: 4rem;"></i>
                </div>
            @endif
        </a>
        
        <!-- Quick Actions Overlay -->
        <div class="quick-actions-overlay position-absolute bottom-0 w-100 p-3 d-flex justify-content-center gap-3">
            <!-- Quick View -->
            <button class="btn btn-light rounded-circle shadow-sm d-flex align-items-center justify-content-center border-0 hover-primary-btn" style="width: 42px; height: 42px;" title="Quick View" data-bs-toggle="modal" data-bs-target="#quickViewModal-{{ $product->id }}">
                <a href="{{ route('frontend.products.show', $product->slug) }}">
    <i class="bi bi-eye"></i>
</a>
            </button>
            
            <!-- Wishlist -->
            @php
                $inWishlist = false;
                if(Auth::guard('buyer')->check()) {
                    $inWishlist = \App\Models\WishlistItem::whereHas('wishlist', function($q) {
                        $q->where('customer_id', Auth::guard('buyer')->id());
                    })->where('product_id', $product->id)->exists();
                }
            @endphp
            <button type="button" 
                class="btn btn-light wishlist-toggle rounded-circle shadow-sm d-flex align-items-center justify-content-center border-0 hover-primary-btn" 
                data-product-id="{{ $product->id }}"
                style="width: 42px; height: 42px;"
                title="{{ $inWishlist ? 'Remove from Wishlist' : 'Add to Wishlist' }}">
                <i class="bi {{ $inWishlist ? 'bi-heart-fill text-danger' : 'bi-heart' }}"></i>
            </button>
        </div>
    </div>
    
    <!-- Body -->
    <div class="card-body d-flex flex-column text-center p-3 pt-4">
        <!-- Social Proof / Stars -->
        <div class="d-flex align-items-center justify-content-center mb-2" style="font-size: 0.75rem;">
            <div class="text-secondary me-2">
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-half"></i>
            </div>
            <span class="text-muted letter-spacing-1 text-uppercase" style="font-size: 0.65rem;">4.9 • 15+ Sold</span>
        </div>
        
        <h5 class="card-title text-truncate mb-2 font-serif fw-normal" style="font-size: 1.05rem;">
            <a href="{{ $targetUrl }}" class="text-main text-decoration-none hover-primary transition">{{ $product->name }}</a>
        </h5>
        
        <div class="mt-auto">
            <div class="price-block">
                @if($product->variants->count() > 0)
                    @if($product->min_discounted_price < $product->min_price)
                        <span class="fs-6 fw-medium text-dark lh-1">${{ number_format(ceil($product->min_discounted_price), 0) }}</span>
                        <span class="ms-2 text-muted text-decoration-line-through lh-1" style="font-size: 0.8rem;">${{ number_format(ceil($product->min_price), 0) }}</span>
                    @else
                        <span class="fs-6 fw-medium text-dark lh-1">${{ number_format(ceil($product->min_price), 0) }}</span>
                    @endif
                @else
                    <span class="fs-6 fw-medium text-dark lh-1">N/A</span>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .text-main { color: var(--text-main); }
    .hover-primary:hover { color: var(--primary-color) !important; }
    .transition { transition: var(--transition-medium); }
    
    .quick-actions-overlay {
        transform: translateY(100%);
        opacity: 0;
        transition: var(--transition-slow);
    }
    
    .product-card:hover .quick-actions-overlay {
        transform: translateY(0);
        opacity: 1;
    }
    
    .hover-primary-btn:hover {
        background-color: var(--primary-color) !important;
        color: white !important;
    }
    
    [data-bs-theme="dark"] .product-card {
        background-color: transparent !important;
    }
    [data-bs-theme="dark"] .product-card .text-dark {
        color: var(--text-light) !important;
    }
</style>
