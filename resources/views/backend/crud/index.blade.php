<x-layouts.backend title="Manage Products">
    @php
        $routePrefix = Auth::guard('admin')->check() ? 'admin' : 'seller';
        $productsRoute = $routePrefix . '.products';
    @endphp
    
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h4 class="mb-1 text-body-emphasis fw-bold">Products</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route($routePrefix . '.dashboard') }}" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Products</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary d-flex align-items-center gap-2" type="button" data-bs-toggle="modal" data-bs-target="#bulkPriceUpdateModal">
                <i class="bi bi-currency-dollar"></i> Bulk Price Update
            </button>
            <button class="btn btn-outline-secondary d-flex align-items-center gap-2" type="button" data-bs-toggle="collapse" data-bs-target="#advancedFilter" aria-expanded="false" aria-controls="advancedFilter">
                <i class="bi bi-funnel"></i> Filters <span class="badge text-bg-secondary ms-1">2</span>
            </button>
            <a href="{{ route($productsRoute . '.create') }}" class="btn btn-primary d-flex align-items-center gap-2 shadow-sm">
                <i class="bi bi-plus-lg"></i> Add New Product
            </a>
        </div>
    </div>

    <!-- Advanced Filter Collapse -->
    <div class="collapse mb-4" id="advancedFilter">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form action="{{ route($productsRoute . '.index') }}" method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-medium text-muted">Search</label>
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Product name or SKU..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-medium text-muted">Category</label>
                        <select class="form-select form-select-sm" name="category">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-medium text-muted">Status</label>
                        <select class="form-select form-select-sm" name="status">
                            <option value="">Any Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-medium text-muted">Price Range</label>
                        <div class="input-group input-group-sm">
                            <input type="number" class="form-control" placeholder="Min" name="min_price" value="{{ request('min_price') }}">
                            <span class="input-group-text">-</span>
                            <input type="number" class="form-control" placeholder="Max" name="max_price" value="{{ request('max_price') }}">
                        </div>
                    </div>
                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Apply Filters</button>
                        <a href="{{ route($productsRoute . '.index') }}" class="btn btn-light border btn-sm">Reset</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if(request()->anyFilled(['category', 'status', 'min_price', 'max_price', 'search']))
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <span class="text-muted small">Filtered by:</span>
            
            @if(request()->filled('search'))
                <span class="badge rounded-pill text-bg-light border d-flex align-items-center gap-1 pe-2">
                    Search: "{{ request('search') }}"
                    <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}" class="btn-close" style="font-size: 0.45rem;" aria-label="Remove"></a>
                </span>
            @endif

            @if(request()->filled('category'))
                @php $activeCat = $categories->find(request('category')); @endphp
                <span class="badge rounded-pill text-bg-light border d-flex align-items-center gap-1 pe-2">
                    Category: {{ $activeCat?->name ?? 'Unknown' }}
                    <a href="{{ request()->fullUrlWithQuery(['category' => null]) }}" class="btn-close" style="font-size: 0.45rem;" aria-label="Remove"></a>
                </span>
            @endif

            @if(request()->filled('status'))
                <span class="badge rounded-pill text-bg-light border d-flex align-items-center gap-1 pe-2">
                    Status: {{ ucfirst(request('status')) }}
                    <a href="{{ request()->fullUrlWithQuery(['status' => null]) }}" class="btn-close" style="font-size: 0.45rem;" aria-label="Remove"></a>
                </span>
            @endif

            @if(request()->filled('min_price') || request()->filled('max_price'))
                <span class="badge rounded-pill text-bg-light border d-flex align-items-center gap-1 pe-2">
                    Price: {{ request('min_price', 0) }} - {{ request('max_price', '∞') }}
                    <a href="{{ request()->fullUrlWithQuery(['min_price' => null, 'max_price' => null]) }}" class="btn-close" style="font-size: 0.45rem;" aria-label="Remove"></a>
                </span>
            @endif

            <a href="{{ route($productsRoute . '.index') }}" class="text-danger small text-decoration-none hover-underline">Clear all</a>
        </div>
        <div class="text-muted small fw-medium">
            Showing <span class="text-body-emphasis fw-bold">{{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }}</span> of <span class="text-body-emphasis fw-bold">{{ $products->total() }}</span> results
        </div>
    </div>
    @else
    <div class="d-flex justify-content-end mb-3">
        <div class="text-muted small fw-medium">
            Showing <span class="text-body-emphasis fw-bold">{{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }}</span> of <span class="text-body-emphasis fw-bold">{{ $products->total() }}</span> results
        </div>
    </div>
    @endif

    <!-- Data Table Card -->
    <div class="card border-0 shadow-sm overflow-hidden">
        
        <!-- Bulk Actions Header (Appears when rows selected) -->
        <div class="bg-primary-subtle border-bottom px-4 py-2 d-none align-items-center justify-content-between" id="bulkActionsBar" style="min-height: 56px;">
            <div class="d-flex align-items-center gap-3">
                <span class="text-primary fw-bold small"><span id="selectedCount">0</span> selected</span>
                <div class="vr bg-primary opacity-25"></div>
                <div class="btn-group btn-group-sm">
                    <button type="button" class="btn btn-outline-primary bg-white" data-bs-toggle="modal" data-bs-target="#bulkPriceUpdateModal" id="bulkPriceBtn"><i class="bi bi-currency-dollar me-1"></i> Update Prices</button>
                    <button type="button" class="btn btn-outline-primary bg-white"><i class="bi bi-tag me-1"></i> Update Status</button>
                    <button type="button" class="btn btn-outline-danger bg-white"><i class="bi bi-trash me-1"></i> Delete Selected</button>
                </div>
            </div>
            <button type="button" class="btn-close btn-sm" id="clearSelection" aria-label="Close"></button>
        </div>

        <div class="table-responsive" style="max-height: 60vh;">
            <table class="table table-hover table-nowrap mb-0 align-middle">
                <thead class="table-light sticky-top" style="z-index: 10;">
                    <tr>
                        <th scope="col" style="width: 40px;" class="text-center pe-0">
                            <div class="form-check m-0 d-flex justify-content-center">
                                <input class="form-check-input select-all" type="checkbox" id="selectAll">
                            </div>
                        </th>
                        <th scope="col" class="fw-semibold text-muted small text-uppercase" style="cursor: pointer;">
                            ID <i class="bi bi-arrow-down-short"></i>
                        </th>
                        <th scope="col" class="fw-semibold text-muted small text-uppercase">Product</th>
                        <th scope="col" class="fw-semibold text-muted small text-uppercase">Category</th>
                        <th scope="col" class="fw-semibold text-muted small text-uppercase">Price</th>
                        <th scope="col" class="fw-semibold text-muted small text-uppercase">Stock</th>
                        <th scope="col" class="fw-semibold text-muted small text-uppercase">Status</th>
                        <th scope="col" class="fw-semibold text-muted small text-uppercase text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Real data rows rendered via loop -->
                    @forelse ($products as $product)
                    <tr>
                        <td class="text-center pe-0">
                            <div class="form-check m-0 d-flex justify-content-center">
                                <input class="form-check-input row-select" type="checkbox" value="{{ $product->id }}">
                            </div>
                        </td>
                        <td class="text-muted">#PRD-{{ $product->id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-body-secondary rounded overflow-hidden shadow-sm d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <i class="bi bi-image text-muted fs-4"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-semibold">{{ Str::limit($product->name, 35) }}</h6>
                                    <small class="text-muted d-block">Slug: {{ $product->slug ?: 'N/A' }}</small>
                                    <small class="text-muted d-block">Vendor: {{ $product->vendor->name ?? 'None' }}</small>
                                    @if($product->tags && $product->tags->count() > 0)
                                        <div class="d-flex flex-wrap gap-1 mt-1">
                                            @foreach($product->tags as $tag)
                                                <span class="badge bg-secondary-subtle text-secondary rounded-1" style="font-size: 0.65rem;">{{ $tag->name }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            @foreach($product->categories->take(2) as $category)
                                <span class="badge text-bg-light border text-secondary">{{ $category->name }}</span>
                            @endforeach
                            @if($product->categories->count() > 2)
                                <span class="badge text-bg-light border text-secondary">+{{ $product->categories->count() - 2 }}</span>
                            @endif
                        </td>
                        <td class="fw-medium">${{ number_format($product->base_price, 2) }}</td>
                        <td>
                            @php $stock = $product->variants->sum('stock_quantity'); @endphp
                            @if($stock > 20)
                                <span class="text-success small fw-medium"><i class="bi bi-check-circle me-1"></i>{{ $stock }} in stock</span>
                            @elseif($stock > 0)
                                <span class="text-warning small fw-medium"><i class="bi bi-exclamation-triangle me-1"></i>Low stock ({{ $stock }})</span>
                            @else
                                <span class="text-danger small fw-medium"><i class="bi bi-x-circle me-1"></i>Out of stock</span>
                            @endif
                        </td>
                        <td>
                            @if($product->status == 'active')
                                <span class="badge text-bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1 rounded-pill">Active</span>
                            @else
                                <span class="badge text-bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-2 py-1 rounded-pill">Draft</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route($productsRoute . '.show', $product->id) }}" class="btn btn-light border text-primary" title="View"><i class="bi bi-eye"></i></a>
                                <a href="{{ route($productsRoute . '.edit', $product->id) }}" class="btn btn-light border text-body" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route($productsRoute . '.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this product?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-light border text-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-box-seam fs-1 d-block mb-3"></i>
                            No products found matching your criteria.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="card-footer bg-white border-top py-3 d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-2">
                <span class="text-muted small">Rows per page:</span>
                <select class="form-select form-select-sm w-auto border-0 shadow-sm" aria-label="Per page">
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="500">500</option>
                </select>
            </div>
            
            <nav aria-label="Page navigation">
                {{ $products->links('pagination::bootstrap-5') }}
            </nav>
        </div>
    </div>

    <!-- Bulk Price Update Modal -->
    <div class="modal fade" id="bulkPriceUpdateModal" tabindex="-1" aria-labelledby="bulkPriceUpdateModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered ">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold" id="bulkPriceUpdateModalLabel"><i class="bi bi-currency-dollar me-2"></i>Bulk Price Update</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route($productsRoute . '.bulk-price-update') }}" method="POST" id="bulkPriceForm">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted text-uppercase">1. Select Scope</label>
                            <div class="d-flex flex-column gap-2">
                                <div class="form-check custom-option">
                                    <input class="form-check-input" type="radio" name="scope" id="scopeSelected" value="selected" checked>
                                    <label class="form-check-label w-100" for="scopeSelected">
                                        <span class="fw-bold d-block">Selected Products</span>
                                        <span class="text-muted small" id="selectedScopeNote">Apply to the items you checked in the table (<span class="checked-count">0</span> items).</span>
                                    </label>
                                </div>
                                <div class="form-check custom-option">
                                    <input class="form-check-input" type="radio" name="scope" id="scopeAll" value="all">
                                    <label class="form-check-label w-100" for="scopeAll">
                                        <span class="fw-bold d-block">All Products</span>
                                        <span class="text-muted small">Apply to every product you own.</span>
                                    </label>
                                </div>
                                <div class="form-check custom-option">
                                    <input class="form-check-input" type="radio" name="scope" id="scopeCategory" value="category">
                                    <label class="form-check-label w-100" for="scopeCategory">
                                        <span class="fw-bold d-block">By Category</span>
                                        <span class="text-muted small">Apply to all products in a specific category.</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4 d-none" id="categorySelectWrapper">
                            <label class="form-label fw-bold small text-muted text-uppercase">Select Category</label>
                            <select name="category_id" class="form-select">
                                <option value="">Choose a category...</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <hr class="my-4 opacity-25">

                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted text-uppercase">2. Update Details</label>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label small">Action Mode</label>
                                    <select name="action_type" class="form-select fw-medium" required>
                                        <option value="percentage_increase">Percentage Increase (+%)</option>
                                        <option value="percentage_decrease">Percentage Decrease (-%)</option>
                                        <option value="fixed_increase">Increase by Fixed Amount (+₹)</option>
                                        <option value="fixed_decrease">Decrease by Fixed Amount (-₹)</option>
                                        <option value="set_fixed">Set to New Fixed Price (=₹)</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small">Value</label>
                                    <div class="input-group">
                                        <span class="input-group-text" id="valueSymbol">%</span>
                                        <input type="number" name="value" class="form-control form-control-lg fw-bold" placeholder="0.00" step="0.01" min="0" required>
                                    </div>
                                    <div class="form-text text-muted small mt-2">
                                        <i class="bi bi-info-circle me-1"></i> Prices will be rounded and will not go below zero.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="productIdsContainer"></div>
                    </div>
                    <div class="modal-footer bg-light border-0 p-4">
                        <button type="button" class="btn btn-link text-muted fw-bold text-decoration-none" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4 fw-bold shadow-sm" id="applyUpdateBtn">
                            Apply Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .custom-option { border: 1px solid #dee2e6; padding: 1rem 1rem 1rem 2.5rem; border-radius: 0.5rem; transition: all 0.2s; cursor: pointer; }
        .custom-option:hover { background-color: #f8f9fa; border-color: var(--bs-primary); }
        .custom-option input:checked + label .fw-bold { color: var(--bs-primary); }
        .custom-option:has(input:checked) { border-color: var(--bs-primary); background-color: rgba(var(--bs-primary-rgb), 0.05); }
    </style>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const selectAll = document.getElementById('selectAll');
            const rowCheckboxes = document.querySelectorAll('.row-select');
            const bulkActionsBar = document.getElementById('bulkActionsBar');
            const selectedCount = document.getElementById('selectedCount');
            const clearSelection = document.getElementById('clearSelection');

            const updateBulkActions = () => {
                const checked = document.querySelectorAll('.row-select:checked').length;
                if (checked > 0) {
                    bulkActionsBar.classList.remove('d-none');
                    bulkActionsBar.classList.add('d-flex');
                    selectedCount.textContent = checked;
                    selectAll.checked = (checked === rowCheckboxes.length);
                    selectAll.indeterminate = (checked > 0 && checked < rowCheckboxes.length);
                } else {
                    bulkActionsBar.classList.add('d-none');
                    bulkActionsBar.classList.remove('d-flex');
                    selectAll.checked = false;
                    selectAll.indeterminate = false;
                }
            };

            selectAll.addEventListener('change', (e) => {
                rowCheckboxes.forEach(cb => cb.checked = e.target.checked);
                updateBulkActions();
            });

            rowCheckboxes.forEach(cb => cb.addEventListener('change', updateBulkActions));

            clearSelection.addEventListener('click', () => {
                selectAll.checked = false;
                rowCheckboxes.forEach(cb => cb.checked = false);
                updateBulkActions();
            });
            const bulkPriceModal = document.getElementById('bulkPriceUpdateModal');
            const bulkPriceForm = document.getElementById('bulkPriceForm');
            const productIdsContainer = document.getElementById('productIdsContainer');
            const scopeRadios = document.querySelectorAll('input[name="scope"]');
            const categoryWrapper = document.getElementById('categorySelectWrapper');
            const actionSelect = document.querySelector('select[name="action_type"]');
            const valueSymbol = document.getElementById('valueSymbol');

            const updateModalState = () => {
                const checkedRows = document.querySelectorAll('.row-select:checked');
                const checkedCount = checkedRows.length;
                
                // Update text in modal
                document.querySelectorAll('.checked-count').forEach(el => el.textContent = checkedCount);
                
                const scopeSelected = document.getElementById('scopeSelected');
                if (checkedCount === 0) {
                    scopeSelected.disabled = true;
                    if (scopeSelected.checked) {
                        document.getElementById('scopeAll').checked = true;
                    }
                    document.getElementById('selectedScopeNote').textContent = "No products selected in table.";
                } else {
                    scopeSelected.disabled = false;
                    document.getElementById('selectedScopeNote').textContent = `Apply to the ${checkedCount} items you checked in the table.`;
                }

                // Show/Hide category select
                const isCategory = document.getElementById('scopeCategory').checked;
                categoryWrapper.classList.toggle('d-none', !isCategory);
                categoryWrapper.querySelector('select').required = isCategory;

                // Update Symbol
                const mode = actionSelect.value;
                if (mode.includes('percentage')) {
                    valueSymbol.textContent = '%';
                } else {
                    valueSymbol.textContent = '₹';
                }
            };

            bulkPriceModal.addEventListener('show.bs.modal', updateModalState);
            scopeRadios.forEach(r => r.addEventListener('change', updateModalState));
            actionSelect.addEventListener('change', updateModalState);

            bulkPriceForm.addEventListener('submit', (e) => {
                // Clear old inputs
                productIdsContainer.innerHTML = '';
                
                const scope = document.querySelector('input[name="scope"]:checked').value;
                if (scope === 'selected') {
                    const checkedRows = document.querySelectorAll('.row-select:checked');
                    checkedRows.forEach(cb => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'product_ids[]';
                        input.value = cb.value;
                        productIdsContainer.appendChild(input);
                    });
                }

                const btn = document.getElementById('applyUpdateBtn');
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Updating...';
                btn.disabled = true;
            });
        });
    </script>
    @endpush
</x-layouts.backend>
