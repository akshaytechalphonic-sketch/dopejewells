<x-layouts.backend title="{{ isset($product) ? 'Edit Product' : 'Create Product' }}">
    @php
        $routePrefix = Auth::guard('admin')->check() ? 'admin' : 'seller';
        $productsRoute = $routePrefix . '.products';
    @endphp
    
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h4 class="mb-1 text-body-emphasis fw-bold">{{ isset($product) ? 'Edit Product' : 'Create Product' }}</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route($routePrefix . '.dashboard') }}" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route($productsRoute . '.index') }}" class="text-decoration-none text-muted">Products</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ isset($product) ? 'Edit' : 'Create' }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Error Display -->
    @if ($errors->any())
        <div class="alert alert-danger mb-4 shadow-sm border-0">
            <h6 class="alert-heading fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Please fix the following errors:</h6>
            <ul class="mb-0 small ps-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4 sticky-top bg-white bg-opacity-75" style="backdrop-filter: blur(10px); z-index: 1020; top: var(--header-height);">
        <div class="card-body py-2 px-4 d-flex justify-content-between align-items-center">
            <span class="text-muted small fw-medium d-none d-md-inline-block">Unsaved changes</span>
            <div class="d-flex gap-2">
                <a href="{{ route($productsRoute . '.index') }}" class="btn btn-light border px-4 shadow-sm">Cancel</a>
                <button type="submit" form="productForm" class="btn btn-primary px-4 shadow-sm">
                    <i class="bi bi-floppy me-1"></i> Save Product
                </button>
            </div>
        </div>
    </div>

    @php $prod = $product ?? null; @endphp
    <form id="productForm" action="{{ isset($product) ? route($productsRoute . '.update', $product->id) : route($productsRoute . '.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($product))
            @method('PUT')
        @endif
        
        <div class="row g-4 mb-5">
            <!-- Main Content Area -->
            <div class="col-lg-8">
                <!-- Basic Info Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-bottom-0 pt-4 pb-0">
                        <h6 class="card-title fw-bold mb-0">Basic Information</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label for="name" class="form-label fw-medium text-muted small">Product Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg fs-6" id="name" name="name" value="{{ old('name', $prod?->name ?? '') }}" placeholder="e.g. Premium Wireless Headphones" required>
                        </div>
                        <div class="mb-3">
                            <label for="slug" class="form-label fw-medium text-muted small">Slug (Optional)</label>
                            <input type="text" class="form-control" id="slug" name="slug" value="{{ old('slug', $prod?->slug ?? '') }}" placeholder="e.g. premium-wireless-headphones (auto-generated if empty)">
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label fw-medium text-muted small">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="5" placeholder="Enter detailed product description...">{{ old('description', $prod?->description ?? '') }}</textarea>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="base_price" class="form-label fw-medium text-muted small">Base Price ($) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">$</span>
                                    <input type="number" class="form-control" id="base_price" name="base_price" value="{{ old('base_price', $prod?->base_price ?? '') }}" step="0.01" min="0" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="status" class="form-label fw-medium text-muted small">Product Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="active" {{ old('status', $prod?->status ?? 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="draft" {{ old('status', $prod?->status ?? '') == 'draft' ? 'selected' : '' }}>Draft</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pricing & Discounts Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-bottom-0 pt-4 pb-0">
                        <h6 class="card-title fw-bold mb-0">Pricing & Discounts</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="discount_type" class="form-label fw-medium text-muted small">Discount Type</label>
                                <select class="form-select" id="discount_type" name="discount_type">
                                    <option value="" {{ old('discount_type', $prod?->discount_type ?? '') == '' ? 'selected' : '' }}>No Discount</option>
                                    <option value="percent" {{ old('discount_type', $prod?->discount_type ?? '') == 'percent' ? 'selected' : '' }}>Percentage (%)</option>
                                    <option value="amount" {{ old('discount_type', $prod?->discount_type ?? '') == 'amount' ? 'selected' : '' }}>Fixed Amount ($)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="discount_value" class="form-label fw-medium text-muted small">Discount Value</label>
                                <input type="number" class="form-control" id="discount_value" name="discount_value" value="{{ old('discount_value', $prod?->discount_value ?? '') }}" step="0.01" min="0">
                            </div>
                        </div>
                        <div class="form-text x-small text-muted mt-2 mb-4"><i class="bi bi-info-circle me-1"></i>This baseline markdown applies first, stacking with cart promotions.</div>
                        
                        <!-- Price Breakdown Preview -->
                        <div id="priceBreakdownContainer" class="bg-light rounded-3 p-3 border border-dashed d-none">
                            <h6 class="x-small fw-bold text-uppercase tracking-wider text-muted mb-3">Live Price Breakup (Inclusive)</h6>
                            <div class="row g-2">
                                <div class="col-md-3">
                                    <div class="p-2 bg-white rounded border border-opacity-50 text-center">
                                        <div class="x-small text-muted mb-1 text-uppercase">MRP</div>
                                        <div class="fw-bold" id="breakup_mrp">$0</div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="p-2 bg-white rounded border border-opacity-50 text-center">
                                        <div class="x-small text-muted mb-1 text-uppercase">Discount</div>
                                        <div class="fw-bold text-danger" id="breakup_discount">$0</div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="p-2 bg-primary bg-opacity-10 rounded border border-primary border-opacity-25 text-center">
                                        <div class="x-small text-muted mb-1 text-uppercase">Selling Price</div>
                                        <div class="fw-bold text-primary" id="breakup_selling">$0</div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="p-2 bg-white rounded border border-opacity-50 text-center">
                                        <div class="x-small text-muted mb-1 text-uppercase" id="breakup_tax_label">Tax (0%)</div>
                                        <div class="fw-bold text-info" id="breakup_tax">$0</div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-2 text-center">
                                <span class="x-small text-muted">Base (Excl. Tax): <span id="breakup_base" class="fw-medium">$0</span></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Logistics & Dimensions Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-bottom-0 pt-4 pb-0">
                        <h6 class="card-title fw-bold mb-0">Logistics & Dimensions (Base)</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="weight" class="form-label fw-medium text-muted small">Weight (KG)</label>
                                <input type="number" class="form-control" id="weight" name="weight" value="{{ old('weight', $prod?->weight ?? '') }}" step="0.01" min="0" placeholder="0.00">
                            </div>
                            <div class="col-md-3">
                                <label for="length" class="form-label fw-medium text-muted small">Length (CM)</label>
                                <input type="number" class="form-control" id="length" name="length" value="{{ old('length', $prod?->length ?? '') }}" step="0.01" min="0" placeholder="0.00">
                            </div>
                            <div class="col-md-3">
                                <label for="breadth" class="form-label fw-medium text-muted small">Breadth (CM)</label>
                                <input type="number" class="form-control" id="breadth" name="breadth" value="{{ old('breadth', $prod?->breadth ?? '') }}" step="0.01" min="0" placeholder="0.00">
                            </div>
                            <div class="col-md-3">
                                <label for="height" class="form-label fw-medium text-muted small">Height (CM)</label>
                                <input type="number" class="form-control" id="height" name="height" value="{{ old('height', $prod?->height ?? '') }}" step="0.01" min="0" placeholder="0.00">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shipping & Return Policy Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-bottom-0 pt-4 pb-0">
                        <h6 class="card-title fw-bold mb-0">Shipping & Return Policy</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <!-- Shipping Policy -->
                            <div class="col-md-6">
                                <div class="p-3 border rounded h-100 bg-light bg-opacity-50">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <h6 class="mb-0 fw-bold small">Logistics Policy</h6>
                                            <p class="text-muted mb-0 x-small">Manage shipping costs</p>
                                        </div>
                                        <div class="form-check form-switch p-0">
                                            <input class="form-check-input ms-0" type="checkbox" id="is_free_shipping" name="is_free_shipping" value="1" {{ old('is_free_shipping', $prod?->is_free_shipping ?? false) ? 'checked' : '' }}>
                                            <label class="form-check-label small ms-1" for="is_free_shipping">Free</label>
                                        </div>
                                    </div>
                                    
                                    <div id="shipping_charge_container" class="{{ old('is_free_shipping', $prod?->is_free_shipping ?? false) ? 'd-none' : '' }}">
                                        <label for="shipping_charge" class="form-label fw-medium text-muted small">Shipping Charge</label>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text">$</span>
                                            <input type="number" class="form-control" id="shipping_charge" name="shipping_charge" value="{{ old('shipping_charge', $prod?->shipping_charge ?? 0) }}" step="0.01" min="0">
                                        </div>
                                        <div class="form-check mt-2">
                                            <input class="form-check-input" type="checkbox" id="multiply_shipping_by_qty" name="multiply_shipping_by_qty" value="1" {{ old('multiply_shipping_by_qty', $prod?->multiply_shipping_by_qty ?? false) ? 'checked' : '' }}>
                                            <label class="form-check-label x-small text-muted" for="multiply_shipping_by_qty">Multiply by quantity</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Return Policy -->
                            <div class="col-md-6">
                                <div class="p-3 border rounded h-100 bg-light bg-opacity-50">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <h6 class="mb-0 fw-bold small">Return Policy</h6>
                                            <p class="text-muted mb-0 x-small">Allow product returns</p>
                                        </div>
                                        <div class="form-check form-switch p-0">
                                            <input class="form-check-input ms-0" type="checkbox" id="is_returnable" name="is_returnable" value="1" {{ old('is_returnable', $prod?->is_returnable ?? true) ? 'checked' : '' }}>
                                            <label class="form-check-label small ms-1" for="is_returnable">Yes</label>
                                        </div>
                                    </div>
                                    
                                    <div id="return_window_container_inner" class="{{ old('is_returnable', $prod?->is_returnable ?? true) ? '' : 'd-none' }}">
                                        <label for="return_window_days" class="form-label fw-medium text-muted small">Return Window (Days)</label>
                                        <div class="input-group input-group-sm">
                                            <input type="number" class="form-control" id="return_window_days" name="return_window_days" value="{{ old('return_window_days', $prod?->return_window_days ?? 0) }}" min="0">
                                            <span class="input-group-text">Days</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Classification & Taxation Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-bottom-0 pt-4 pb-0">
                        <h6 class="card-title fw-bold mb-0">Classification & Taxation</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="tax_group_id" class="form-label fw-medium text-muted small">Tax Group</label>
                                <select class="form-select" id="tax_group_id" name="tax_group_id">
                                    <option value="">None / Exempt</option>
                                    @foreach($taxGroups ?? [] as $group)
                                        <option value="{{ $group->id }}" {{ (strval(old('tax_group_id', $prod?->tax_group_id ?? '')) === strval($group->id)) ? 'selected' : '' }}>{{ $group->name }} ({{ number_format($group->igst, 2) }}%)</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="hsn_sac_id" class="form-label fw-medium text-muted small">HSN/SAC Code</label>
                                <select class="form-select" id="hsn_sac_id" name="hsn_sac_id">
                                    <option value="">None</option>
                                    @foreach($hsnSacs ?? [] as $hsn)
                                        <option value="{{ $hsn->id }}" {{ (strval(old('hsn_sac_id', $prod?->hsn_sac_id ?? '')) === strval($hsn->id)) ? 'selected' : '' }}>{{ $hsn->code }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="uom_id" class="form-label fw-medium text-muted small">Unit of M.</label>
                                <select class="form-select" id="uom_id" name="uom_id">
                                    <option value="">None</option>
                                    @foreach($uoms ?? [] as $uom)
                                        <option value="{{ $uom->id }}" {{ (strval(old('uom_id', $prod?->uom_id ?? '')) === strval($uom->id)) ? 'selected' : '' }}>{{ $uom->name }} ({{ $uom->code }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Variants Section -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-bottom pt-4 pb-3 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title fw-bold mb-0">Product Variants <span class="text-danger">*</span></h6>
                            <p class="text-muted small mb-0">Define multiple versions of this product with different attributes.</p>
                        </div>
                        <button type="button" class="btn btn-sm btn-primary px-3" id="addVariantBtn">
                            <i class="bi bi-plus-lg me-1"></i> Add Variant
                        </button>
                    </div>
                    <div class="card-body p-4">
                        <div id="variantCardsContainer" class="d-flex flex-column gap-4">
                            @php
                                $variants = old('variants', isset($product) ? $product->variants : [[]]);
                            @endphp
                            
                            @foreach($variants as $index => $variant)
                                @php
                                    $vId = is_array($variant) ? ($variant['id'] ?? null) : $variant->id;
                                    $vSku = is_array($variant) ? ($variant['sku'] ?? '') : $variant->sku;
                                    $vPrice = is_array($variant) ? ($variant['price'] ?? '') : $variant->price;
                                    $vStock = is_array($variant) ? ($variant['stock_quantity'] ?? 0) : $variant->stock_quantity;
                                    
                                    $selectedValues = [];
                                    if ($vId && isset($product)) {
                                        $dbV = $product->variants->where('id', $vId)->first();
                                        if ($dbV) $selectedValues = $dbV->attributeValues->pluck('id')->toArray();
                                    } else {
                                        $selectedValues = $variant['attribute_values'] ?? [];
                                    }
                                @endphp
                                
                                <div class="variant-card card border shadow-none" data-index="{{ $index }}">
                                    @if($vId)
                                        <input type="hidden" name="variants[{{$index}}][id]" value="{{ $vId }}">
                                    @endif
                                    <div class="card-header bg-light d-flex justify-content-between align-items-center py-2 px-3 border-bottom-0">
                                        <span class="fw-bold small text-uppercase tracking-wider text-primary">
                                            <i class="bi bi-box-seam me-1"></i> Variant #{{ $index + 1 }}
                                        </span>
                                        <button type="button" class="btn btn-link text-danger p-0 remove-variant-btn" title="Remove Variant">
                                            <i class="bi bi-x-circle-fill fs-5"></i>
                                        </button>
                                    </div>
                                    <div class="card-body p-3">
                                        <div class="row g-3">
                                            <div class="col-md-3">
                                                <label class="form-label x-small fw-bold text-muted mb-1 text-uppercase">SKU *</label>
                                                <input type="text" name="variants[{{$index}}][sku]" class="form-control form-control-sm" value="{{ $vSku }}" placeholder="e.g. NIKE-RED-42" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label x-small fw-bold text-muted mb-1 text-uppercase">Price ($) *</label>
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text">$</span>
                                                    <input type="number" name="variants[{{$index}}][price]" class="form-control" value="{{ $vPrice }}" step="0.01" min="0" required>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label x-small fw-bold text-muted mb-1 text-uppercase">Stock *</label>
                                                <input type="number" name="variants[{{$index}}][stock_quantity]" class="form-control form-control-sm" value="{{ $vStock }}" min="0" required>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <label class="form-label x-small fw-bold text-muted mb-0 text-uppercase">Images</label>
                                                    <button type="button" class="btn p-0 text-primary x-small fw-bold auto-map-btn" title="Link images based on selected attributes">
                                                        <i class="bi bi-magic me-1"></i>Auto-Map
                                                    </button>
                                                </div>
                                                <div class="variant-gallery-container p-2 border rounded bg-light min-h-50px d-flex gap-1 flex-wrap align-items-center justify-content-center cursor-pointer" 
                                                     onclick="openGalleryPicker({{ $index }})" 
                                                     style="min-height: 40px; border-style: dashed !important;">
                                                    
                                                    @php
                                                        $vGalleryIds = [];
                                                        if ($vId && isset($product)) {
                                                            $dbV = $product->variants->find($vId);
                                                            if ($dbV) $vGalleryIds = $dbV->sharedGalleries->pluck('id')->toArray();
                                                        } else {
                                                            $vGalleryIds = $variant['gallery_ids'] ?? [];
                                                        }
                                                    @endphp
                                                    
                                                    @foreach($vGalleryIds as $galId)
                                                        @php $gal = $prod?->galleries->find($galId); @endphp
                                                        @if($gal)
                                                            <div class="position-relative">
                                                                <img src="{{ asset('storage/' . $gal->image_url) }}" class="rounded shadow-sm" style="width: 30px; height: 30px; object-fit: cover;">
                                                                <input type="hidden" name="variants[{{$index}}][gallery_ids][]" value="{{ $galId }}">
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                    
                                                    @if(empty($vGalleryIds))
                                                        <span class="text-muted x-small italic text-center opacity-50"><i class="bi bi-images small"></i> Click to add</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Variant Dimensions -->
                                        <div class="row g-2 mt-3 pt-3 border-top">
                                            <div class="col-12"><h6 class="x-small fw-bold text-uppercase tracking-wider text-muted mb-2">Variant Dimensions (LxBxH & Weight)</h6></div>
                                            <div class="col-md-3">
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text x-small fw-bold" style="width: 50px;">W (kg)</span>
                                                    <input type="number" name="variants[{{$index}}][weight]" class="form-control" value="{{ is_array($variant) ? ($variant['weight'] ?? '') : $variant->weight }}" step="0.01" min="0" placeholder="0.00">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text x-small fw-bold" style="width: 50px;">L (cm)</span>
                                                    <input type="number" name="variants[{{$index}}][length]" class="form-control" value="{{ is_array($variant) ? ($variant['length'] ?? '') : $variant->length }}" step="0.01" min="0" placeholder="0.00">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text x-small fw-bold" style="width: 50px;">B (cm)</span>
                                                    <input type="number" name="variants[{{$index}}][breadth]" class="form-control" value="{{ is_array($variant) ? ($variant['breadth'] ?? '') : $variant->breadth }}" step="0.01" min="0" placeholder="0.00">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text x-small fw-bold" style="width: 50px;">H (cm)</span>
                                                    <input type="number" name="variants[{{$index}}][height]" class="form-control" value="{{ is_array($variant) ? ($variant['height'] ?? '') : $variant->height }}" step="0.01" min="0" placeholder="0.00">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="mt-3 pt-3 border-top">
                                            <label class="form-label x-small fw-bold text-muted mb-2 d-block text-uppercase">Attributes Mapping</label>
                                            <div class="row g-2 attribute-selects-container">
                                                @foreach($attributeOptions as $option)
                                                    <div class="col-md-4">
                                                        <div class="input-group input-group-sm">
                                                            <span class="input-group-text bg-light x-small fw-bold" style="min-width: 80px;">{{ $option->name }}</span>
                                                            <select name="variants[{{$index}}][attribute_values][]" class="form-select">
                                                                <option value="">None</option>
                                                                @foreach($option->attributeValues as $val)
                                                                    <option value="{{ $val->id }}" {{ in_array($val->id, $selectedValues) ? 'selected' : '' }}>{{ $val->value }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                @if(isset($product))
                <!-- Product Reviews Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-bottom pt-4 pb-3 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title fw-bold mb-0">Product Reviews</h6>
                            <p class="text-muted small mb-0">Recent customer feedback for this product.</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-primary px-3" data-bs-toggle="modal" data-bs-target="#addReviewModal">
                                <i class="bi bi-plus-lg me-1"></i> Add Review
                            </button>
                            <a href="{{ route('admin.reviews.index') }}" class="btn btn-sm btn-outline-primary px-3">Manage All</a>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        @forelse($product->reviews()->with('customer')->latest()->take(5)->get() as $review)
                            <div class="d-flex justify-content-between align-items-start mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                                <div>
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <span class="badge bg-{{ $review->status == 'approved' ? 'success' : ($review->status == 'pending' ? 'warning' : 'danger') }} bg-opacity-10 text-{{ $review->status == 'approved' ? 'success' : ($review->status == 'pending' ? 'warning' : 'danger') }} border border-{{ $review->status == 'approved' ? 'success' : ($review->status == 'pending' ? 'warning' : 'danger') }} x-small" style="font-size: 0.65rem;">{{ strtoupper($review->status) }}</span>
                                        <div class="text-warning small" style="font-size: 0.75rem;">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>
                                            @endfor
                                        </div>
                                    </div>
                                    <p class="mb-0 small fw-bold text-dark">{{ $review->customer->name ?? 'Guest User' }}</p>
                                    <p class="mb-0 text-muted x-small lh-base">{{ $review->review }}</p>
                                </div>
                                <div class="d-flex flex-column align-items-end">
                                    <span class="text-muted x-small italic mb-2">{{ $review->created_at->format('M d, Y') }}</span>
                                    <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size: 0.7rem;" 
                                            onclick='editReview(@json($review))'>
                                        <i class="bi bi-pencil small"></i> Edit
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4">
                                <i class="bi bi-chat-left-dots text-muted opacity-25 fs-2 mb-2 d-block"></i>
                                <p class="text-muted small mb-0">No reviews found for this product.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
                @endif

            </div>

            <!-- Sidebar Info Area -->
            <div class="col-lg-4">
                <!-- SEO Settings Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-bottom-0 pt-4 pb-0">
                        <h6 class="card-title fw-bold mb-0">SEO Settings</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label for="meta_title" class="form-label fw-medium text-muted small">Meta Title</label>
                            <input type="text" class="form-control" id="meta_title" name="meta_title" value="{{ old('meta_title', $prod?->meta_title ?? '') }}" placeholder="SEO title">
                        </div>
                        <div class="mb-3">
                            <label for="meta_description" class="form-label fw-medium text-muted small">Meta Description</label>
                            <textarea class="form-control" id="meta_description" name="meta_description" rows="3" placeholder="SEO description">{{ old('meta_description', $prod?->meta_description ?? '') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="meta_keywords" class="form-label fw-medium text-muted small">Meta Keywords</label>
                            <textarea class="form-control" id="meta_keywords" name="meta_keywords" rows="2" placeholder="Keyword 1, Keyword 2">{{ old('meta_keywords', $prod?->meta_keywords ?? '') }}</textarea>
                        </div>
                        <div class="mb-0">
                            <label for="schema_markup" class="form-label fw-medium text-muted small">Schema Markup (JSON-LD)</label>
                            <textarea class="form-control" id="schema_markup" name="schema_markup" rows="4" placeholder='<script type="application/ld+json">...</script>'>{{ old('schema_markup', $prod?->schema_markup ?? '') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Organization Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">


                        <div class="mb-3">
                            <label for="brand_id" class="form-label fw-medium text-muted small">Brand <span class="text-danger">*</span></label>
                            <select class="form-select" id="brand_id" name="brand_id" required>
                                <option value="" disabled selected>Select Brand</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}" {{ (strval(old('brand_id', $prod?->brand_id ?? '')) === strval($brand->id)) ? 'selected' : '' }}>
                                        {{ $brand->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium text-muted small">Categories <span class="text-danger">*</span></label>
                            <div class="border rounded p-3 bg-light" style="max-height: 200px; overflow-y: auto;" id="categoryCheckboxes">
                                @php
                                    $selectedCategories = old('categories', isset($product) ? $product->categories->pluck('id')->toArray() : []);
                                @endphp
                                @foreach($categories as $category)
                                    <div class="form-check">
                                        <input class="form-check-input category-checkbox" type="checkbox" name="categories[]" value="{{ $category->id }}" id="cat_{{ $category->id }}" {{ in_array($category->id, $selectedCategories) ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="cat_{{ $category->id }}">
                                            {{ $category->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-medium text-muted small">Tags</label>
                            <div class="border rounded p-3 bg-light" style="max-height: 150px; overflow-y: auto;">
                                @php
                                    $selectedTags = old('tags', isset($product) ? $product->tags->pluck('id')->toArray() : []);
                                @endphp
                                @foreach($tags as $tag)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tags[]" value="{{ $tag->id }}" id="tag_{{ $tag->id }}" {{ in_array($tag->id, $selectedTags) ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="tag_{{ $tag->id }}">
                                            {{ $tag->name }}
                                        </label>
                                    </div>
                                @endforeach
                                @if($tags->isEmpty())
                                    <span class="text-muted small italic">No tags found. <a href="{{ Auth::guard('admin')->check() ? route('admin.tags.create') : '#' }}">Create one?</a></span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Gallery Card (Sidebar) -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-bottom-0 pt-4 pb-0">
                        <h6 class="card-title fw-bold mb-0">Product Gallery</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-medium text-muted small">Upload Images</label>
                            <div class="border rounded border-dashed p-4 bg-light text-center mb-1">
                                <i class="bi bi-cloud-arrow-up text-primary fs-2 mb-2 d-block"></i>
                                <input type="file" name="gallery[]" class="form-control form-control-sm" multiple accept="image/*">
                            </div>
                            <p class="x-small text-muted mb-0 text-center">Max 2MB per image.</p>
                        </div>

                        @if($prod && $prod->galleries->count() > 0)
                            <div class="row g-2 mt-2">
                                @foreach($prod->galleries as $image)
                                    <div class="col-6">
                                        <div class="position-relative border rounded p-1 h-100">
                                            <img src="{{ asset('storage/' . $image->image_url) }}" class="img-fluid rounded" style="height: 60px; width: 100%; object-fit: cover;">
                                            <div class="form-check position-absolute top-0 start-0 m-1">
                                                <input class="form-check-input bg-danger border-danger shadow-sm" type="checkbox" name="remove_gallery[]" value="{{ $image->id }}" title="Delete image">
                                            </div>
                                            <select name="existing_gallery_attributes[{{ $image->id }}]" class="form-select form-select-sm mt-1 x-small py-0" style="font-size: 0.75rem;">
                                                <option value="">Link to...</option>
                                                @foreach($attributeOptions as $attr)
                                                    <optgroup label="{{ $attr->name }}">
                                                        @foreach($attr->attributeValues as $val)
                                                            <option value="{{ $val->id }}" {{ $image->attribute_value_id == $val->id ? 'selected' : '' }}>
                                                                {{ $val->value }}
                                                            </option>
                                                        @endforeach
                                                    </optgroup>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="form-text x-small text-danger mt-2">Check to remove image.</div>
                        @endif
                    </div>
                </div>


            </div>
        </div>
    </form>
    
    <!-- Gallery Picker Modal -->
    <div class="modal fade" id="galleryPickerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold">Select Gallery Images</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4" id="galleryPickerBody">
                    <p class="text-muted small mb-3">Select images from the product gallery to link with this variant.</p>
                    <div class="row g-2" id="galleryOptionsGrid">
                        <!-- Populated via JS -->
                    </div>
                </div>
                <div class="modal-footer border-top-0 pb-4 px-4">
                    <button type="button" class="btn btn-primary w-100" data-bs-dismiss="modal">Done</button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .border-dashed { border-style: dashed !important; }
    </style>

    @push('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- Initialization ---
            const variantCardsContainer = document.getElementById('variantCardsContainer');
            const addBtn = document.getElementById('addVariantBtn');
            const categoryCheckboxes = document.querySelectorAll('.category-checkbox');
            const basePriceInput = document.getElementById('base_price');
            const discountTypeSelect = document.getElementById('discount_type');
            const discountValueInput = document.getElementById('discount_value');
            const taxGroupSelect = document.getElementById('tax_group_id');
            const breakdownContainer = document.getElementById('priceBreakdownContainer');
            const freeShippingToggle = document.getElementById('is_free_shipping');
            const shippingChargeContainer = document.getElementById('shipping_charge_container');
            const shippingChargeInput = document.getElementById('shipping_charge');
            const returnableToggle = document.getElementById('is_returnable');
            const returnWindowContainer = document.getElementById('return_window_container_inner');
            const galleryModalElement = document.getElementById('galleryPickerModal');
            
            let variantIndex = {{ count($variants) }};
            let currentAttributes = @json($attributeOptions);
            let activeVariantIndex = null;
            let editor;
            let galleryModal;

            if (galleryModalElement && typeof bootstrap !== 'undefined') {
                galleryModal = new bootstrap.Modal(galleryModalElement);
            }

            // --- CKEditor ---
            const editorElement = document.querySelector('#description');
            if (editorElement) {
                ClassicEditor
                    .create(editorElement, {
                        toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'undo', 'redo'],
                    })
                    .then(newEditor => { editor = newEditor; })
                    .catch(error => { console.error('CKEditor Error:', error); });
            }

            // --- Price Breakdown Logic ---
            function updatePriceBreakdown() {
                if (!basePriceInput || !discountTypeSelect || !discountValueInput || !taxGroupSelect || !breakdownContainer) return;

                const mrp = parseFloat(basePriceInput.value) || 0;
                const discType = discountTypeSelect.value;
                const discVal = parseFloat(discountValueInput.value) || 0;
                
                let taxRate = 0;
                const taxOption = taxGroupSelect.options[taxGroupSelect.selectedIndex];
                if (taxOption && taxOption.textContent && taxOption.textContent.includes('(')) {
                    const match = taxOption.textContent.match(/\(([\d.]+)%\)/);
                    if (match) taxRate = parseFloat(match[1]);
                }

                if (mrp <= 0) { breakdownContainer.classList.add('d-none'); return; }
                breakdownContainer.classList.remove('d-none');

                let discount = 0;
                if (discType === 'percent') discount = (mrp * discVal) / 100;
                else if (discType === 'amount') discount = discVal;
                
                const sellingPrice = Math.max(0, mrp - discount);
                const taxAmount = sellingPrice * (taxRate / (100 + taxRate));
                const baseExcl = sellingPrice - taxAmount;

                const updateText = (id, text) => {
                    const el = document.getElementById(id);
                    if (el) el.textContent = text;
                };

                updateText('breakup_mrp', `$${Math.ceil(mrp).toLocaleString()}`);
                updateText('breakup_discount', `$${Math.ceil(discount).toLocaleString()}`);
                updateText('breakup_selling', `$${Math.ceil(sellingPrice).toLocaleString()}`);
                updateText('breakup_tax', `$${Math.ceil(taxAmount).toLocaleString()}`);
                updateText('breakup_tax_label', `Tax (${taxRate}%)`);
                updateText('breakup_base', `$${Math.ceil(baseExcl).toLocaleString()}`);
            }

            if (basePriceInput) {
                [basePriceInput, discountTypeSelect, discountValueInput, taxGroupSelect].forEach(el => {
                    if (el) {
                        el.addEventListener('input', updatePriceBreakdown);
                        el.addEventListener('change', updatePriceBreakdown);
                    }
                });
                setTimeout(updatePriceBreakdown, 500);
            }

            // --- Logistics Toggles ---
            if (freeShippingToggle && shippingChargeContainer) {
                freeShippingToggle.addEventListener('change', function() {
                    if (this.checked) {
                        shippingChargeContainer.classList.add('d-none');
                        if (shippingChargeInput) {
                            shippingChargeInput.value = 0;
                            shippingChargeInput.removeAttribute('required');
                        }
                    } else {
                        shippingChargeContainer.classList.remove('d-none');
                        if (shippingChargeInput) shippingChargeInput.setAttribute('required', 'required');
                    }
                });
            }

            if (returnableToggle && returnWindowContainer) {
                returnableToggle.addEventListener('change', () => {
                    returnWindowContainer.classList.toggle('d-none', !returnableToggle.checked);
                });
            }

            // --- Gallery Picker ---
            window.openGalleryPicker = function(index) {
                activeVariantIndex = index;
                renderGalleryOptions();
                if (galleryModal) galleryModal.show();
            };

            function renderGalleryOptions() {
                const grid = document.getElementById('galleryOptionsGrid');
                if (!grid) return;
                grid.innerHTML = '';
                
                const existingImages = [];
                document.querySelectorAll('[name="remove_gallery[]"]').forEach(input => {
                    const container = input.closest('.position-relative');
                    if (!container) return;
                    const img = container.querySelector('img');
                    const select = container.querySelector('select');
                    if (img && select) {
                        existingImages.push({ id: input.value, src: img.src, attrId: select.value });
                    }
                });

                if (existingImages.length === 0) {
                    grid.innerHTML = '<div class="col-12 text-center py-5 text-muted small italic">No images in gallery. Upload some first!</div>';
                    return;
                }

                const card = document.querySelector(`.variant-card[data-index="${activeVariantIndex}"]`);
                if (!card) return;
                const selectedIds = Array.from(card.querySelectorAll('[name$="[gallery_ids][]"]')).map(i => i.value);

                existingImages.forEach(img => {
                    const isSelected = selectedIds.includes(img.id);
                    const col = document.createElement('div');
                    col.className = 'col-3';
                    col.innerHTML = `
                        <div class="gallery-option border rounded p-1 cursor-pointer position-relative ${isSelected ? 'border-primary bg-primary bg-opacity-10' : ''}" 
                             onclick="toggleGalleryImage('${img.id}', '${img.src}')">
                            <img src="${img.src}" class="img-fluid rounded" style="height: 80px; width: 100%; object-fit: cover;">
                            ${isSelected ? '<div class="position-absolute top-0 end-0 m-1 bg-primary text-white rounded-circle shadow-sm" style="width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; font-size: 10px;"><i class="bi bi-check-lg"></i></div>' : ''}
                        </div>
                    `;
                    grid.appendChild(col);
                });
            }

            window.toggleGalleryImage = function(id, src) {
                const card = document.querySelector(`.variant-card[data-index="${activeVariantIndex}"]`);
                if (!card) return;
                const container = card.querySelector('.variant-gallery-container');
                const existingInput = container.querySelector(`input[value="${id}"]`);

                if (existingInput) {
                    existingInput.parentElement.remove();
                } else {
                    const div = document.createElement('div');
                    div.className = 'position-relative';
                    div.innerHTML = `
                        <img src="${src}" class="rounded shadow-sm" style="width: 30px; height: 30px; object-fit: cover;">
                        <input type="hidden" name="variants[${activeVariantIndex}][gallery_ids][]" value="${id}">
                    `;
                    container.appendChild(div);
                    const placeholder = container.querySelector('.text-muted');
                    if (placeholder) placeholder.remove();
                }
                renderGalleryOptions();
            };

            // --- Auto-Map Logic ---
            document.addEventListener('click', function(e) {
                const btn = e.target.closest('.auto-map-btn');
                if (btn) {
                    const card = btn.closest('.variant-card');
                    if (!card) return;
                    const vIndex = card.dataset.index;
                    
                    const selectedAttrValues = Array.from(card.querySelectorAll('.attribute-selects-container select'))
                        .map(s => s.value)
                        .filter(v => v !== "");

                    if (selectedAttrValues.length === 0) {
                        alert("Select some attribute values for this variant first!");
                        return;
                    }

                    const matchedImages = [];
                    document.querySelectorAll('[name^="existing_gallery_attributes"]').forEach(select => {
                        if (selectedAttrValues.includes(select.value)) {
                            const match = select.name.match(/\[(\d+)\]/);
                            if (!match) return;
                            const container = select.closest('.position-relative');
                            const img = container ? container.querySelector('img') : null;
                            if (img) matchedImages.push({ id: match[1], src: img.src });
                        }
                    });

                    if (matchedImages.length === 0) {
                        alert("No gallery images found linked to these attribute values.");
                        return;
                    }

                    const container = card.querySelector('.variant-gallery-container');
                    matchedImages.forEach(img => {
                        if (!container.querySelector(`input[value="${img.id}"]`)) {
                            const div = document.createElement('div');
                            div.className = 'position-relative';
                            div.innerHTML = `
                                <img src="${img.src}" class="rounded shadow-sm" style="width: 30px; height: 30px; object-fit: cover;">
                                <input type="hidden" name="variants[${vIndex}][gallery_ids][]" value="${img.id}">
                            `;
                            container.appendChild(div);
                        }
                    });
                    
                    const placeholder = container.querySelector('.text-muted');
                    if (placeholder) placeholder.remove();
                    
                    btn.classList.add('text-success');
                    setTimeout(() => btn.classList.remove('text-success'), 1000);
                }
            });

            // --- Variant Management ---
            const updateRemoveButtons = () => {
                const cards = document.querySelectorAll('.variant-card');
                const btns = document.querySelectorAll('.remove-variant-btn');
                btns.forEach(btn => btn.disabled = cards.length <= 1);
                cards.forEach((card, idx) => {
                    const label = card.querySelector('.tracking-wider');
                    if (label) label.innerHTML = `<i class="bi bi-box-seam me-1"></i> Variant #${idx + 1}`;
                });
            };

            const fetchAttributes = async () => {
                const selectedIds = Array.from(document.querySelectorAll('.category-checkbox:checked')).map(cb => cb.value);
                if (selectedIds.length === 0) {
                    renderCards([]);
                    return;
                }

                try {
                    const adminCheck = {{ Auth::guard('admin')->check() ? 'true' : 'false' }};
                    const url = adminCheck ? `{{ route('admin.categories.attributes') }}` : `{{-- route('seller.categories.attributes') --}}`;
                    const response = await fetch(`${url}?${selectedIds.map(id => `category_ids[]=${id}`).join('&')}`);
                    const data = await response.json();
                    renderCards(data);
                } catch (error) {
                    console.error('Error fetching attributes:', error);
                }
            };

            const renderCards = (attributes) => {
                const cards = document.querySelectorAll('.variant-card');
                cards.forEach((card, rowIndex) => {
                    const attrContainer = card.querySelector('.attribute-selects-container');
                    if (!attrContainer) return;
                    
                    const previousSelections = {};
                    attrContainer.querySelectorAll('select').forEach(select => {
                        const group = select.closest('.input-group');
                        const label = group ? group.querySelector('.input-group-text') : null;
                        if (label && select.value) previousSelections[label.textContent.trim()] = select.value;
                    });

                    attrContainer.innerHTML = ''; 
                    attributes.forEach(attr => {
                        let optionsHtml = '<option value="">None</option>';
                        if (attr.attribute_values) {
                            attr.attribute_values.forEach(val => {
                                const isSelected = previousSelections[attr.name] == val.id;
                                optionsHtml += `<option value="${val.id}" ${isSelected ? 'selected' : ''}>${val.value}</option>`;
                            });
                        }
                        
                        const col = document.createElement('div');
                        col.className = 'col-md-4';
                        col.innerHTML = `
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light x-small fw-bold" style="min-width: 80px;">${attr.name}</span>
                                <select name="variants[${rowIndex}][attribute_values][]" class="form-select">
                                    ${optionsHtml}
                                </select>
                            </div>
                        `;
                        attrContainer.appendChild(col);
                    });
                });
                currentAttributes = attributes;
                updateRemoveButtons();
            };

            categoryCheckboxes.forEach(cb => cb.addEventListener('change', fetchAttributes));

            const initialChecked = Array.from(categoryCheckboxes).filter(cb => cb.checked);
            if (initialChecked.length > 0) fetchAttributes();
            else if (variantIndex > 0) renderCards([]);

            if (addBtn) {
                addBtn.addEventListener('click', () => {
                    let optionsHtml = '';
                    currentAttributes.forEach(opt => {
                        let valuesList = '<option value="">None</option>';
                        if (opt.attribute_values) {
                            opt.attribute_values.forEach(val => {
                                valuesList += `<option value="${val.id}">${val.value}</option>`;
                            });
                        }
                        optionsHtml += `
                            <div class="col-md-4">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light x-small fw-bold" style="min-width: 80px;">${opt.name}</span>
                                    <select name="variants[${variantIndex}][attribute_values][]" class="form-select">
                                        ${valuesList}
                                    </select>
                                </div>
                            </div>`;
                    });

                    const variantHtml = `
                        <div class="variant-card card border shadow-none" data-index="${variantIndex}">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center py-2 px-3 border-bottom-0">
                                <span class="fw-bold small text-uppercase tracking-wider text-primary">
                                    <i class="bi bi-box-seam me-1"></i> Variant #${document.querySelectorAll('.variant-card').length + 1}
                                </span>
                                <button type="button" class="btn btn-link text-danger p-0 remove-variant-btn" title="Remove Variant">
                                    <i class="bi bi-x-circle-fill fs-5"></i>
                                </button>
                            </div>
                            <div class="card-body p-3">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label x-small fw-bold text-muted mb-1 text-uppercase">SKU *</label>
                                        <input type="text" name="variants[${variantIndex}][sku]" class="form-control form-control-sm" placeholder="e.g. SKU-..." required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label x-small fw-bold text-muted mb-1 text-uppercase">Price ($) *</label>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text">$</span>
                                            <input type="number" name="variants[${variantIndex}][price]" class="form-control" step="0.01" min="0" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label x-small fw-bold text-muted mb-1 text-uppercase">Stock *</label>
                                        <input type="number" name="variants[${variantIndex}][stock_quantity]" class="form-control form-control-sm" value="0" min="0" required>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <label class="form-label x-small fw-bold text-muted mb-0 text-uppercase">Images</label>
                                            <button type="button" class="btn p-0 text-primary x-small fw-bold auto-map-btn" title="Link images based on selected attributes">
                                                <i class="bi bi-magic me-1"></i>Auto-Map
                                            </button>
                                        </div>
                                        <div class="variant-gallery-container p-2 border rounded bg-light min-h-50px d-flex gap-1 flex-wrap align-items-center justify-content-center cursor-pointer" 
                                             onclick="openGalleryPicker(${variantIndex})" 
                                             style="min-height: 40px; border-style: dashed !important;">
                                            <span class="text-muted x-small italic text-center opacity-50"><i class="bi bi-images small"></i> Click to add</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-2 mt-3 pt-3 border-top">
                                    <div class="col-12"><h6 class="x-small fw-bold text-uppercase tracking-wider text-muted mb-2">Variant Dimensions</h6></div>
                                    <div class="col-md-3"><div class="input-group input-group-sm"><span class="input-group-text x-small fw-bold" style="width: 50px;">W (kg)</span><input type="number" name="variants[${variantIndex}][weight]" class="form-control" step="0.01" min="0" placeholder="0.00"></div></div>
                                    <div class="col-md-3"><div class="input-group input-group-sm"><span class="input-group-text x-small fw-bold" style="width: 50px;">L (cm)</span><input type="number" name="variants[${variantIndex}][length]" class="form-control" step="0.01" min="0" placeholder="0.00"></div></div>
                                    <div class="col-md-3"><div class="input-group input-group-sm"><span class="input-group-text x-small fw-bold" style="width: 50px;">B (cm)</span><input type="number" name="variants[${variantIndex}][breadth]" class="form-control" step="0.01" min="0" placeholder="0.00"></div></div>
                                    <div class="col-md-3"><div class="input-group input-group-sm"><span class="input-group-text x-small fw-bold" style="width: 50px;">H (cm)</span><input type="number" name="variants[${variantIndex}][height]" class="form-control" step="0.01" min="0" placeholder="0.00"></div></div>
                                </div>
                                <div class="mt-3 pt-3 border-top">
                                    <label class="form-label x-small fw-bold text-muted mb-2 d-block text-uppercase">Attributes Mapping</label>
                                    <div class="row g-2 attribute-selects-container">${optionsHtml}</div>
                                </div>
                            </div>
                        </div>`;
                    
                    const wrapper = document.createElement('div');
                    wrapper.innerHTML = variantHtml.trim();
                    if (variantCardsContainer) variantCardsContainer.appendChild(wrapper.firstChild);
                    variantIndex++;
                    updateRemoveButtons();
                });
            }

            if (variantCardsContainer) {
                variantCardsContainer.addEventListener('click', (e) => {
                    const removeBtn = e.target.closest('.remove-variant-btn');
                    if (removeBtn) {
                        const card = removeBtn.closest('.variant-card');
                        if (card) card.remove();
                        updateRemoveButtons();
                    }
                });
            }

            updateRemoveButtons();
        });
    </script>
    @endpush
@if(isset($product))
<!-- Add Review Modal -->
<div class="modal fade" id="addReviewModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.reviews.store') }}" method="POST" class="modal-content border-0 shadow">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <div class="modal-header border-bottom-0 pt-4 px-4">
                <h5 class="modal-title fw-bold">Add Manual Review</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-4">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted text-uppercase">Rating</label>
                    <select name="rating" class="form-select border-light-subtle" required>
                        @for($i=5; $i>=1; $i--) <option value="{{$i}}">{{$i}} Stars</option> @endfor
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted text-uppercase">Review Text</label>
                    <textarea name="review" class="form-control border-light-subtle" rows="4" placeholder="Write the customer's review here..." required></textarea>
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-bold text-muted text-uppercase">Status</label>
                    <select name="status" class="form-select border-light-subtle" required>
                        <option value="approved">Approved</option>
                        <option value="pending">Pending</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Submit Review</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Review Modal -->
<div class="modal fade" id="editReviewModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form id="editReviewForm" method="POST" class="modal-content border-0 shadow">
            @csrf
            @method('PUT')
            <div class="modal-header border-bottom-0 pt-4 px-4">
                <h5 class="modal-title fw-bold">Edit Review</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-4">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted text-uppercase">Rating</label>
                    <select name="rating" id="edit_rating" class="form-select border-light-subtle" required>
                        @for($i=5; $i>=1; $i--) <option value="{{$i}}">{{$i}} Stars</option> @endfor
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted text-uppercase">Review Text</label>
                    <textarea name="review" id="edit_review_text" class="form-control border-light-subtle" rows="4" required></textarea>
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-bold text-muted text-uppercase">Status</label>
                    <select name="status" id="edit_status" class="form-select border-light-subtle" required>
                        <option value="approved">Approved</option>
                        <option value="pending">Pending</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Update Review</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function editReview(review) {
        const form = document.getElementById('editReviewForm');
        form.action = `/admin/reviews/${review.id}`;
        document.getElementById('edit_rating').value = review.rating;
        document.getElementById('edit_review_text').value = review.review;
        document.getElementById('edit_status').value = review.status;
        new bootstrap.Modal(document.getElementById('editReviewModal')).show();
    }
</script>
@endpush
@endif

</x-layouts.backend>
