<x-layouts.backend title="{{ isset($tag) ? 'Edit Tag' : 'Create Tag' }}">
    
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h4 class="mb-1 text-body-emphasis fw-bold">{{ isset($tag) ? 'Edit Tag' : 'Create Tag' }}</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.tags.index') }}" class="text-decoration-none text-muted">Tags</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ isset($tag) ? 'Edit' : 'Create' }}</li>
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
            <span class="text-muted small fw-medium d-none d-md-inline-block">Tag details</span>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.tags.index') }}" class="btn btn-light border px-4 shadow-sm">Cancel</a>
                <button type="submit" form="tagForm" class="btn btn-primary px-4 shadow-sm">
                    <i class="bi bi-floppy me-1"></i> Save Tag
                </button>
            </div>
        </div>
    </div>

    <form id="tagForm" action="{{ isset($tag) ? route('admin.tags.update', $tag->id) : route('admin.tags.store') }}" method="POST">
        @csrf
        @if(isset($tag))
            @method('PUT')
        @endif
        
        <div class="row g-4 mb-5 justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-bottom-0 pt-4 pb-0">
                        <h6 class="card-title fw-bold mb-0">Basic Information</h6>
                    </div>
                    @php $tg = $tag ?? null; @endphp
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label for="name" class="form-label fw-medium text-muted small">Tag Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg fs-6" id="name" name="name" value="{{ old('name', $tg?->name ?? '') }}" placeholder="e.g. Featured, Best Selling" required>
                        </div>
                        <div class="mb-3">
                            <label for="slug" class="form-label fw-medium text-muted small">Slug (Optional)</label>
                            <input type="text" class="form-control" id="slug" name="slug" value="{{ old('slug', $tg?->slug ?? '') }}" placeholder="e.g. featured (auto-generated if empty)">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</x-layouts.backend>
