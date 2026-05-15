<x-layouts.backend title="{{ isset($record) ? 'Edit Return Reason' : 'Add New Return Reason' }}">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="mb-0 fw-bold">{{ isset($record) ? 'Edit' : 'Add New' }} Return Reason</h4>
                    <p class="text-muted small mb-0">Define why products can be returned or replaced.</p>
                </div>
                <a href="{{ route('admin.return-reasons.index') }}" class="btn btn-light border shadow-sm btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Back to List
                </a>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ isset($record) ? route('admin.return-reasons.update', $record->id) : route('admin.return-reasons.store') }}" method="POST">
                        @csrf
                        @if(isset($record))
                            @method('PUT')
                        @endif

                        <div class="mb-4">
                            <label for="title" class="form-label fw-bold small text-muted text-uppercase">Reason Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $record->title ?? '') }}" placeholder="e.g. Defective product" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="type" class="form-label fw-bold small text-muted text-uppercase">Reason Type <span class="text-danger">*</span></label>
                            <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                <option value="return" {{ (old('type', $record->type ?? '') == 'return') ? 'selected' : '' }}>Return Only</option>
                                <option value="replacement" {{ (old('type', $record->type ?? '') == 'replacement') ? 'selected' : '' }}>Replacement Only</option>
                                <option value="both" {{ (old('type', $record->type ?? '') == 'both') ? 'selected' : 'both' }}>Both (Return & Replacement)</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text x-small">Designate if this reason applies to returns, replacements, or both.</div>
                        </div>

                        <div class="mb-4">
                            <div class="form-check form-switch p-0 ms-0">
                                <label class="form-check-label fw-bold small text-muted text-uppercase me-2" for="is_active" id="statusLabel">Status ({{ old('is_active', $record->is_active ?? true) ? 'Active' : 'Inactive' }})</label>
                                <input class="form-check-input ms-0" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $record->is_active ?? true) ? 'checked' : '' }}>
                            </div>
                            <div class="form-text x-small text-muted mt-2">Inactive reasons will not be selectable by customers.</div>
                        </div>

                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const toggle = document.getElementById('is_active');
                                const label = document.getElementById('statusLabel');
                                if (toggle && label) {
                                    toggle.addEventListener('change', function() {
                                        label.textContent = `Status (${this.checked ? 'Active' : 'Inactive'})`;
                                    });
                                }
                            });
                        </script>

                        <hr class="my-4 opacity-50">

                        <div class="d-flex gap-2 justify-content-end">
                            <button type="reset" class="btn btn-light border px-4 shadow-sm">Reset</button>
                            <button type="submit" class="btn btn-primary px-4 shadow-sm">
                                <i class="bi bi-check-lg me-1"></i> {{ isset($record) ? 'Update Reason' : 'Save Reason' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.backend>
