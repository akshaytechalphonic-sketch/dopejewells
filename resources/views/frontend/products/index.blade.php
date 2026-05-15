@extends('frontend.layouts.app')

@section('title', $page->meta_title ?: $page->title)
@section('meta_description', $page->meta_description)
@section('meta_keywords', $page->meta_keywords)
@section('schema_markup')
    @if(!empty($page->schema_markup))
            {!! $page->schema_markup !!}
    @endif
@endsection

@section('content')

<!-- Page Header -->
<div class="bg-dark text-white py-5 position-relative overflow-hidden mb-5" style="min-height: 350px;">
    <div class="position-absolute align-items-center justify-content-center h-100 w-100 top-0 start-0 d-none d-lg-flex opacity-10" style="pointer-events: none; z-index: 0; background-image: url('{{ asset('storage/' . $banners->image_path) }}'); background-size: cover; background-position: center; filter: grayscale(100%);"></div>
    <div class="container position-relative z-1 text-center py-4">
        <h1 class="display-4 fw-bold mb-3 font-serif"> {{$banners->title}}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0 font-serif text-uppercase letter-spacing-1" style="font-size: 0.8rem;">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none hover-gold transition">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Jewelry</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container mb-5">
    <div class="row gx-4">
        
        <!-- Mobile Filter Toggle Button -->
        <div class="col-12 d-lg-none mb-3">
            <button class="btn btn-outline-secondary w-100 fw-bold d-flex justify-content-between align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#filterSidebar" aria-expanded="false" aria-controls="filterSidebar">
                <span><i class="bi bi-funnel me-2"></i> Filters</span>
                <i class="bi bi-chevron-down"></i>
            </button>
        </div>

        <!-- Sidebar / Filters -->
        <aside class="col-lg-3 collapse d-lg-block mb-4" id="filterSidebar">
            <div class="card border-0 rounded-0 sticky-top border-end pe-lg-3" style="top: 100px; z-index: 10;">
                <div class="card-header bg-white border-bottom-0 pt-2 pb-0 px-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 font-serif text-uppercase letter-spacing-1" style="font-size: 1rem;">Refine By</h5>
                    <a href="{{ route('frontend.products.index') }}" class="text-muted small text-decoration-none transition hover-gold font-serif">Clear all</a>
                </div>
                
                <div class="card-body p-4">
                    <form action="{{ route('frontend.products.index') }}" method="GET" id="filterForm">
                        <!-- Keep Search if present -->
                        @if(request('q'))
                            <input type="hidden" name="q" value="{{ request('q') }}">
                        @endif

                        <!-- Categories -->
                        <div class="mb-4 pb-4 border-bottom">
                            <h6 class="fw-bold mb-3 d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#collapseCategory" role="button" aria-expanded="true">
                                Categories <i class="bi bi-chevron-down small"></i>
                            </h6>
                            <div class="collapse show" id="collapseCategory">
                                <ul class="list-unstyled mb-0 d-flex flex-column gap-2 mt-2">
                                    @foreach($categories as $cat)
                                        <li class="form-check custom-radio">
                                            <input class="form-check-input" type="radio" name="category" id="cat_{{ $cat->id }}" value="{{ $cat->slug }}" {{ request('category') == $cat->slug || ($category && $category->id == $cat->id) ? 'checked' : '' }} onchange="document.getElementById('filterForm').submit()">
                                            <label class="form-check-label d-flex justify-content-between w-100 text-muted cursor-pointer font-serif" for="cat_{{ $cat->id }}">
                                                {{ $cat->name }}
                                                <span class="text-secondary small">({{ $cat->products_count }})</span>
                                            </label>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <!-- Price Range -->
                        <div class="mb-4 pb-4 border-bottom">
                            <h6 class="fw-bold mb-3 d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#collapsePrice" role="button" aria-expanded="true">
                                Price Range <i class="bi bi-chevron-down small"></i>
                            </h6>
                            <div class="collapse show" id="collapsePrice">
                                <div class="mt-2 text-muted small mb-2 d-flex justify-content-between">
                                    <span>$0</span>
                                    <span>$5000+</span>
                                </div>
                                <input type="range" class="form-range custom-range" min="0" max="5000" step="50" name="max_price" value="{{ request('max_price', 5000) }}" onchange="document.getElementById('maxPriceValue').innerText = this.value; document.getElementById('filterForm').submit()">
                                <div class="text-center fw-bold text-dark mt-2 font-serif">Up to $<span id="maxPriceValue">{{ request('max_price', 5000) }}</span></div>
                            </div>
                        </div>

                        <!-- Brands -->
                        <div class="mb-4 pb-4 border-bottom">
                            <h6 class="fw-bold mb-3 d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#collapseBrand" role="button" aria-expanded="true">
                                Brands <i class="bi bi-chevron-down small"></i>
                            </h6>
                            <div class="collapse show" id="collapseBrand">
                                <div class="max-h-200 overflow-auto pe-2 custom-scrollbar mt-2">
                                    <ul class="list-unstyled mb-0 d-flex flex-column gap-2">
                                        @foreach($brands as $brand)
                                            <li class="form-check custom-checkbox">
                                                <input class="form-check-input" type="checkbox" name="brand_id[]" id="brand_{{ $brand->id }}" value="{{ $brand->id }}" 
                                                    {{ is_array(request('brand_id')) && in_array($brand->id, request('brand_id')) ? 'checked' : '' }} onchange="document.getElementById('filterForm').submit()">
                                                <label class="form-check-label d-flex justify-content-between w-100 text-muted cursor-pointer font-serif" for="brand_{{ $brand->id }}">
                                                    {{ $brand->name }}
                                                    <span class="text-secondary small">({{ $brand->products_count }})</span>
                                                </label>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Dynamic Attributes -->
                        @foreach($attributes as $attribute)
                            <div class="mb-4 {{ !$loop->last ? 'pb-4 border-bottom' : '' }}">
                                <h6 class="fw-bold mb-3 d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#collapseAttr{{ $attribute->id }}" role="button" aria-expanded="true">
                                    {{ $attribute->name }} <i class="bi bi-chevron-down small"></i>
                                </h6>
                                <div class="collapse show" id="collapseAttr{{ $attribute->id }}">
                                    <div class="max-h-200 overflow-auto pe-2 custom-scrollbar mt-2">
                                        <ul class="list-unstyled mb-0 d-flex flex-column gap-2">
                                            @foreach($attribute->attributeValues as $val)
                                                <li class="form-check custom-checkbox">
                                                    <input class="form-check-input" type="checkbox" name="attribute_values[{{ $attribute->id }}][]" id="attrval_{{ $val->id }}" value="{{ $val->id }}" 
                                                        {{ is_array(request('attribute_values.'.$attribute->id)) && in_array($val->id, request('attribute_values.'.$attribute->id)) ? 'checked' : '' }} onchange="document.getElementById('filterForm').submit()">
                                                    <label class="form-check-label text-muted cursor-pointer" for="attrval_{{ $val->id }}">
                                                        {{ $val->value }}
                                                    </label>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <noscript>
                            <button type="submit" class="btn btn-dark w-100 rounded-0 font-serif text-uppercase letter-spacing-1 fw-bold">Apply Filters</button>
                        </noscript>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Product Area -->
        <main class="col-lg-9">
            <!-- Toolbar -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 bg-white p-3 rounded-0 shadow-sm border">
                <div class="text-muted d-flex align-items-center mb-2 mb-sm-0">
                    <strong class="text-dark me-2">{{ $products->total() }}</strong> Products Found
                    @if(request('q'))
                        <span class="ms-2 badge bg-light text-dark border d-flex align-items-center gap-2">
                            Search: {{ request('q') }}
                            <a href="{{ route('frontend.products.index', request()->except('q')) }}" class="text-danger"><i class="bi bi-x"></i></a>
                        </span>
                    @endif
                </div>

                <div class="d-flex align-items-center gap-3">
                    <!-- Sort Dropdown -->
                    <div class="d-flex align-items-center">
                        <label class="text-muted small me-2 text-nowrap" for="sortSelect">Sort By:</label>
                        <select class="form-select form-select-sm border bg-light shadow-none fw-medium" id="sortSelect" onchange="window.location.href=this.value" style="width: auto;">
                            <!-- Mocking sort functionality via URL param for realism -->
                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest Match</option>
                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_low']) }}" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_high']) }}" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'popular']) }}" {{ request('sort') == 'popular' ? 'selected' : '' }}>Popularity</option>
                        </select>
                    </div>

                    <!-- Grid/List View Toggle -->
                    <div class="btn-group border rounded-0 d-none d-md-flex" role="group">
                        <button type="button" class="btn btn-sm px-2 text-muted fw-bold view-toggle {{ Session::get('view_mode', 'grid') == 'grid' ? 'active text-dark bg-light' : '' }}" data-view="grid" title="Grid View">
                            <i class="bi bi-grid-fill"></i>
                        </button>
                        <button type="button" class="btn btn-sm px-2 text-muted fw-bold view-toggle {{ Session::get('view_mode', 'grid') == 'list' ? 'active text-dark bg-light' : '' }}" data-view="list" title="List View">
                            <i class="bi bi-list-ul"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Products Container -->
            <div id="productContainer" class="row {{ Session::get('view_mode', 'grid') == 'list' ? 'row-cols-1 g-3' : 'row-cols-2 row-cols-md-3 g-3 g-md-4' }} mb-5">
                @forelse($products as $product)
                    <div class="col product-col fade-in">
                        @if(Session::get('view_mode', 'grid') == 'list')
                            <!-- List View Card Layout -->
                            <div class="card h-100 shadow-sm border-0 product-card position-relative bg-white flex-row overflow-hidden rounded-0">
                                <a href="{{ route('frontend.products.show', $product->slug) }}" class="bg-light d-flex align-items-center justify-content-center" style="width: 200px; min-width: 200px; height: 100%;">
                                    @if($product->galleries->count() > 0)
                                        <img src="{{ asset('storage/' . $product->galleries->first()->image_url) }}" class="object-fit-cover w-100 h-100" alt="{{ $product->name }}">
                                    @else
                                        <i class="bi bi-image text-secondary opacity-50" style="font-size: 3rem;"></i>
                                    @endif
                                </a>
                                <div class="card-body d-flex flex-column p-4 w-100">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        @if($product->brand)
                                            <span class="badge bg-light text-dark mb-2 text-uppercase fw-bold font-serif letter-spacing-1">{{ $product->brand->name }}</span>
                                        @endif
                                        @php
                                            $inWishlist = false;
                                            if(Auth::guard('buyer')->check()) {
                                                $inWishlist = \App\Models\WishlistItem::whereHas('wishlist', function($q) {
                                                    $q->where('customer_id', Auth::guard('buyer')->id());
                                                })->where('product_id', $product->id)->exists();
                                            }
                                        @endphp
                                        <button type="button" 
                                                class="btn wishlist-toggle p-0 border-0 bg-transparent fs-5 {{ $inWishlist ? 'text-danger' : 'text-muted' }}" 
                                                data-product-id="{{ $product->id }}"
                                                title="{{ $inWishlist ? 'Remove from Wishlist' : 'Add to Wishlist' }}">
                                            <i class="bi {{ $inWishlist ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                                        </button>
                                    </div>
                                    <h5 class="fw-bold mb-3 font-serif"><a href="{{ route('frontend.products.show', $product->slug) }}" class="text-dark text-decoration-none hover-gold transition">{{ $product->name }}</a></h5>
                                    <p class="text-muted small mb-3 flex-grow-1 d-none d-md-block font-serif">{{ Str::limit($product->description ?? 'Premium product from our collection.', 120) }}</p>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-auto">
                                        @if($product->variants->count() > 0)
                                            <div>
                                                @if($product->min_discounted_price < $product->min_price)
                                                    <span class="fs-6 text-muted text-decoration-line-through d-block lh-1 mb-1">${{ number_format(ceil($product->min_price), 0) }}</span>
                                                    <span class="fs-4 fw-bold text-danger d-block lh-1">${{ number_format(ceil($product->min_discounted_price), 0) }}</span>
                                                @else
                                                    <span class="fs-4 fw-bold text-dark d-block lh-1">${{ number_format(ceil($product->min_price), 0) }}</span>
                                                @endif
                                                <div class="mt-1"><span class="text-muted" style="font-size: 0.65rem;">Inclusive of all taxes</span></div>
                                            </div>
                                        @else
                                            <span class="fs-4 fw-bold text-dark lh-1">N/A</span>
                                        @endif
                                        <a href="{{ route('frontend.products.show', $product->slug) }}" class="btn btn-outline-dark rounded-0 px-4 font-serif text-uppercase letter-spacing-1 hover-gold transition" style="font-size: 0.8rem;">View Details</a>
                                    </div>
                                </div>
                            </div>
                        @else
                            <!-- Grid View (Uses existing component) -->
                            <x-product-card :product="$product" />
                        @endif
                    </div>
                @empty
                    <div class="col-12 w-100 text-center py-5 bg-white rounded-0 shadow-sm border">
                        <i class="bi bi-search fs-1 text-muted d-block mb-3 opacity-50"></i>
                        <h4 class="fw-bold mb-2 font-serif text-dark">No products found</h4>
                        <p class="text-muted mb-4 font-serif">We couldn't find anything matching your current filters.</p>
                        <a href="{{ route('frontend.products.index') }}" class="btn btn-outline-dark rounded-0 px-4 font-serif text-uppercase letter-spacing-1 transition hover-gold">Clear All Filters</a>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center custom-pagination">
                {{ $products->links() }}
            </div>
            
        </main>
    </div>
