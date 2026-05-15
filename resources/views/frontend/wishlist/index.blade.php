@extends('frontend.layouts.app')

@section('title', 'My Wishlist - E-Shop')

@section('content')
<div class="bg-light py-4 border-bottom mb-5">
    <div class="container">
        <h1 class="display-6 fw-bold mb-1">My Wishlist</h1>
        <p class="text-muted mb-0">Your favorite items saved for later.</p>
    </div>
</div>

<div class="container mb-5 pb-5">
    @if(!$wishlist || $wishlist->items->isEmpty())
        <div class="card border-0 shadow-sm rounded-4 py-5 text-center bg-white">
            <div class="card-body py-5">
                <div class="mb-4">
                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 100px; height: 100px;">
                        <i class="bi bi-heart text-muted opacity-25" style="font-size: 3rem;"></i>
                    </div>
                </div>
                <h2 class="fw-bold mb-3">Your wishlist is empty</h2>
                <p class="text-muted mb-4 fs-5 mx-auto" style="max-width: 500px;">Explore our collection and add your favorite items here. We'll keep them safe for when you're ready to buy!</p>
                <a href="{{ route('frontend.products.index') }}" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow-sm transition-transform hover-scale">Discover Products</a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($wishlist->items as $item)
                @php $product = $item->product; @endphp
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card wishlist-card border-0 shadow-sm rounded-4 overflow-hidden h-100 bg-white">
                        <!-- Product Image Section -->
                        <div class="position-relative overflow-hidden bg-light" style="height: 280px;">
                            <a href="{{ route('frontend.products.show', $product->slug) }}" class="d-block h-100">
                                @if($product->galleries->count() > 0)
                                    <img src="{{ asset('storage/' . $product->galleries->first()->image_url) }}" class="card-img-top object-fit-cover w-100 h-100 transition-scale" alt="{{ $product->name }}">
                                @else
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center">
                                        <i class="bi bi-image text-secondary opacity-50 fs-1"></i>
                                    </div>
                                @endif
                            </a>
                            
                            <!-- Premium Remove from Wishlist Button -->
                            <form action="{{ route('frontend.wishlist.remove', $item->id) }}" method="POST" class="position-absolute top-0 end-0 p-3 z-2">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-glass-danger rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;" title="Remove from Wishlist">
                                    <i class="bi bi-trash3-fill"></i>
                                </button>
                            </form>

                            <!-- Quick Badge Example (Sale/New) -->
                            <div class="position-absolute top-0 start-0 p-3 z-1">
                                <span class="badge bg-primary rounded-pill px-3 py-2 shadow-sm fw-bold small">SAVED</span>
                            </div>
                        </div>

                        <!-- Product Content Section -->
                        <div class="card-body d-flex flex-column p-4">
                            <div class="mb-2">
                                <span class="text-muted text-uppercase fw-bold letter-spacing-1" style="font-size: 0.65rem;">{{ $product->brand->name ?? 'E-SHOP' }}</span>
                            </div>
                            
                            <h6 class="card-title fw-bold mb-3">
                                <a href="{{ route('frontend.products.show', $product->slug) }}" class="text-dark text-decoration-none hover-primary transition line-clamp-2" title="{{ $product->name }}">
                                    {{ $product->name }}
                                </a>
                            </h6>
                            
                            <div class="mt-auto pt-3 border-top d-flex align-items-center justify-content-between">
                                <div>
                                    <span class="text-muted small d-block mb-1">Price</span>
                                    <span class="fw-bold text-dark h5 mb-0">
                                        @if($product->variants->count() > 0)
                                            ${{ number_format($product->variants->min('price'), 2) }}
                                        @else
                                            ${{ number_format($product->base_price, 2) }}
                                        @endif
                                    </span>
                                </div>
                                <a href="{{ route('frontend.products.show', $product->slug) }}" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm btn-sm transition-transform hover-scale">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    .letter-spacing-1 { letter-spacing: 1px; }
    .transition { transition: all 0.2s ease; }
    .transition-scale { transition: transform 0.5s ease; }
    .wishlist-card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); border: 1px solid rgba(0,0,0,0.05) !important; }
    .wishlist-card:hover { transform: translateY(-8px); box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important; border-color: var(--primary-color) !important; }
    .wishlist-card:hover .transition-scale { transform: scale(1.1); }
    
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;  
        overflow: hidden;
    }

    /* Highly Visible Remove Button */
    .btn-glass-danger {
        background: white !important;
        border: 1px solid rgba(220, 53, 69, 0.4) !important;
        color: #dc3545 !important;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .btn-glass-danger i {
        color: #dc3545 !important;
    }
    .btn-glass-danger:hover {
        background: #dc3545 !important;
        color: white !important;
        transform: scale(1.1) rotate(90deg);
        box-shadow: 0 6px 15px rgba(220, 53, 69, 0.4);
    }
    .btn-glass-danger:hover i {
        color: white !important;
    }

    .hover-scale:hover { transform: scale(1.05); }
    .hover-primary:hover { color: var(--primary-color) !important; }

    [data-bs-theme="dark"] .wishlist-card { background-color: #1a1d20 !important; }
    [data-bs-theme="dark"] .btn-glass-danger { 
        background: #212529 !important;
        border-color: rgba(220, 53, 69, 0.6) !important;
    }
    [data-bs-theme="dark"] .btn-glass-danger i {
        color: #ffffff !important;
    }
    [data-bs-theme="dark"] .btn-glass-danger:hover {
        background: #dc3545 !important;
    }
    [data-bs-theme="dark"] .btn-glass-danger:hover i {
        color: #ffffff !important;
    }
</style>
@endpush
