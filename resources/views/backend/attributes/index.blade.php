<x-layouts.backend title="Attributes">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h4 class="mb-1 text-body-emphasis fw-bold">Attributes & Values</h4>
            <p class="text-muted small mb-0">Manage global product attributes (e.g. Size, Color) and their values.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.attributes.create') }}" class="btn btn-primary shadow-sm">
                <i class="bi bi-plus-lg me-2"></i>New Attribute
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
                            <th class="ps-4 text-muted small fw-semibold">Attribute Name</th>
                            <th class="text-muted small fw-semibold">Configured Values</th>
                            <th class="pe-4 text-end text-muted small fw-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attributes as $attribute)
                            <tr>
                                <td class="ps-4 fw-medium text-body">{{ $attribute->name }}</td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach($attribute->attributeValues->take(5) as $val)
                                            <span class="badge bg-light text-dark border fw-normal">{{ $val->value }}</span>
                                        @endforeach
                                        @if($attribute->attributeValues->count() > 5)
                                            <span class="badge bg-light text-muted border fw-normal">+{{ $attribute->attributeValues->count() - 5 }} more</span>
                                        @endif
                                        @if($attribute->attributeValues->isEmpty())
                                            <span class="text-muted small">No values configured</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light border" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bi bi-three-dots"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                            <li><a class="dropdown-item py-2" href="{{ route('admin.attributes.edit', $attribute->id) }}"><i class="bi bi-pencil me-2 text-muted"></i>Edit</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <form action="{{ route('admin.attributes.destroy', $attribute->id) }}" method="POST" onsubmit="return confirm('Delete this attribute and all its values? This may break existing products if in use.');">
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
                                        <i class="bi bi-sliders fs-1 text-muted opacity-50"></i>
                                    </div>
                                    <h6 class="text-body-emphasis">No Attributes Found</h6>
                                    <p class="text-muted small mb-3">You haven't created any global attributes yet.</p>
                                    <a href="{{ route('admin.attributes.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">Create First Attribute</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($attributes->hasPages())
                <div class="card-footer bg-transparent border-top p-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <small class="text-muted">Showing <strong>{{ $attributes->firstItem() ?? 0 }}</strong> to <strong>{{ $attributes->lastItem() ?? 0 }}</strong> of <strong>{{ $attributes->total() }}</strong> attributes</small>
                    {{ $attributes->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.backend>
