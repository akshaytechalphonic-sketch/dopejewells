<x-layouts.backend title="Developer Settings">
    
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h4 class="mb-1 text-body-emphasis fw-bold">Developer Settings</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Developer Settings</li>
                </ol>
            </nav>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        <!-- Cache Management -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4 text-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                        <i class="bi bi-lightning-charge fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Clear Cache</h5>
                    <p class="text-muted small mb-4">Clears all application, config, route, and view caches.</p>
                    <form action="{{ route('admin.developer.clearCache') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                            <i class="bi bi-trash me-2"></i> Clear Cache
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Storage Link -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4 text-center">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                        <i class="bi bi-link-45deg fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Storage Link</h5>
                    <p class="text-muted small mb-4">Creates the symbolic link from public/storage to storage/app/public.</p>
                    <form action="{{ route('admin.developer.storageLink') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success w-100 py-2 fw-semibold text-white">
                            <i class="bi bi-link-45deg me-2"></i> Run Storage Link
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Truncate Tables -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4 text-center">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                        <i class="bi bi-database-x fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Truncate Data</h5>
                    <p class="text-muted small mb-4">Wipe all Products, Categories, Tags, and related pivot data.</p>
                    <button type="button" class="btn btn-danger w-100 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#truncateModal">
                        <i class="bi bi-exclamation-octagon me-2"></i> Truncate Tables
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Truncate Warning Modal -->
    <div class="modal fade" id="truncateModal" tabindex="-1" aria-labelledby="truncateModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-danger text-white border-bottom-0">
                    <h5 class="modal-title fw-bold" id="truncateModalLabel">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> Critical Warning
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <p class="mb-4">This action will <strong>permanently delete all records</strong> from the following tables:</p>
                    <ul class="list-group list-group-flush text-start mb-4 small">
                        <li class="list-group-item bg-transparent">Products & Variants</li>
                        <li class="list-group-item bg-transparent">Categories</li>
                        <li class="list-group-item bg-transparent">Tags</li>
                        <li class="list-group-item bg-transparent">All related Pivot tables</li>
                    </ul>
                    <p class="text-danger fw-bold mb-0">Are you absolutely sure you want to proceed?</p>
                </div>
                <div class="modal-footer border-top-0 p-4 pt-0">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                    <form action="{{ route('admin.developer.truncateTables') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger px-4 shadow-sm">Yes, Truncate Everything</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</x-layouts.backend>
