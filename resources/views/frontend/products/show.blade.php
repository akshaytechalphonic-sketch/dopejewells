@extends('frontend.layouts.app')

@section('title', $product->meta_title ?: $product->name . ' - E-Shop')
@section('meta_description', $product->meta_description ?: Str::limit(strip_tags($product->description), 160))
@section('meta_keywords', $product->meta_keywords)

@section('schema_markup')
    @if(!empty($product->schema_markup))
        {!! $product->schema_markup !!}
    @endif
@endsection

@section('content')
<!-- Breadcrumb -->
<div class="bg-light py-3 border-bottom mb-4">
    <div class="container d-flex align-items-center justify-content-between">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted transition hover-primary">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('frontend.products.index') }}" class="text-decoration-none text-muted transition hover-primary">Products</a></li>
                <li class="breadcrumb-item active fw-medium" aria-current="page">{{ Str::limit($product->name, 30) }}</li>
            </ol>
        </nav>
        
        <!-- Next/Prev Buttons (Visual only) -->
        {{-- <div class="d-none d-md-flex gap-2">
            <button class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 32px; height: 32px; padding: 0;" title="Previous Product"><i class="bi bi-chevron-left"></i></button>
            <button class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 32px; height: 32px; padding: 0;" title="Next Product"><i class="bi bi-chevron-right"></i></button>
        </div> --}}
    </div>
</div>

