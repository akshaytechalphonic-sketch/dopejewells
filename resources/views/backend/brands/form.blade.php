<x-layouts.backend title="{{ isset($brand) ? 'Edit Brand' : 'Create Brand' }}">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h4 class="mb-1 text-body-emphasis fw-bold">{{ isset($brand) ? 'Edit Brand' : 'Create Brand' }}</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.brands.index') }}" class="text-decoration-none text-muted">Brands</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ isset($brand) ? 'Edit' : 'Create' }}</li>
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
            <span class="text-muted small fw-medium d-none d-md-inline-block">Brand details</span>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.brands.index') }}" class="btn btn-light border px-4 shadow-sm">Cancel</a>
                <button type="submit" form="brandForm" class="btn btn-primary px-4 shadow-sm">
                    <i class="bi bi-floppy me-1"></i> Save Brand
                </button>
            </div>
        </div>
    </div>

    @php $brn = $brand ?? null; @endphp
    <form id="brandForm" action="{{ isset($brand) ? route('admin.brands.update', $brand->id) : route('admin.brands.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($brand))
            @method('PUT')
        @endif
        
        <div class="row g-4 mb-5">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-bottom-0 pt-4 pb-0">
                        <h6 class="card-title fw-bold mb-0">Basic Information</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label for="name" class="form-label fw-medium text-muted small">Brand Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg fs-6" id="name" name="name" value="{{ old('name', $brn?->name ?? '') }}" placeholder="e.g. Apple, Samsung, Nike" required>
                        </div>
                        <div class="mb-4">
                            <label for="logo" class="form-label fw-medium text-muted small">Brand Logo</label>
                            <div class="d-flex align-items-center gap-3 p-3 border rounded bg-light bg-opacity-50">
                                <div class="avatar-preview border rounded d-flex align-items-center justify-content-center bg-white" style="width: 80px; height: 80px; flex-shrink: 0; overflow: hidden;">
                                    @if($brn?->logo_url)
                                        <img id="logoPreview" src="{{ asset('storage/' . $brn->logo_url) }}" alt="Logo" class="img-fluid" style="max-height: 100%;">
                                    @else
                                        <i id="logoIconPlaceholder" class="bi bi-image text-muted fs-3"></i>
                                        <img id="logoPreview" src="" alt="Logo" class="img-fluid d-none" style="max-height: 100%;">
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <input type="file" class="form-control form-control-sm" id="logo" name="logo" accept="image/*">
                                    <div class="form-text x-small mt-1 text-muted">Recommended size: 200x200px. Max 2MB.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    @push('scripts')
    <script>
        document.getElementById('logo').addEventListener('change', function(e) {
            const preview = document.getElementById('logoPreview');
            const placeholder = document.getElementById('logoIconPlaceholder');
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
    <style>
        .x-small { font-size: 0.75rem; }
    </style>
    @endpush
</x-layouts.backend>
