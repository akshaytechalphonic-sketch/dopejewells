<x-layouts.backend title="{{ isset($category) ? 'Edit Category' : 'Create Category' }}">
    
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h4 class="mb-1 text-body-emphasis fw-bold">{{ isset($category) ? 'Edit Category' : 'Create Category' }}</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}" class="text-decoration-none text-muted">Categories</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ isset($category) ? 'Edit' : 'Create' }}</li>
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
            <span class="text-muted small fw-medium d-none d-md-inline-block">Category details</span>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-light border px-4 shadow-sm">Cancel</a>
                <button type="submit" form="categoryForm" class="btn btn-primary px-4 shadow-sm">
                    <i class="bi bi-floppy me-1"></i> Save Category
                </button>
            </div>
        </div>
    </div>

    <form id="categoryForm" action="{{ isset($category) ? route('admin.categories.update', $category->id) : route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($category))
            @method('PUT')
        @endif
        
        <div class="row g-4 mb-5">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-bottom-0 pt-4 pb-0">
                        <h6 class="card-title fw-bold mb-0">Category Details</h6>
                    </div>
                    @php $cat = $category ?? null; @endphp
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label for="name" class="form-label fw-medium text-muted small">Category Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg fs-6" id="name" name="name" value="{{ old('name', $cat?->name ?? '') }}" placeholder="e.g. Electronics, Laptops, Accessories" required>
                        </div>
                        <div class="mb-3">
                            <label for="slug" class="form-label fw-medium text-muted small">Slug (Optional)</label>
                            <input type="text" class="form-control" id="slug" name="slug" value="{{ old('slug', $cat?->slug ?? '') }}" placeholder="e.g. electronics (auto-generated if empty)">
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label fw-medium text-muted small">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="4" placeholder="Brief description of the category...">{{ old('description', $cat?->description ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label for="parent_category_id" class="form-label fw-medium text-muted small">Parent Category</label>
                            <select class="form-select" id="parent_category_id" name="parent_category_id">
                                <option value="">None (Top Level)</option>
                                @foreach($parentCategories as $parent)
                                    <option value="{{ $parent->id }}" {{ (old('parent_category_id', $cat?->parent_category_id ?? '') == $parent->id) ? 'selected' : '' }}>
                                        {{ $parent->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text small">Select a parent if this is a sub-category.</div>
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-medium text-muted small">Tags</label>
                            <div class="border rounded p-3 bg-light" style="max-height: 150px; overflow-y: auto;">
                                @php
                                    $selectedTags = old('tags', isset($category) ? $category->tags->pluck('id')->toArray() : []);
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
                                    <span class="text-muted small italic">No tags found. <a href="{{ route('admin.tags.create') }}">Create one?</a></span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Attributes Mapping -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-bottom-0 pt-4 pb-0">
                        <h6 class="card-title fw-bold mb-0">Applicable Attributes</h6>
                    </div>
                    <div class="card-body p-4">
                        <p class="small text-muted mb-3">Select attributes and specific values that apply to products in this category.</p>
                        <div class="d-flex flex-column gap-3 overflow-auto" style="max-height: 400px;">
                            @php
                                $selectedAttributes = old('attributes', isset($category) ? $category->attributes->pluck('id')->toArray() : []);
                                $selectedValues = old('attribute_values', isset($category) ? $category->attributeValues->pluck('id')->toArray() : []);
                            @endphp
                            @foreach($attributes as $attribute)
                                <div class="attribute-group border rounded p-3 bg-light bg-opacity-50">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input attribute-checkbox" type="checkbox" name="attributes[]" value="{{ $attribute->id }}" id="attr_{{ $attribute->id }}" {{ in_array($attribute->id, $selectedAttributes) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold small" for="attr_{{ $attribute->id }}">
                                            {{ $attribute->name }}
                                        </label>
                                    </div>
                                    <div class="ms-4 value-list {{ in_array($attribute->id, $selectedAttributes) ? '' : 'd-none' }}" id="values_for_{{ $attribute->id }}">
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach($attribute->attributeValues as $val)
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="attribute_values[]" value="{{ $val->id }}" id="val_{{ $val->id }}" {{ in_array($val->id, $selectedValues) ? 'checked' : '' }}>
                                                    <label class="form-check-label small" for="val_{{ $val->id }}">
                                                        {{ $val->value }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                        @if($attribute->attributeValues->isEmpty())
                                            <span class="text-muted small italic">No values defined for this attribute.</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                            @if($attributes->isEmpty())
                                <span class="text-muted small italic">No attributes found. <a href="{{ route('admin.attributes.create') }}">Create one?</a></span>
                            @endif
                        </div>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const attrCheckboxes = document.querySelectorAll('.attribute-checkbox');
                        attrCheckboxes.forEach(cb => {
                            cb.addEventListener('change', function() {
                                const valueList = document.getElementById('values_for_' + this.value);
                                if (this.checked) {
                                    valueList.classList.remove('d-none');
                                } else {
                                    valueList.classList.add('d-none');
                                    // Uncheck children when parent is unchecked
                                    valueList.querySelectorAll('input[type="checkbox"]').forEach(childCb => childCb.checked = false);
                                }
                            });
                        });
                    });
                </script>

                <!-- Media -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-bottom-0 pt-4 pb-0">
                        <h6 class="card-title fw-bold mb-0">Category Image</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="border rounded bg-light bg-opacity-50 p-3 text-center">
                            <div class="img-preview-container mb-3 border bg-white rounded d-flex align-items-center justify-content-center mx-auto" style="width: 150px; height: 150px; overflow: hidden;">
                                @if($cat?->image_url)
                                    <img id="catImgPreview" src="{{ asset('storage/' . $cat->image_url) }}" class="img-fluid" style="max-height: 100%;">
                                @else
                                    <i id="catImgPlaceholder" class="bi bi-image text-muted fs-1"></i>
                                    <img id="catImgPreview" src="" class="img-fluid d-none" style="max-height: 100%;">
                                @endif
                            </div>
                            <input type="file" class="form-control form-control-sm" id="image" name="image" accept="image/*">
                            <div class="form-text small mt-2 text-muted text-start">Max size 2MB. Recommended 400x400px.</div>
                        </div>
                    </div>
                </div>

                <script>
                    document.getElementById('image').addEventListener('change', function(e) {
                        const preview = document.getElementById('catImgPreview');
                        const placeholder = document.getElementById('catImgPlaceholder');
                        const file = e.target.files[0];
                        
                        if (file) {
                            const reader = new FileReader();
                            reader.onload = function(event) {
                                preview.src = event.target.result;
                                preview.classList.remove('d-none');
                                if (placeholder) placeholder.classList.add('d-none');
                            }
                            reader.readAsDataURL(file);
                        }
                    });
                </script>
            </div>
        </div>
    </form>
</x-layouts.backend>