<div class="container mb-5 pb-5">
    <div class="row gx-lg-5 mb-5">
        
        <!-- Product Image Gallery -->
        <div class="col-lg-6 mb-4 mb-lg-0">
            <div class="d-flex flex-column flex-md-row gap-3">
                <!-- Thumbnails (Vertical on MD+, Horizontal on Mobile) -->
                <div class="d-flex flex-md-column gap-2 order-2 order-md-1 overflow-auto gallery-thumbnails" style="max-height: 600px;">
                    @if($product->galleries->count() > 0)
                        @foreach($product->galleries as $gallery)
                            <div class="thumbnail-wrapper rounded-3 overflow-hidden border cursor-pointer {{ $loop->first ? 'active' : '' }}" onclick="updateMainImage(this, '{{ asset('storage/' . $gallery->image_url) }}')" style="width: 80px; height: 80px; min-width: 80px;">
                                <img src="{{ asset('storage/' . $gallery->image_url) }}" class="w-100 h-100 object-fit-cover transition" alt="Thumbnail">
                            </div>
                        @endforeach
                    @else
                        <!-- Placeholder Thumbnails -->
                        @for($i=0; $i<4; $i++)
                            <div class="thumbnail-wrapper rounded-3 overflow-hidden border cursor-pointer {{ $i==0 ? 'active' : '' }} bg-light d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; min-width: 80px;">
                                <i class="bi bi-image text-secondary opacity-50 fs-4"></i>
                            </div>
                        @endfor
                    @endif
                </div>

                <!-- Main Image Window -->
                <div class="order-1 order-md-2 flex-grow-1 position-relative rounded-4 overflow-hidden border bg-light shadow-sm" style="height: 500px; @media (min-width: 768px) { height: 600px; }">
                    <img id="mainImage" src="{{ $product->galleries->count() > 0 ? asset('storage/' . $product->galleries->first()->image_url) : 'data:image/svg+xml;charset=UTF-8,%3Csvg%20width%3D%22800%22%20height%3D%22400%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%20800%20400%22%20preserveAspectRatio%3D%22none%22%3E%3Crect%20width%3D%22100%25%22%20height%3D%22100%25%22%20fill%3D%22%23e9ecef%22%3E%3C%2Frect%3E%3C%2Fsvg%3E' }}" class="w-100 h-100 object-fit-cover zoomable" alt="{{ $product->name }}">
                    
                    <!-- Zoom Icon Hint -->
                    <div class="position-absolute bottom-0 end-0 m-3 bg-white rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; opacity: 0.8; pointer-events: none;">
                        <i class="bi bi-zoom-in text-dark"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Details Panel -->
        <div class="col-lg-6">
            <div class="d-flex justify-content-between align-items-start mb-2">
                @if($product->brand)
                    <span class="text-primary fw-bold text-uppercase letter-spacing-1 small">{{ $product->brand->name }}</span>
                @else
                    <span class="text-primary fw-bold text-uppercase letter-spacing-1 small">E-SHOP BRAND</span>
                @endif
                
                <div class="d-flex align-items-center gap-2">
                    {{-- <button class="btn btn-outline-secondary btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;" title="Share"><i class="bi bi-share"></i></button> --}}
                    <!-- AJAX wishlist toggle -->
                    @php
                        $inWishlist = false;
                        if(Auth::guard('buyer')->check()) {
                            $inWishlist = \App\Models\WishlistItem::whereHas('wishlist', function($q) {
                                $q->where('customer_id', Auth::guard('buyer')->id());
                            })->where('product_id', $product->id)->exists();
                        }
                    @endphp
                    <button type="button" 
                            class="btn wishlist-toggle {{ $inWishlist ? 'btn-danger' : 'btn-light' }} btn-sm rounded-circle d-flex align-items-center justify-content-center shadow-sm border" 
                            data-product-id="{{ $product->id }}"
                            style="width: 35px; height: 35px;" 
                            title="{{ $inWishlist ? 'Remove from Wishlist' : 'Add to Wishlist' }}">
                        <i class="bi {{ $inWishlist ? 'bi-heart-fill' : 'bi-heart' }} {{ $inWishlist ? '' : 'text-danger' }}"></i>
                    </button>
                </div>
            </div>

            <h1 class="fw-bold fs-2 mb-3 text-dark font-serif" style="line-height: 1.2;">{{ $product->name }}</h1>

            <div class="d-flex align-items-center mb-4 pb-3 border-bottom border-secondary border-opacity-25">
                <div class="text-secondary fs-6 me-2 d-flex">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-half"></i>
                </div>
                <a href="#reviews" class="text-muted text-decoration-none hover-primary transition small font-serif letter-spacing-1">4.9 (124 reviews)</a>
                <span class="mx-3 text-muted opacity-50">|</span>
                <span class="text-dark small fw-medium d-flex align-items-center font-serif text-uppercase letter-spacing-1" style="font-size: 0.7rem;"><i class="bi bi-gem me-1 text-secondary"></i> Premium Quality</span>
            </div>
            
            <!-- Product Highlights -->
            {{-- <div class="mb-4 d-flex gap-3 flex-wrap">
                <div class="border rounded-0 p-2 px-3 text-center d-flex flex-column align-items-center" style="min-width: 100px;">
                    <i class="bi bi-gem fs-5 text-secondary mb-1"></i>
                    <span class="font-serif text-muted" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px;">18K Gold</span>
                </div>
                <div class="border rounded-0 p-2 px-3 text-center d-flex flex-column align-items-center" style="min-width: 100px;">
                    <i class="bi bi-patch-check fs-5 text-secondary mb-1"></i>
                    <span class="font-serif text-muted" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px;">IGI Certified</span>
                </div>
                <div class="border rounded-0 p-2 px-3 text-center d-flex flex-column align-items-center" style="min-width: 100px;">
                    <i class="bi bi-shield-check fs-5 text-secondary mb-1"></i>
                    <span class="font-serif text-muted" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px;">Lifetime War.</span>
                </div>
            </div> --}}

            <div class="mb-4 d-flex align-items-end gap-3 flex-wrap">
                @if($product->variants->count() > 0)
                    <h2 class="fw-bold text-dark mb-0 lh-1" id="priceDisplay" style="font-size: 2.5rem;">${{ number_format(ceil($product->min_discounted_price), 0) }}</h2>
                    <span class="text-muted text-decoration-line-through fs-5 mb-1 {{ $product->min_discounted_price < $product->min_price ? '' : 'd-none' }}" id="comparePriceDisplay">
                        ${{ number_format(ceil($product->min_price), 0) }}
                    </span>
                    @php $discount = $product->discount_info; @endphp
                    <span class="badge bg-danger rounded-pill fw-bold mb-2 px-3 py-2 shadow-sm fs-6 {{ $discount ? '' : 'd-none' }}" id="discountBadge">
                        {{ $discount['label'] ?? '' }}
                    </span>
                    <div class="w-100 mt-1"><span class="text-muted small fw-medium">Inclusive of all taxes</span></div>
                @else
                    <h2 class="fw-bold text-dark mb-0 lh-1">Price Unavailable</h2>
                @endif
            </div>

            <!-- Active Promotions Section -->
            @if($promotions->whereNotNull('code')->count() > 0 || ($bestPromo && $bestPromo->rules->count() > 0))
                <div class="mb-4 p-3 bg-primary-subtle rounded-4 border border-primary-subtle shadow-sm">
                    <h6 class="fw-bold text-primary mb-3"><i class="bi bi- megaphone me-2"></i>Special Offers</h6>
                    <div class="d-flex flex-column gap-2">
                        @if($bestPromo && $bestPromo->rules->count() > 0)
                            @foreach($bestPromo->rules as $rule)
                                @if($rule->rule_type == 'bogo')
                                    <div class="d-flex align-items-center gap-2 text-dark small fw-medium">
                                        <i class="bi bi-gift text-primary"></i>
                                        <span>Buy {{ $rule->configuration['buy_qty'] }} Get {{ $rule->configuration['get_qty'] }} FREE! (Applied automatically)</span>
                                    </div>
                                @endif
                            @endforeach
                        @endif

                        @foreach($promotions->whereNotNull('code') as $coupon)
                            <div class="d-flex align-items-center justify-content-between gap-2 p-2 bg-white rounded-3 border">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-ticket-perforated text-primary fs-5"></i>
                                    <div>
                                        <div class="fw-bold text-dark small">{{ $coupon->name }}</div>
                                        <div class="text-muted x-small">Use code: <span class="fw-bold text-primary">{{ $coupon->code }}</span></div>
                                    </div>
                                </div>
                                <button class="btn btn-sm btn-outline-primary rounded-pill px-3 copy-code-btn" data-code="{{ $coupon->code }}">
                                    Copy
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- <p class="text-muted fs-6 mb-4 lh-lg">{!! $product->description !!}</p> --}}

            <form action="{{ route('frontend.cart.add') }}" method="POST" class="mb-5">
                @csrf
                @if($product->variants->count() > 0)
                    @php
                        $groupedAttributes = [];
                        foreach($product->variants as $variant) {
                            foreach($variant->attributeValues as $av) {
                                $attrName = $av->attribute->name;
                                $attrId = $av->attribute->id;
                                if(!isset($groupedAttributes[$attrId])) {
                                    $groupedAttributes[$attrId] = [
                                        'name' => $attrName,
                                        'values' => []
                                    ];
                                }
                                $groupedAttributes[$attrId]['values'][$av->id] = $av->value;
                            }
                        }
                    @endphp

                    <!-- Dynamic Attribute Selectors -->
                    @foreach($groupedAttributes as $attrId => $attr)
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="fw-bold text-dark mb-0">{{ $attr['name'] }}</label>
                                @if(Str::lower($attr['name']) == 'size')
                                    <a href="#" class="text-primary small text-decoration-none" data-bs-toggle="modal" data-bs-target="#sizeGuideModal"><i class="bi bi-rulers me-1"></i> Size Guide</a>
                                @endif
                            </div>
                            
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($attr['values'] as $valueId => $value)
                                    <input type="radio" 
                                           class="btn-check attribute-radio" 
                                           name="attribute_{{ $attrId }}" 
                                           id="attr_{{ $valueId }}" 
                                           value="{{ $valueId }}" 
                                           autocomplete="off" 
                                           @if($loop->first) checked @endif>
                                    <label class="btn btn-outline-secondary rounded-3 px-4 py-2" for="attr_{{ $valueId }}">
                                        {{ $value }}
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    <input type="hidden" name="variant_id" id="selectedVariantId" value="{{ $product->variants->first()->id }}">

                    <!-- Quantity & Add to Cart Action -->
                    <div class="row gx-3 align-items-end mb-4" id="mainAddToCartArea">
                        <div class="col-auto">
                            <label class="fw-bold text-dark mb-2 d-block font-serif text-uppercase letter-spacing-1" style="font-size: 0.8rem;">Qty</label>
                            <div class="input-group border rounded-0 bg-white p-1" style="width: 120px;">
                                <button class="btn btn-link text-dark px-2 shadow-none text-decoration-none" type="button" onclick="const q=document.getElementById('quantity'); q.value=Math.max(1, parseInt(q.value)-1)"><i class="bi bi-dash"></i></button>
                                <input type="number" class="form-control border-0 text-center bg-transparent fw-bold p-0 shadow-none font-serif" id="quantity" name="quantity" value="1" min="1" max="10" readonly>
                                <button class="btn btn-link text-dark px-2 shadow-none text-decoration-none" type="button" onclick="const q=document.getElementById('quantity'); q.value=Math.min(10, parseInt(q.value)+1)"><i class="bi bi-plus"></i></button>
                            </div>
                        </div>
                        <div class="col">
                            <button type="submit" class="btn btn-primary w-100 rounded-0 py-3 fw-bold shadow-sm btn-add-cart position-relative overflow-hidden d-flex align-items-center justify-content-center gap-2 font-serif text-uppercase letter-spacing-1 transition-medium">
                                <i class="bi bi-bag"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </div>
                @else
                    <div class="alert alert-warning border-0 rounded-4 shadow-sm py-4 text-center">
                        <i class="bi bi-envelope-x fs-1 d-block mb-2"></i>
                        <h5 class="fw-bold">Out of Stock</h5>
                        <p class="mb-0 text-muted">This item is currently unavailable. Please check back later.</p>
                    </div>
                @endif
                
                <!-- Stock Status & Trust Badges -->
                <div class="d-flex flex-column gap-2 p-4 bg-light rounded-4 border">
                    <div class="d-flex align-items-center justify-content-between">
                        <div id="stockStatusWrapper" class="d-flex align-items-center gap-2 fw-medium">
                            <span class="position-relative d-flex h-3 w-3">
                              <span class="animate-ping position-absolute h-100 w-100 rounded-circle bg-success opacity-75"></span>
                              <span class="position-relative rounded-circle bg-success" style="width: 12px; height: 12px;"></span>
                            </span>
                            <span id="stockStatusText" class="text-success">In Stock - Ready to Ship</span>
                        </div>
                        <span class="text-muted small" id="skuDisplay">SKU: {{ $product->variants->first()->sku ?? 'N/A' }}</span>
                    </div>
                    <hr class="my-2 border-secondary opacity-25">
                    <ul class="list-unstyled mb-0 d-flex flex-wrap gap-4 small text-muted fw-medium">
                        <li><i class="bi bi-truck me-2 fs-5 text-dark"></i> Free Shipping on orders over $50</li>
                        <li><i class="bi bi-arrow-return-left me-2 fs-5 text-dark"></i> 30-Day Easy Returns</li>
                        <li><i class="bi bi-shield-check me-2 fs-5 text-dark"></i> Secure Checkout</li>
                    </ul>
                </div>
            </form>
        </div>
    </div>

    <!-- Details, Specs, Reviews Tabs -->
    <div class="row mb-5">
        <div class="col-12">
            <ul class="nav nav-pills mb-4 border-bottom pb-2 gap-2" id="productTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active rounded-pill px-4 fw-bold" id="desc-tab" data-bs-toggle="pill" data-bs-target="#desc" type="button" role="tab" aria-controls="desc" aria-selected="true">Product Description</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-4 fw-bold text-muted bg-light border hover-primary transition" id="specs-tab" data-bs-toggle="pill" data-bs-target="#specs" type="button" role="tab" aria-controls="specs" aria-selected="false">Specifications</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-4 fw-bold text-muted bg-light border hover-primary transition" id="reviews-tab" data-bs-toggle="pill" data-bs-target="#reviews" type="button" role="tab" aria-controls="reviews" aria-selected="false">Reviews ({{$product->reviews->count()}})</button>
                </li>
            </ul>
            <div class="tab-content border rounded-4 bg-white p-4 p-md-5 shadow-sm" id="productTabContent">
                
                <!-- Description Tab -->
                <div class="tab-pane fade show active" id="desc" role="tabpanel" aria-labelledby="desc-tab">
                    <div class="row gx-5 align-items-center">
                        <div class="col-lg-7 mb-4 mb-lg-0">
                            <h4 class="fw-bold mb-4">Design & Performance Combined</h4>
                            <p class="text-muted lh-lg mb-4">{!! $product->description !!}</p>
                            <ul class="list-unstyled text-muted lh-lg d-flex flex-column gap-2 mb-0">
                                <li><i class="bi bi-check-lg text-primary me-2 fw-bold"></i> Ergonomic industry-leading design language.</li>
                                <li><i class="bi bi-check-lg text-primary me-2 fw-bold"></i> Constructed using premium, eco-friendly materials.</li>
                                <li><i class="bi bi-check-lg text-primary me-2 fw-bold"></i> Rigorously tested for durability and performance.</li>
                            </ul>
                        </div>
                        <div class="col-lg-5">
                            <div class="rounded-4 overflow-hidden bg-light border d-flex align-items-center justify-content-center" style="height: 300px;">
                                @if($product->galleries->count() > 0)
                                    <img src="{{ asset('storage/' . $product->galleries->last()->image_url) }}" class="w-100 h-100 object-fit-cover" alt="Detail Image">
                                @else
                                    <i class="bi bi-image text-secondary opacity-50 fs-1"></i>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Specs Tab -->
                <div class="tab-pane fade" id="specs" role="tabpanel" aria-labelledby="specs-tab">
                    <h4 class="fw-bold mb-4">Technical Specifications</h4>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover border">
                            <tbody>
                                <tr><th scope="row" class="w-25">Brand</th><td>{{ $product->brand->name ?? 'E-SHOP' }}</td></tr>
                                <tr><th scope="row">Categories</th><td>{{ $product->categories->pluck('name')->implode(', ') }}</td></tr>
                                <tr><th scope="row">Weight</th><td id="specWeight">{{ $product->weight ? $product->weight . ' kg' : 'N/A' }}</td></tr>
                                <tr><th scope="row">Dimensions</th><td id="specDimensions">{{ $product->length || $product->breadth || $product->height ? ($product->length ?? 0) . ' x ' . ($product->breadth ?? 0) . ' x ' . ($product->height ?? 0) . ' CM' : 'N/A' }}</td></tr>
                                {{-- <tr><th scope="row">Material</th><td>Premium Alloy / Synthetic Blend</td></tr>
                                <tr><th scope="row">Warranty</th><td>1 Year Limited Manufacturer Warranty</td></tr> --}}
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Reviews Tab -->
                <div class="tab-pane fade" id="reviews" role="tabpanel" aria-labelledby="reviews-tab">
                    <div class="row gx-5">
                        <div class="col-lg-4 mb-5 mb-lg-0 border-end-lg pe-lg-5">
                            <h4 class="fw-bold mb-4 font-serif">Customer Reviews</h4>
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <h1 class="display-3 fw-bold mb-0 font-serif">{{ number_format($averageRating, 1) }}</h1>
                                <div class="d-flex flex-column">
                                    <div class="text-warning fs-5">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $averageRating)
                                                <i class="bi bi-star-fill"></i>
                                            @elseif($i - 0.5 <= $averageRating)
                                                <i class="bi bi-star-half"></i>
                                            @else
                                                <i class="bi bi-star"></i>
                                            @endif
                                        @endfor
                                    </div>
                                    <span class="text-muted small">Based on {{ $reviews->count() }} reviews</span>
                                </div>
                            </div>
                            <button class="btn btn-outline-dark w-100 rounded-0 fw-bold font-serif text-uppercase letter-spacing-1 py-3" data-bs-toggle="modal" data-bs-target="#reviewModal">Write a Review</button>
                        </div>
                        <div class="col-lg-8 ps-lg-5">
                            @forelse($reviews as $review)
                                <div class="mb-4 pb-4 border-bottom">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center fw-bold font-serif" style="width: 40px; height: 40px;">
                                                {{ strtoupper(substr($review->customer->name ?? 'G', 0, 2)) }}
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold font-serif">{{ $review->customer->name ?? 'Guest User' }}</h6>
                                                <div class="text-warning small">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>
                                                    @endfor
                                                </div>
                                            </div>
                                        </div>
                                        <span class="text-muted small italic">{{ $review->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-muted mb-0 lh-lg">{{ $review->review }}</p>
                                </div>
                            @empty
                                <div class="text-center py-5">
                                    <i class="bi bi-chat-left-dots fs-1 text-muted opacity-50 mb-3 d-block"></i>
                                    <p class="text-muted font-serif italic">No reviews yet. Be the first to review this product!</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Related Products -->
    <div class="pt-5 border-top">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <span class="text-secondary fw-bold text-uppercase letter-spacing-1 mb-2 d-block font-serif" style="font-size: 0.8rem;">Discover More</span>
                <h3 class="fw-bold display-6 mb-0 font-serif text-dark">You Might Also Like</h3>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-dark rounded-0 transition hover-gold" style="width: 45px; height: 45px; padding: 0;"><i class="bi bi-arrow-left"></i></button>
                <button class="btn btn-outline-dark rounded-0 transition hover-gold" style="width: 45px; height: 45px; padding: 0;"><i class="bi bi-arrow-right"></i></button>
            </div>
        </div>
        
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4 flex-nowrap overflow-auto pb-4 custom-scrollbar">
            @php $relatedProducts = \App\Models\Product::with(['variants', 'galleries', 'brand'])->inRandomOrder()->take(5)->get(); @endphp
            @foreach($relatedProducts as $relProduct)
                <div class="col" style="min-width: 250px;">
                    <x-product-card :product="$relProduct" />
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Review Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-0">
            <div class="modal-header bg-dark text-white rounded-0 border-0 py-3">
                <h5 class="modal-title font-serif text-uppercase letter-spacing-1" id="reviewModalLabel">Write a Review</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('frontend.reviews.store') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div class="modal-body p-4">
                    <div class="mb-4 text-center">
                        <label class="form-label d-block fw-bold font-serif text-uppercase letter-spacing-1 mb-3">Your Rating</label>
                        <div class="rating-input fs-2 text-muted d-flex justify-content-center gap-2">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star cursor-pointer transition rating-star" data-rating="{{ $i }}"></i>
                            @endfor
                        </div>
                        <input type="hidden" name="rating" id="ratingValue" value="5" required>
                    </div>
                    <div class="mb-3">
                        <label for="review" class="form-label fw-bold font-serif text-uppercase letter-spacing-1 small">Your Review</label>
                        <textarea class="form-control rounded-0 border-dark border-opacity-25" id="review" name="review" rows="4" placeholder="Tell us about your experience..." required></textarea>
                    </div>
                    @guest('buyer')
                        <div class="alert alert-info rounded-0 border-0 small mb-0">
                            <i class="bi bi-info-circle me-2"></i> You are reviewing as a guest. <a href="{{ route('login') }}" class="fw-bold text-dark">Login</a> to link this review to your account.
                        </div>
                    @endguest
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="submit" class="btn btn-dark w-100 rounded-0 py-3 fw-bold font-serif text-uppercase letter-spacing-1 transition hover-gold">Submit Review</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const stars = document.querySelectorAll('.rating-star');
        const ratingInput = document.getElementById('ratingValue');

        stars.forEach(star => {
            star.addEventListener('click', function() {
                const rating = this.getAttribute('data-rating');
                ratingInput.value = rating;
                
                stars.forEach(s => {
                    if (s.getAttribute('data-rating') <= rating) {
                        s.classList.remove('bi-star');
                        s.classList.add('bi-star-fill', 'text-warning');
                    } else {
                        s.classList.remove('bi-star-fill', 'text-warning');
                        s.classList.add('bi-star');
                    }
                });
            });

            star.addEventListener('mouseover', function() {
                const rating = this.getAttribute('data-rating');
                stars.forEach(s => {
                    if (s.getAttribute('data-rating') <= rating) {
                        s.classList.add('text-warning');
                    }
                });
            });

            star.addEventListener('mouseout', function() {
                const currentRating = ratingInput.value;
                stars.forEach(s => {
                    if (s.getAttribute('data-rating') > currentRating) {
                        s.classList.remove('text-warning');
                    }
                });
            });
        });
        
        // Initial state
        const initialRating = ratingInput.value;
        stars.forEach(s => {
            if (s.getAttribute('data-rating') <= initialRating) {
                s.classList.remove('bi-star');
                s.classList.add('bi-star-fill', 'text-warning');
            }
        });
    });
