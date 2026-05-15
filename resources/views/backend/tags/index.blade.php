<x-layouts.backend title="Manage Tags">
    
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h4 class="mb-1 text-body-emphasis fw-bold">Tags</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tags</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.tags.create') }}" class="btn btn-primary d-flex align-items-center gap-2 shadow-sm">
                <i class="bi bi-plus-lg"></i> Add New Tag
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover table-nowrap mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="fw-semibold text-muted small text-uppercase">ID</th>
                        <th scope="col" class="fw-semibold text-muted small text-uppercase">Name</th>
                        <th scope="col" class="fw-semibold text-muted small text-uppercase">Slug</th>
                        <th scope="col" class="fw-semibold text-muted small text-uppercase">Categories Count</th>
                        <th scope="col" class="fw-semibold text-muted small text-uppercase">Products Count</th>
                        <th scope="col" class="fw-semibold text-muted small text-uppercase text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tags as $tag)
                    <tr>
                        <td class="text-muted">#{{ $tag->id }}</td>
                        <td class="fw-semibold">{{ $tag->name }}</td>
                        <td class="text-muted">{{ $tag->slug }}</td>
                        <td><span class="badge text-bg-light border text-secondary">{{ $tag->categories_count }}</span></td>
                        <td><span class="badge text-bg-light border text-secondary">{{ $tag->products_count }}</span></td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.tags.edit', $tag->id) }}" class="btn btn-light border text-body" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.tags.destroy', $tag->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this tag?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-light border text-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-tags fs-1 d-block mb-3"></i>
                            No tags found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($tags->hasPages())
        <div class="card-footer bg-white border-top py-3 d-flex align-items-center justify-content-between flex-wrap gap-3">
            <nav aria-label="Page navigation">
                {{ $tags->links('pagination::bootstrap-5') }}
            </nav>
        </div>
        @endif
    </div>
</x-layouts.backend>
