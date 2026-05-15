@php
    $routePrefix = Auth::guard('admin')->check() ? 'admin' : 'seller';
    $productsRoute = $routePrefix . '.products';
@endphp

<x-layouts.backend title="View Product Details">
    
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <a href="{{ route($productsRoute . '.index') }}" class="btn btn-sm btn-light border text-muted px-2 py-1"><i class="bi bi-arrow-left"></i></a>
                <h4 class="mb-0 text-body-emphasis fw-bold">{{ $product->name }}</h4>
                <span class="badge text-bg-{{ $product->status == 'active' ? 'success' : 'secondary' }} bg-opacity-10 text-{{ $product->status == 'active' ? 'success' : 'secondary' }} border border-{{ $product->status == 'active' ? 'success' : 'secondary' }} border-opacity-25 px-2 py-1 rounded-pill ms-2">
                    {{ ucfirst($product->status) }}
                </span>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route($routePrefix . '.dashboard') }}" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route($productsRoute . '.index') }}" class="text-decoration-none text-muted">Products</a></li>
                    <li class="breadcrumb-item active" aria-current="page">View Details</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route($productsRoute . '.edit', $product->id) }}" class="btn btn-outline-secondary d-flex align-items-center gap-2">
                <i class="bi bi-pencil"></i> Edit Product
            </a>
            <form action="{{ route($productsRoute . '.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this product?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger d-flex align-items-center gap-2">
                    <i class="bi bi-trash"></i> Delete
                </button>
            </form>
        </div>
    </div>

    <div class="row g-4">
        <!-- Main Details Column -->
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="row g-4">
                        <!-- Product Image -->
                        <div class="col-md-5 text-center">
                            @php $firstImage = $product->galleries->first()?->image_url ?? null; @endphp
                            <div class="bg-body-secondary rounded-3 overflow-hidden d-flex align-items-center justify-content-center p-4 mb-3" style="min-height: 250px;">
                                @if($firstImage)
                                    <img src="{{ asset('storage/' . $firstImage) }}" class="img-fluid rounded" alt="{{ $product->name }}">
                                @else
                                    <i class="bi bi-image text-muted" style="font-size: 5rem;"></i>
                                @endif
                            </div>
                            <div class="d-flex justify-content-center gap-2">
                                @foreach($product->galleries->slice(0, 4) as $gal)
                                    <div class="bg-body-secondary rounded overflow-hidden" style="width: 50px; height: 50px;">
                                        <img src="{{ asset('storage/' . $gal->image_url) }}" class="w-100 h-100 object-fit-cover">
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Product Info -->
                        <div class="col-md-7">
                            <h5 class="fw-bold mb-1">{{ $product->name }}</h5>
                            <p class="text-muted small mb-3">Slug: {{ $product->slug }}</p>
                            <div class="mb-3">
                                <span class="fs-4 fw-bold text-primary">${{ number_format($product->base_price, 2) }}</span>
                            </div>
                            
                            <hr class="my-3">

                            <div class="row g-3 mb-4">
                                <div class="col-6">
                                    <span class="d-block text-muted small fw-medium mb-1"><i class="bi bi-upc-scan me-1"></i> ID</span>
                                    <span class="fw-semibold">#PRD-{{ $product->id }}</span>
                                </div>
                                <div class="col-6">
                                    <span class="d-block text-muted small fw-medium mb-1"><i class="bi bi-folder me-1"></i> Category</span>
                                    <span class="fw-semibold text-primary">
                                        {{ $product->categories->first()->name ?? 'N/A' }}
                                    </span>
                                </div>
                                <div class="col-6">
                                    <span class="d-block text-muted small fw-medium mb-1"><i class="bi bi-box-seam me-1"></i> Total Stock</span>
                                    @php $stock = $product->variants->sum('stock_quantity'); @endphp
                                    <span class="text-{{ $stock > 0 ? 'success' : 'danger' }} fw-semibold">
                                        <i class="bi bi-{{ $stock > 0 ? 'check-circle-fill' : 'x-circle-fill' }} me-1"></i> 
                                        {{ $stock > 0 ? "In Stock ($stock)" : 'Out of Stock' }}
                                    </span>
                                </div>
                                <div class="col-6">
                                    <span class="d-block text-muted small fw-medium mb-1"><i class="bi bi-tag me-1"></i> Tags</span>
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach($product->tags as $tag)
                                            <span class="badge text-bg-light border text-secondary fw-normal">{{ $tag->name }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <hr class="my-3">

                            <h6 class="fw-bold mb-2">Description</h6>
                            <div class="text-muted small lh-lg">
                                {!! $product->description !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pricing Breakdown Section -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-bottom pt-4 pb-3">
                    <h6 class="card-title fw-bold mb-0">Pricing Breakdown (Inclusive)</h6>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-sm table-borderless mb-0">
                            <thead>
                                <tr class="text-muted x-small text-uppercase">
                                    <th>Component</th>
                                    <th class="text-end">Value</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                <tr>
                                    <td>MRP (Base Price)</td>
                                    <td class="text-end fw-medium">${{ number_format(ceil($product->base_price), 0) }}</td>
                                </tr>
                                @if($product->discount_type)
                                    <tr>
                                        <td>Discount applied ({{ $product->discount_type == 'percent' ? $product->discount_value.'%' : '$'.$product->discount_value }})</td>
                                        @php 
                                            $disc = $product->discount_type == 'percent' ? ($product->base_price * $product->discount_value / 100) : $product->discount_value;
                                        @endphp
                                        <td class="text-end text-danger">- ${{ number_format(ceil($disc), 0) }}</td>
                                    </tr>
                                @endif
                                <tr class="border-top">
                                    <td class="fw-bold">Selling Price (Final)</td>
                                    @php $selling = max(0, $product->base_price - ($disc ?? 0)); @endphp
                                    <td class="text-end fw-bold text-primary">${{ number_format(ceil($selling), 0) }}</td>
                                </tr>
                                <tr>
                                    @php 
                                        $taxRate = $product->taxGroup->igst ?? 0;
                                        $taxAmount = $selling * ($taxRate / (100 + $taxRate));
                                    @endphp
                                    <td class="text-muted">Tax Portion ({{ $taxRate }}% GST Inclusive)</td>
                                    <td class="text-end text-info">${{ number_format(ceil($taxAmount), 0) }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Base Value (Excl. Tax)</td>
                                    <td class="text-end fw-medium">${{ number_format(ceil($selling - $taxAmount), 0) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Logistics & Dimensions Section -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-bottom pt-4 pb-3">
                    <h6 class="card-title fw-bold mb-0">Logistics & Dimensions</h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-3">
                            <span class="d-block text-muted small fw-medium mb-1"><i class="bi bi-speedometer2 me-1"></i> Weight</span>
                            <span class="fw-semibold text-dark">{{ $product->weight ? $product->weight . ' KG' : 'N/A' }}</span>
                        </div>
                        <div class="col-md-3">
                            <span class="d-block text-muted small fw-medium mb-1"><i class="bi bi-arrows-expand me-1"></i> Length</span>
                            <span class="fw-semibold text-dark">{{ $product->length ? $product->length . ' CM' : 'N/A' }}</span>
                        </div>
                        <div class="col-md-3">
                            <span class="d-block text-muted small fw-medium mb-1"><i class="bi bi-arrows-expand-vertical me-1"></i> Breadth</span>
                            <span class="fw-semibold text-dark">{{ $product->breadth ? $product->breadth . ' CM' : 'N/A' }}</span>
                        </div>
                        <div class="col-md-3">
                            <span class="d-block text-muted small fw-medium mb-1"><i class="bi bi-arrow-up-square me-1"></i> Height</span>
                            <span class="fw-semibold text-dark">{{ $product->height ? $product->height . ' CM' : 'N/A' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Variants Table -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-bottom pt-4 pb-3">
                    <h6 class="card-title fw-bold mb-0">Product Variants</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-nowrap mb-0 align-middle border-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4 fw-semibold small text-muted text-uppercase">SKU</th>
                                    <th class="fw-semibold small text-muted text-uppercase">Attributes</th>
                                    <th class="fw-semibold small text-muted text-uppercase">Dimensions (L x B x H)</th>
                                    <th class="fw-semibold small text-muted text-uppercase">Weight</th>
                                    <th class="fw-semibold small text-muted text-uppercase">Price</th>
                                    <th class="fw-semibold small text-muted text-uppercase">Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($product->variants as $variant)
                                <tr>
                                    <td class="ps-4 fw-medium text-primary">{{ $variant->sku }}</td>
                                    <td>
                                        @foreach($variant->attributeValues as $val)
                                            <span class="badge text-bg-info bg-opacity-10 text-info border border-info border-opacity-25">{{ $val->attribute->name }}: {{ $val->value }}</span>
                                        @endforeach
                                    </td>
                                    <td>
                                        @if($variant->length || $variant->breadth || $variant->height)
                                            <span class="small text-muted">{{ $variant->length ?? 0 }} x {{ $variant->breadth ?? 0 }} x {{ $variant->height ?? 0 }} CM</span>
                                        @else
                                            <span class="small text-muted opacity-50">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="small text-muted">{{ $variant->weight ? $variant->weight . ' KG' : 'N/A' }}</span>
                                    </td>
                                    <td>${{ number_format($variant->price, 2) }}</td>
                                    <td>
                                        <span class="badge text-bg-{{ $variant->stock_quantity > 0 ? 'success' : 'danger' }} bg-opacity-10 text-{{ $variant->stock_quantity > 0 ? 'success' : 'danger' }}">
                                            {{ $variant->stock_quantity }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="col-xl-4">
            <!-- Vendor Info -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">Vendor Information</h6>
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-shop fs-4"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">{{ $product->vendor->store->name ?? $product->vendor->name }}</h6>
                            <small class="text-muted">{{ $product->vendor->email }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lifecycle Info -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">Meta Info</h6>
                    <ul class="list-unstyled mb-0 small text-muted">
                        <li class="mb-3 d-flex justify-content-between">
                            <span><i class="bi bi-calendar-plus me-2"></i> Created at:</span>
                            <span class="fw-medium text-body">{{ $product->created_at->format('M d, Y H:i A') }}</span>
                        </li>
                        <li class="mb-2 d-flex justify-content-between">
                            <span><i class="bi bi-clock-history me-2"></i> Last Update:</span>
                            <span class="fw-medium text-body">{{ $product->updated_at->diffForHumans() }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-layouts.backend>