</script>

<!-- Sticky Bottom Add to Cart (Desktop & Mobile) -->
<div id="stickyAddToCart" class="position-fixed bottom-0 start-0 w-100 bg-white border-top shadow-lg z-3 transition" style="transform: translateY(100%);">
    <div class="container py-3 d-flex align-items-center justify-content-between">
        <div class="d-none d-md-flex align-items-center gap-3">
            @if($product->galleries->count() > 0)
                <img src="{{ asset('storage/' . $product->galleries->first()->image_url) }}" style="width: 50px; height: 50px; object-fit: cover;" class="border" alt="{{ $product->name }}">
            @endif
            <div>
                <h6 class="mb-0 font-serif fw-bold text-dark">{{ Str::limit($product->name, 40) }}</h6>
                <span class="text-muted font-serif fw-medium" id="stickyPriceDisplay">${{ number_format(ceil($product->min_discounted_price ?? $product->min_price), 0) }}</span>
            </div>
        </div>
        
        <div class="d-flex align-items-center gap-3 w-100 w-md-auto justify-content-between justify-content-md-end">
            <div class="d-md-none">
                <span class="text-dark font-serif fw-bold fs-5" id="stickyPriceDisplayMobile">${{ number_format(ceil($product->min_discounted_price ?? $product->min_price), 0) }}</span>
            </div>
            <button class="btn btn-primary rounded-0 px-4 py-2 font-serif text-uppercase letter-spacing-1 shadow-none" onclick="document.querySelector('.btn-add-cart').click();">
                Add to Cart
            </button>
        </div>
    </div>
