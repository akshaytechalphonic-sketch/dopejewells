<x-layouts.backend title="{{ isset($attribute) ? 'Edit Attribute' : 'Create Attribute' }}">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h4 class="mb-1 text-body-emphasis fw-bold">{{ isset($attribute) ? 'Edit Attribute' : 'Create Attribute' }}</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.attributes.index') }}" class="text-decoration-none text-muted">Attributes</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ isset($attribute) ? 'Edit' : 'Create' }}</li>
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
            <span class="text-muted small fw-medium d-none d-md-inline-block">Attribute details</span>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.attributes.index') }}" class="btn btn-light border px-4 shadow-sm">Cancel</a>
                <button type="submit" form="attributeForm" class="btn btn-primary px-4 shadow-sm">
                    <i class="bi bi-floppy me-1"></i> Save Attribute
                </button>
            </div>
        </div>
    </div>

    @php 
        $attr = $attribute ?? null; 
        $values = isset($attribute) ? $attribute->attributeValues : [];
        if (empty($values) && !isset($attribute)) {
            $values = [new \App\Models\AttributeValue(['value' => ''])];
        }
    @endphp
    
    <form id="attributeForm" action="{{ isset($attribute) ? route('admin.attributes.update', $attribute->id) : route('admin.attributes.store') }}" method="POST">
        @csrf
        @if(isset($attribute))
            @method('PUT')
        @endif
        
        <div class="row g-4 mb-5">
            <div class="col-lg-12">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-bottom-0 pt-4 pb-0">
                        <h6 class="card-title fw-bold mb-0">Attribute Configuration</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label fw-medium text-muted small">Attribute Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg fs-6" id="name" name="name" value="{{ old('name', $attr?->name ?? '') }}" placeholder="e.g. Size, Tone, Material" required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Attribute Values (Complex Table) -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-bottom pt-4 pb-3 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title fw-bold mb-1">Attribute Values & Category Mapping</h6>
                            <p class="small text-muted mb-0">Define values and optionally restrict them to specific categories.</p>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="addValueBtn"><i class="bi bi-plus"></i> Add Value</button>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4 small text-muted text-uppercase fw-bold" style="width: 300px;">Value Name *</th>
                                        <th class="small text-muted text-uppercase fw-bold">Applicable Categories (Optional)</th>
                                        <th class="pe-4 text-end small text-muted text-uppercase fw-bold" style="width: 80px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="optionsContainer">
                                    @foreach($values as $index => $v)
                                        <tr class="option-row">
                                            <td class="ps-4">
                                                <input type="hidden" name="values[{{$index}}][id]" value="{{ $v->id ?? '' }}">
                                                <input type="text" name="values[{{$index}}][value]" class="form-control form-control-sm" value="{{ old("values.{$index}.value", $v->value) }}" placeholder="e.g. XL, Metal, Matte" required>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-wrap gap-1">
                                                    @php
                                                        $selectedCatIds = old("values.{$index}.categories", (isset($v->id) ? $v->categories->pluck('id')->toArray() : []));
                                                    @endphp
                                                    <select name="values[{{$index}}][categories][]" class="form-select form-select-sm select-categories" multiple style="min-height: 80px;">
                                                        @foreach($categories as $category)
                                                            <option value="{{ $category->id }}" {{ in_array($category->id, $selectedCatIds) ? 'selected' : '' }}>
                                                                {{ $category->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <div class="form-text mt-1 x-small text-muted">Hold Ctrl/Cmd to select multiple. If empty, it inherits category mapping from the attribute group.</div>
                                                </div>
                                            </td>
                                            <td class="pe-4 text-end">
                                                <button class="btn btn-sm btn-outline-danger remove-value-btn" type="button" {{ count($values) <= 1 ? 'disabled' : '' }}><i class="bi bi-trash"></i></button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('optionsContainer');
            const addBtn = document.getElementById('addValueBtn');
            const categories = @json($categories);
            let variantIndex = {{ count($values) }};

            const updateRemoveButtons = () => {
                const rows = document.querySelectorAll('.option-row');
                const btns = document.querySelectorAll('.remove-value-btn');
                btns.forEach(btn => btn.disabled = rows.length <= 1);
            };

            addBtn.addEventListener('click', () => {
                const tr = document.createElement('tr');
                tr.className = 'option-row';
                
                let optionsHtml = '';
                categories.forEach(cat => {
                    optionsHtml += `<option value="${cat.id}">${cat.name}</option>`;
                });

                tr.innerHTML = `
                    <td class="ps-4">
                        <input type="text" name="values[${variantIndex}][value]" class="form-control form-control-sm" placeholder="New Value" required>
                    </td>
                    <td>
                        <select name="values[${variantIndex}][categories][]" class="form-select form-select-sm select-categories" multiple style="min-height: 80px;">
                            ${optionsHtml}
                        </select>
                        <div class="form-text mt-1 x-small text-muted">Hold Ctrl/Cmd to select multiple.</div>
                    </td>
                    <td class="pe-4 text-end">
                        <button class="btn btn-sm btn-outline-danger remove-value-btn" type="button"><i class="bi bi-trash"></i></button>
                    </td>
                `;
                container.appendChild(tr);
                variantIndex++;
                updateRemoveButtons();
                tr.querySelector('input').focus();
            });

            container.addEventListener('click', (e) => {
                const btn = e.target.closest('.remove-value-btn');
                if(btn && !btn.disabled) {
                    const row = btn.closest('.option-row');
                    row.remove();
                    updateRemoveButtons();
                }
            });
        });
    </script>
    <style>
        .x-small { font-size: 0.75rem; }
    </style>
    @endpush
</x-layouts.backend>
