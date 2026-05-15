<x-layouts.backend title="Brands">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h4 class="mb-1 text-body-emphasis fw-bold">Brands</h4>
            <p class="text-muted small mb-0">Manage product brands and logos.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.brands.create') }}" class="btn btn-primary shadow-sm">
                <i class="bi bi-plus-lg me-2"></i>New Brand
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 text-muted small fw-semibold">Brand Name</th>
                            <th class="text-muted small fw-semibold">Products</th>
                            <th class="pe-4 text-end text-muted small fw-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($brands as $brand)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded p-2 me-3 d-flex align-items-center justify-content-center border" style="width: 48px; height: 48px;">
                                            @if($brand->logo_url)
                                                <img src="{{ $brand->logo_url }}" alt="{{ $brand->name }}" class="img-fluid rounded" style="max-height: 100%;">
                                            @else
                                                <i class="bi bi-tag text-muted fs-4"></i>
                                            @endif
                                        </div>
                                        <h6 class="mb-0 fw-semibold text-body">{{ $brand->name }}</h6>
                                    </div>
                                </td>
                                <td><span class="badge bg-secondary-subtle text-secondary fw-medium rounded-pill border">{{ $brand->products_count ?? 0 }} Products</span></td>
                                <td class="pe-4 text-end">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light border" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bi bi-three-dots"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                            <li><a class="dropdown-item py-2" href="{{ route('admin.brands.edit', $brand->id) }}"><i class="bi bi-pencil me-2 text-muted"></i>Edit</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <form action="{{ route('admin.brands.destroy', $brand->id) }}" method="POST" onsubmit="return confirm('Delete this brand?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item py-2 text-danger"><i class="bi bi-trash me-2"></i>Delete</button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-5">
                                    <div class="mb-3">
                                        <i class="bi bi-tags fs-1 text-muted opacity-50"></i>
                                    </div>
                                    <h6 class="text-body-emphasis">No Brands Found</h6>
                                    <p class="text-muted small mb-3">You haven't created any brands yet.</p>
                                    <a href="{{ route('admin.brands.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">Create First Brand</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($brands->hasPages())
                <div class="card-footer bg-transparent border-top p-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <small class="text-muted">Showing <strong>{{ $brands->firstItem() ?? 0 }}</strong> to <strong>{{ $brands->lastItem() ?? 0 }}</strong> of <strong>{{ $brands->total() }}</strong> brands</small>
                    {{ $brands->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.backend>
