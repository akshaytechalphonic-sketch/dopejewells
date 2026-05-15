<x-layouts.backend title="Categories">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h4 class="mb-1 text-body-emphasis fw-bold">Categories</h4>
            <p class="text-muted small mb-0">Manage product classification and hierarchy.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary shadow-sm">
                <i class="bi bi-plus-lg me-2"></i>New Category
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
                            <th class="ps-4 text-muted small fw-semibold">Category Name</th>
                            <th class="text-muted small fw-semibold">Slug</th>
                            <th class="text-muted small fw-semibold">Parent Category</th>
                            <th class="text-muted small fw-semibold">Products</th>
                            <th class="pe-4 text-end text-muted small fw-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded p-2 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                            @if($category->image_url)
                                                <img src="{{ asset('storage/' . $category->image_url) }}" alt="{{ $category->name }}" class="img-fluid rounded" style="max-height: 100%;">
                                            @else
                                                <i class="bi bi-folder text-muted fs-4"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <h6 class="mb-1 fw-semibold text-body">{{ $category->name }}</h6>
                                            <small class="text-muted text-truncate d-block mb-1" style="max-width: 250px;">{{ $category->description ?? 'No description' }}</small>
                                            @if($category->tags && $category->tags->count() > 0)
                                                <div class="d-flex flex-wrap gap-1 mt-1">
                                                    @foreach($category->tags as $tag)
                                                        <span class="badge bg-secondary-subtle text-secondary rounded-1" style="font-size: 0.65rem;">{{ $tag->name }}</span>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge bg-secondary-subtle text-secondary fw-medium rounded-pill border">{{ $category->slug }}</span></td>
                                <td>
                                    @if($category->parent)
                                        <span class="badge bg-info-subtle text-info fw-medium rounded-pill border">{{ $category->parent->name }}</span>
                                    @else
                                        <span class="text-muted small">None (Top Level)</span>
                                    @endif
                                </td>
                                <td><span class="fw-medium">{{ $category->products_count ?? 0 }}</span></td>
                                <td class="pe-4 text-end">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light border" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bi bi-three-dots"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                            <li><a class="dropdown-item py-2" href="{{ route('admin.categories.edit', $category->id) }}"><i class="bi bi-pencil me-2 text-muted"></i>Edit</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this category?');">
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
                                <td colspan="5" class="text-center py-5">
                                    <div class="mb-3">
                                        <i class="bi bi-folder-x fs-1 text-muted opacity-50"></i>
                                    </div>
                                    <h6 class="text-body-emphasis">No Categories Found</h6>
                                    <p class="text-muted small mb-3">You haven't created any product categories yet.</p>
                                    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">Create First Category</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($categories->hasPages())
                <div class="card-footer bg-transparent border-top p-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <small class="text-muted">Showing <strong>{{ $categories->firstItem() ?? 0 }}</strong> to <strong>{{ $categories->lastItem() ?? 0 }}</strong> of <strong>{{ $categories->total() }}</strong> categories</small>
                    {{ $categories->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.backend>