</div>

<style>
    /* Styling for the PLP elements */
    .custom-scrollbar::-webkit-scrollbar { width: 5px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #dee2e6; border-radius: 10px; }
    .max-h-200 { max-height: 200px; }
    
    .hover-white:hover { color: white !important; }
    .hover-primary:hover { color: var(--primary-color) !important; }
    .transition { transition: all 0.2s ease; }
    .cursor-pointer { cursor: pointer; }

    /* Custom Checkbox/Radio */
    .custom-checkbox .form-check-input:checked { background-color: var(--primary-color); border-color: var(--primary-color); }
    .custom-radio .form-check-input:checked { background-color: var(--primary-color); border-color: var(--primary-color); }
    
    /* Range Slider */
    .custom-range { height: 4px; border-radius: 2px; }
    .custom-range::-webkit-slider-thumb { background: var(--primary-color); }

    /* Fade In Animation */
    .fade-in { animation: fadeIn 0.5s ease-in-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

    /* Pagination Tweaks */
    .custom-pagination .page-item.active .page-link { background-color: var(--bs-dark); border-color: var(--bs-dark); border-radius: 0;}
    .custom-pagination .page-link { border-radius: 0; margin: 0 2px; color: var(--text-main); border: 1px solid #dee2e6; background-color: #f8f9fa; font-weight: 500; font-family: var(--font-serif);}
    .custom-pagination .page-link:hover { background-color: #e9ecef; color: var(--secondary-color); }
    [data-bs-theme="dark"] .custom-pagination .page-link { background-color: var(--bg-dark); color: var(--text-light); border-color: #333; }
</style>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Handle Grid/List View Toggles
        // Note: For a true Laravel app, we'd normally persist this via an AJAX call to a session route, 
        // but for immediate UI fallback we use client-side local storage + page reload to render the correct Blade, 
        // or toggle classes if the DOM structure permits both.
        // For simplicity and to show the blade template variations, we'll reload and set a query param or cookie.
        
        const toggles = document.querySelectorAll('.view-toggle');
        toggles.forEach(toggle => {
            toggle.addEventListener('click', (e) => {
                const view = e.currentTarget.getAttribute('data-view');
                // Set cookie for Laravel session simulation
                document.cookie = `view_mode=${view}; path=/`;
                window.location.reload();
            });
        });
    });
</script>
@endpush
