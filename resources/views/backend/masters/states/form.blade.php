<x-layouts.backend title="{{ isset($record) ? 'Edit States' : 'Create States' }}">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h4 class="mb-1 text-body-emphasis fw-bold">{{ isset($record) ? "Edit " : "Create " }} States</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.states.index') }}" class="text-decoration-none text-muted">States</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ isset($record) ? "Edit" : "Create" }}</li>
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
                <a href="{{ route('admin.states.index') }}" class="btn btn-light border px-4 shadow-sm">Cancel</a>
                <button type="submit" form="masterForm" class="btn btn-primary px-4 shadow-sm">
                    <i class="bi bi-floppy me-1"></i> Save Changes
                </button>
            </div>
        </div>
    </div>

    <form id="masterForm" action="{{ isset($record) ? route('admin.states.update', $record->id) : route('admin.states.store') }}" method="POST">
        @csrf
        @if(isset($record)) @method("PUT") @endif

        <div class="row g-4 mb-5">
            <!-- Main Content Area -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-bottom-0 pt-4 pb-0">
                        <h6 class="card-title fw-bold mb-0">Basic Information</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-medium text-muted small">Country <span class="text-danger">*</span></label>
                            <select name="country_id" class="form-select" required>
                                <option value="" disabled selected>Select Country</option>
                                @foreach($countries as $opt)
                                    <option value="{{ $opt->id }}" @selected(old("country_id", $record->country_id ?? "") == $opt->id)>{{ $opt->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium text-muted small">State Name <span class="text-danger">*</span></label>
                            <input type="text" name="name"  class="form-control" value="{{ old('name', $record->name ?? '') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium text-muted small">State Code </label>
                            <input type="text" name="code"  class="form-control" value="{{ old('code', $record->code ?? '') }}" >
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium text-muted small">GST State Code </label>
                            <input type="text" name="gst_code"  class="form-control" value="{{ old('gst_code', $record->gst_code ?? '') }}" >
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Info Area -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-bottom-0 pt-4 pb-0">
                        <h6 class="card-title fw-bold mb-0">Settings</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-medium text-muted small">Status</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1" @checked(old('is_active', $record->is_active ?? true))>
                                <label class="form-check-label ms-2 cursor-pointer small" for="isActive">Active / Enable</label>
                            </div>
                            <div class="form-text x-small text-muted mt-2">Turning this off will hide the record from storefront menus and dependent lists.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</x-layouts.backend>