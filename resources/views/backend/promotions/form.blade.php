<x-layouts.backend title="{{ isset($promotion) ? 'Edit Promotion' : 'Create Promotion' }}">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h4 class="mb-1 text-body-emphasis fw-bold">{{ isset($promotion) ? 'Edit Promotion' : 'Create Promotion' }}</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.promotions.index') }}" class="text-decoration-none text-muted">Promotions</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ isset($promotion) ? 'Edit' : 'Create' }}</li>
                </ol>
            </nav>
        </div>
    </div>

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
            <span class="text-muted small fw-medium d-none d-md-inline-block">Promotion details</span>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.promotions.index') }}" class="btn btn-light border px-4 shadow-sm">Cancel</a>
                <button type="submit" form="promoForm" class="btn btn-primary px-4 shadow-sm">
                    <i class="bi bi-floppy me-1"></i> Save Promotion
                </button>
            </div>
        </div>
    </div>

    @php $prm = $promotion ?? null; @endphp
    <form id="promoForm" action="{{ isset($promotion) ? route('admin.promotions.update', $promotion->id) : route('admin.promotions.store') }}" method="POST">
        @csrf
        @if(isset($promotion))
            @method('PUT')
        @endif
        
        <div class="row g-4 mb-5">
            <div class="col-lg-8">
                <!-- Basic Info -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-bottom-0 pt-4 pb-0">
                        <h6 class="card-title fw-bold mb-0">Basic Information</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label fw-medium text-muted small">Campaign Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $prm?->name ?? '') }}" placeholder="e.g. Summer Sale 2026" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="code" class="form-label fw-medium text-muted small">Discount Code <span class="text-danger">*</span></label>
                                <input type="text" class="form-control font-monospace text-uppercase" id="code" name="code" value="{{ old('code', $prm?->code ?? '') }}" placeholder="e.g. SUMMER26" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label for="description" class="form-label fw-medium text-muted small">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3" placeholder="Internal notes or public description">{{ old('description', $prm?->description ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Discount Details -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-bottom-0 pt-4 pb-0">
                        <h6 class="card-title fw-bold mb-0">Discount Details</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label for="discount_type" class="form-label fw-medium text-muted small">Discount Type <span class="text-danger">*</span></label>
                                <select class="form-select" id="discount_type" name="discount_type" required>
                                    <option value="percentage" {{ old('discount_type', $prm?->discount_type) == 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                                    <option value="fixed" {{ old('discount_type', $prm?->discount_type) == 'fixed' ? 'selected' : '' }}>Fixed Amount ($)</option>
                                    <option value="dynamic" {{ old('discount_type', $prm?->discount_type) == 'dynamic' ? 'selected' : '' }}>Dynamic (Rules Based)</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="discount_value" class="form-label fw-medium text-muted small">Discount Value <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control" id="discount_value" name="discount_value" value="{{ old('discount_value', $prm?->discount_value ?? '0') }}" required>
                                <div class="form-text x-small mt-1 text-muted">Set to 0 if using solely dynamic rules.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dynamic Rules -->
                <div class="card border-0 shadow-sm mb-4" id="dynamicRulesCard">
                    <div class="card-header bg-transparent d-flex justify-content-between align-items-center pt-4 pb-0 border-bottom-0">
                        <h6 class="card-title fw-bold mb-0">Dynamic Rules</h6>
                        <button type="button" class="btn btn-sm btn-outline-primary shadow-sm" id="addRuleBtn">
                            <i class="bi bi-plus-lg me-1"></i> Add Rule
                        </button>
                    </div>
                    <div class="card-body p-4">
                        <div id="rulesContainer">
                            @php $rules = old('rules', isset($prm) ? $prm->rules->toArray() : []); @endphp
                            @foreach($rules as $index => $rule)
                                <div class="rule-item border rounded p-3 mb-3 bg-light">
                                    <input type="hidden" name="rules[{{$index}}][id]" value="{{ $rule['id'] ?? '' }}">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="mb-0 fw-semibold text-muted">Rule #{{ $index + 1 }}</h6>
                                        <button type="button" class="btn btn-sm text-danger remove-rule" title="Remove Rule"><i class="bi bi-trash"></i></button>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-md-4">
                                            <label class="form-label fw-medium text-muted small">Rule Type</label>
                                            <select class="form-select form-select-sm rule-type-select" name="rules[{{$index}}][rule_type]" required>
                                                <option value="bogo" {{ ($rule['rule_type'] ?? '') == 'bogo' ? 'selected' : '' }}>Buy X Get Y Free</option>
                                                <option value="cart_discount" {{ ($rule['rule_type'] ?? '') == 'cart_discount' ? 'selected' : '' }}>Cart Discount Total</option>
                                            </select>
                                        </div>
                                        <div class="col-md-8 config-container">
                                            <!-- Config fields injected by JS -->
                                            <textarea class="d-none config-data">{{ json_encode($rule['configuration'] ?? []) }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div id="emptyRulesMsg" class="text-center py-4 text-muted {{ count($rules) > 0 ? 'd-none' : '' }}">
                            No dynamic rules added. Click "Add Rule" to define advanced logic.
                        </div>
                    </div>
                </div>
                
                <!-- Limits & Usage -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-bottom-0 pt-4 pb-0">
                        <h6 class="card-title fw-bold mb-0">Limits & Usage</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label for="usage_limit" class="form-label fw-medium text-muted small">Total Usage Limit</label>
                                <input type="number" class="form-control" id="usage_limit" name="usage_limit" value="{{ old('usage_limit', $prm?->usage_limit ?? '') }}" placeholder="Unlimited if blank">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="usage_limit_per_user" class="form-label fw-medium text-muted small">Limit Per User</label>
                                <input type="number" class="form-control" id="usage_limit_per_user" name="usage_limit_per_user" value="{{ old('usage_limit_per_user', $prm?->usage_limit_per_user ?? '1') }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Status & Timing -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-bottom-0 pt-4 pb-0">
                        <h6 class="card-title fw-bold mb-0">Status & Timing</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="form-check form-switch mb-4 fs-5">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" {{ old('is_active', $prm?->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label ms-2 text-body fs-6 mt-1" for="is_active">Promotion Active</label>
                        </div>
                        <div class="mb-3">
                            <label for="valid_from" class="form-label fw-medium text-muted small">Valid From</label>
                            <input type="datetime-local" class="form-control" id="valid_from" name="valid_from" value="{{ old('valid_from', $prm && $prm->valid_from ? $prm->valid_from->format('Y-m-d\TH:i') : '') }}">
                        </div>
                        <div class="mb-3">
                            <label for="valid_until" class="form-label fw-medium text-muted small">Valid Until</label>
                            <input type="datetime-local" class="form-control" id="valid_until" name="valid_until" value="{{ old('valid_until', $prm && $prm->valid_until ? $prm->valid_until->format('Y-m-d\TH:i') : '') }}">
                        </div>
                    </div>
                </div>

                <!-- Applicability -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-bottom-0 pt-4 pb-0">
                        <h6 class="card-title fw-bold mb-0">Applicability</h6>
                    </div>
                    <div class="card-body p-4">
                        <p class="small text-muted mb-3">Leave blank to apply to all products.</p>
                        
                        <div class="mb-4">
                            <label for="categories" class="form-label fw-medium text-muted small">Specific Categories</label>
                            @php $selectedCats = old('categories', isset($prm) ? $prm->categories->pluck('id')->toArray() : []); @endphp
                            <select class="form-select form-select-sm" id="categories" name="categories[]" multiple style="height: 120px;">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ in_array($category->id, $selectedCats) ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="products" class="form-label fw-medium text-muted small">Specific Products</label>
                            @php $selectedProds = old('products', isset($prm) ? $prm->products->pluck('id')->toArray() : []); @endphp
                            <select class="form-select form-select-sm" id="products" name="products[]" multiple style="height: 150px;">
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" {{ in_array($product->id, $selectedProds) ? 'selected' : '' }}>
                                        {{ $product->name }} ({{ $product->sku ?? 'No SKU' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <template id="ruleTemplate">
        <div class="rule-item border rounded p-3 mb-3 bg-light">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0 fw-semibold text-muted rule-title">Rule</h6>
                <button type="button" class="btn btn-sm text-danger remove-rule" title="Remove Rule"><i class="bi bi-trash"></i></button>
            </div>
            <div class="row g-2">
                <div class="col-md-4">
                    <label class="form-label fw-medium text-muted small">Rule Type</label>
                    <select class="form-select form-select-sm rule-type-select" name="rules[__INDEX__][rule_type]" required>
                        <option value="" selected disabled>Select Type</option>
                        <option value="bogo">Buy X Get Y Free</option>
                        <option value="cart_discount">Cart Discount Total</option>
                    </select>
                </div>
                <div class="col-md-8 config-container d-flex gap-2">
                    <!-- Dynamic configs go here -->
                </div>
            </div>
        </div>
    </template>

    <template id="bogoConfig">
        <div class="w-50">
            <label class="form-label fw-medium text-muted small">Buy Qty</label>
            <input type="number" class="form-control form-control-sm" name="rules[__INDEX__][configuration][buy_qty]" value="__BUY__" required>
        </div>
        <div class="w-50">
            <label class="form-label fw-medium text-muted small">Get Qty (Free)</label>
            <input type="number" class="form-control form-control-sm" name="rules[__INDEX__][configuration][get_qty]" value="__GET__" required>
        </div>
    </template>

    <template id="cartDiscountConfig">
        <div class="w-100">
            <label class="form-label fw-medium text-muted small">Min Cart Total ($)</label>
            <input type="number" step="0.01" class="form-control form-control-sm" name="rules[__INDEX__][configuration][min_cart_total]" value="__TOTAL__" required>
        </div>
    </template>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let ruleIndex = document.querySelectorAll('.rule-item').length;
            const container = document.getElementById('rulesContainer');
            const template = document.getElementById('ruleTemplate').innerHTML;
            const bogoTpl = document.getElementById('bogoConfig').innerHTML;
            const cartTpl = document.getElementById('cartDiscountConfig').innerHTML;

            function updateConfigUI(ruleType, configContainer, index, configData = {}) {
                if (ruleType === 'bogo') {
                    configContainer.innerHTML = bogoTpl
                        .replace(/__INDEX__/g, index)
                        .replace('__BUY__', configData.buy_qty || 1)
                        .replace('__GET__', configData.get_qty || 1);
                } else if (ruleType === 'cart_discount') {
                    configContainer.innerHTML = cartTpl
                        .replace(/__INDEX__/g, index)
                        .replace('__TOTAL__', configData.min_cart_total || 0);
                } else {
                    configContainer.innerHTML = '';
                }
            }

            // Initialize existing rules
            document.querySelectorAll('.rule-item').forEach((item, idx) => {
                const select = item.querySelector('.rule-type-select');
                const confContainer = item.querySelector('.config-container');
                const rawConfig = item.querySelector('.config-data')?.value || '{}';
                
                try {
                    const parsed = JSON.parse(rawConfig);
                    if(select.value) updateConfigUI(select.value, confContainer, idx, parsed);
                } catch(e) {}

                select.addEventListener('change', function() {
                    updateConfigUI(this.value, confContainer, idx);
                });
            });

            document.getElementById('addRuleBtn').addEventListener('click', function() {
                document.getElementById('emptyRulesMsg').classList.add('d-none');
                
                const newRule = document.createElement('div');
                newRule.innerHTML = template.replace(/__INDEX__/g, ruleIndex);
                const ruleItem = newRule.firstElementChild;
                ruleItem.querySelector('.rule-title').innerText = 'Rule #' + (ruleIndex + 1);
                
                container.appendChild(ruleItem);

                const select = ruleItem.querySelector('.rule-type-select');
                const confContainer = ruleItem.querySelector('.config-container');
                
                select.addEventListener('change', function() {
                    updateConfigUI(this.value, confContainer, ruleIndex);
                });

                ruleIndex++;
            });

            container.addEventListener('click', function(e) {
                if (e.target.closest('.remove-rule')) {
                    e.target.closest('.rule-item').remove();
                    if (container.querySelectorAll('.rule-item').length === 0) {
                        document.getElementById('emptyRulesMsg').classList.remove('d-none');
                    }
                }
            });
        });
    </script>
    @endpush
</x-layouts.backend>