</div>

<style>
    .transition { transition: all 0.3s ease; }
    .hover-primary:hover { color: var(--primary-color) !important; background-color: var(--bg-white) !important;}
    
    /* Nav pill tweaks */
    #productTab .nav-link { border: 1px solid transparent; border-radius: 0; font-family: var(--font-serif); }
    #productTab .nav-link.active { background-color: var(--primary-color); border-color: var(--primary-color); box-shadow: none; color: white !important;}
    
    
    /* Variant Radio Buttons styling */
    .variant-label { border-color: #dee2e6; color: var(--text-main); transition: all 0.2s; font-family: var(--font-sans); text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; }
    .variant-radio:checked + .variant-label { 
        background-color: var(--primary-color); 
        color: white; 
        border-color: var(--primary-color);
        box-shadow: none;
    }
    .variant-label:hover { border-color: var(--primary-color); }

    /* Thumbnail selection */
    .thumbnail-wrapper.active { border: 2px solid var(--primary-color) !important; opacity: 1; }
    .thumbnail-wrapper:not(.active) { opacity: 0.5; }
    .thumbnail-wrapper:not(.active):hover { opacity: 1; }
    
    /* Zoom effect on main image */
    .zoomable { transition: transform 0.2s ease-out; }
    .zoomable-container { cursor: crosshair; }

    /* Custom Scrollbar for related products */
    .custom-scrollbar::-webkit-scrollbar { height: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: var(--secondary-color); }
    
    @keyframes ping { 75%, 100% { transform: scale(2); opacity: 0; } }
    .animate-ping { animation: ping 1.5s cubic-bezier(0, 0, 0.2, 1) infinite; }
</style>
@endsection

@push('scripts')
<script>
    // Image Gallery Thumbnail Click
    function updateMainImage(thumbElement, srcUrl) {
        document.getElementById('mainImage').src = srcUrl;
        document.querySelectorAll('.thumbnail-wrapper').forEach(el => el.classList.remove('active'));
        thumbElement.classList.add('active');
    }

    // JS Image Zoom Logic (Inner Zoom)
    document.addEventListener('DOMContentLoaded', () => {
        const imageContainer = document.getElementById('mainImage').parentElement;
        const mainImage = document.getElementById('mainImage');
        
        imageContainer.classList.add('zoomable-container');

        imageContainer.addEventListener('mousemove', function(e) {
            const rect = imageContainer.getBoundingClientRect();
            const x = e.clientX - rect.left; // x position within the element.
            const y = e.clientY - rect.top;  // y position within the element.
            
            // Calculate percentage
            const xPercent = (x / rect.width) * 100;
            const yPercent = (y / rect.height) * 100;

            mainImage.style.transformOrigin = `${xPercent}% ${yPercent}%`;
            mainImage.style.transform = "scale(2)"; // Zoom factor
        });

        imageContainer.addEventListener('mouseleave', function() {
            mainImage.style.transformOrigin = "center center";
            mainImage.style.transform = "scale(1)";
        });

        // Multi-Attribute Selection Logic
        @php
            $variantMap = $product->variants->map(function($v) {
                return [
                    'id' => $v->id,
                    'price' => (float)$v->discounted_price,
                    'original_price' => (float)$v->price,
                    'stock' => (int)$v->stock_quantity,
                    'sku' => $v->sku,
                    'weight' => $v->weight ? $v->weight . ' kg' : 'N/A',
                    'dimensions' => ($v->length || $v->breadth || $v->height) ? ($v->length ?? 0) . ' x ' . ($v->breadth ?? 0) . ' x ' . ($v->height ?? 0) . ' CM' : 'N/A',
                    'attributes' => $v->attributeValues->pluck('id')->toArray(),
                    'images' => $v->galleries->map(function($g) {
                        return asset('storage/' . $g->image_url);
                    })->toArray()
                ];
            });
        @endphp
        
        const variantMap = @json($variantMap);
        const bestPromo = @json($bestPromo);
        const defaultMainImage = "{{ $product->galleries->count() > 0 ? asset('storage/' . $product->galleries->first()->image_url) : 'data:image/svg+xml;charset=UTF-8,%3Csvg%20width%3D%22800%22%20height%3D%22400%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%20800%20400%22%20preserveAspectRatio%3D%22none%22%3E%3Crect%20width%3D%22100%25%22%20height%3D%22100%25%22%20fill%3D%22%23e9ecef%22%3E%3C%2Frect%3E%3C%2Fsvg%3E' }}";
        
        let initialThumbnailsHtml = '';

        function updateSelectedVariant() {
            const selectedValueIds = Array.from(document.querySelectorAll('.attribute-radio:checked'))
                                          .map(el => parseInt(el.value));
            
            // Find the variant that has all the selected attribute values
            let matchingVariant = null;
            if (selectedValueIds.length > 0) {
                matchingVariant = variantMap.find(v => {
                    return selectedValueIds.every(id => v.attributes.includes(id));
                });
            } else {
                // For simple products, just use the first/default variant
                matchingVariant = variantMap[0];
            }

            const priceDisplay = document.getElementById('priceDisplay');
            const comparePriceDisplay = document.getElementById('comparePriceDisplay');
            const skuDisplay = document.getElementById('skuDisplay');
            const selectedVariantId = document.getElementById('selectedVariantId');
            const wrapper = document.getElementById('stockStatusWrapper');
            const text = document.getElementById('stockStatusText');
            const addBtn = document.querySelector('.btn-add-cart');

            if (matchingVariant) {
                let currentPrice = matchingVariant.price;
                let origPrice = matchingVariant.original_price;

                priceDisplay.innerText = '$' + Math.ceil(currentPrice).toLocaleString();
                
                if (origPrice > currentPrice) {
                    if (comparePriceDisplay) {
                        comparePriceDisplay.innerText = '$' + Math.ceil(origPrice).toLocaleString();
                        comparePriceDisplay.classList.remove('d-none');
                    }
                    const badge = document.getElementById('discountBadge');
                    if (badge) {
                        const diff = origPrice - currentPrice;
                        const percent = Math.round((diff / origPrice) * 100);
                        // Show percentage if it was a percentage discount, else show amount
                        // But for simplicity in JS, we can just show percentage or re-calculate
                        badge.innerText = percent + '% OFF';
                        badge.classList.remove('d-none');
                    }
                } else {
                    if (comparePriceDisplay) comparePriceDisplay.classList.add('d-none');
                    const badge = document.getElementById('discountBadge');
                    if (badge) badge.classList.add('d-none');
                }
                
                skuDisplay.innerText = 'SKU: ' + (matchingVariant.sku || 'N/A');
                
                const specWeight = document.getElementById('specWeight');
                const specDimensions = document.getElementById('specDimensions');
                if (specWeight) specWeight.innerText = matchingVariant.weight;
                if (specDimensions) specDimensions.innerText = matchingVariant.dimensions;

                selectedVariantId.value = matchingVariant.id;

                // Update Gallery
                const mainImage = document.getElementById('mainImage');
                const thumbContainer = document.querySelector('.gallery-thumbnails');
                
                if (matchingVariant.images && matchingVariant.images.length > 0) {
                    mainImage.src = matchingVariant.images[0];
                    
                    let thumbHtml = '';
                    matchingVariant.images.forEach((imgUrl, idx) => {
                        thumbHtml += `
                            <div class="thumbnail-wrapper rounded-3 overflow-hidden border cursor-pointer ${idx === 0 ? 'active' : ''}" onclick="updateMainImage(this, '${imgUrl}')" style="width: 80px; height: 80px; min-width: 80px;">
                                <img src="${imgUrl}" class="w-100 h-100 object-fit-cover transition" alt="Thumbnail">
                            </div>`;
                    });
                    thumbContainer.innerHTML = thumbHtml;
                } else {
                    mainImage.src = defaultMainImage;
                    if (initialThumbnailsHtml) {
                        thumbContainer.innerHTML = initialThumbnailsHtml;
                    }
                }
                
                if(matchingVariant.stock > 0) {
                    text.innerText = 'In Stock - Ready to Ship';
                    text.className = 'text-success';
                    wrapper.querySelector('.bg-success').parentElement.style.display = 'block';
                    addBtn.classList.remove('disabled');
                    addBtn.disabled = false;
                } else {
                    text.innerText = 'Out of Stock';
                    text.className = 'text-danger';
                    wrapper.querySelector('.bg-success').parentElement.style.display = 'none';
                    addBtn.classList.add('disabled');
                    addBtn.disabled = true;
                }
            } else {
                text.innerText = 'Combination Unavailable';
                text.className = 'text-muted';
                wrapper.querySelector('.bg-success').parentElement.style.display = 'none';
                addBtn.classList.add('disabled');
                addBtn.disabled = true;
                skuDisplay.innerText = 'SKU: N/A';
            }
        }

        document.querySelectorAll('.attribute-radio').forEach(radio => {
            radio.addEventListener('change', updateSelectedVariant);
        });

        // Initialize display with robustness
        function initVariantSelector() {
            const thumbContainer = document.querySelector('.gallery-thumbnails');
            if (thumbContainer && !initialThumbnailsHtml) {
                initialThumbnailsHtml = thumbContainer.innerHTML;
            }
            updateSelectedVariant();
        }

        if (document.readyState === 'loading') {
            window.addEventListener('DOMContentLoaded', initVariantSelector);
        } else {
            initVariantSelector();
        }
        

        // Copy Code Functionality
        document.querySelectorAll('.copy-code-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const code = this.getAttribute('data-code');
                navigator.clipboard.writeText(code).then(() => {
                    const originalText = this.innerText;
                    this.innerText = 'Copied!';
                    this.classList.replace('btn-outline-primary', 'btn-success');
                    setTimeout(() => {
                        this.innerText = originalText;
                        this.classList.replace('btn-success', 'btn-outline-primary');
                    }, 2000);
                });
            });
        });
        
        // Sticky Add to Cart Logic
        const mainAddToCartArea = document.getElementById('mainAddToCartArea');
        const stickyBar = document.getElementById('stickyAddToCart');
        
        if (mainAddToCartArea && stickyBar) {
            window.addEventListener('scroll', function() {
                const rect = mainAddToCartArea.getBoundingClientRect();
                // If main add to cart button scrolled out of view upwards
                if (rect.bottom < 0) {
                    stickyBar.style.transform = 'translateY(0)';
                } else {
                    stickyBar.style.transform = 'translateY(100%)';
                }
            });
        }
    });
</script>
@endpush
