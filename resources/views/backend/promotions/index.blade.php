<x-layouts.backend title="Promotions">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h4 class="mb-1 text-body-emphasis fw-bold">Promotions & Discounts</h4>
            <p class="text-muted small mb-0">Manage discount codes, campaigns, and dynamic rules.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.promotions.create') }}" class="btn btn-primary shadow-sm">
                <i class="bi bi-plus-lg me-2"></i>New Promotion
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
                            <th class="ps-4 text-muted small fw-semibold">Campaign / Code</th>
                            <th class="text-muted small fw-semibold">Discount</th>
                            <th class="text-muted small fw-semibold">Dates</th>
                            <th class="text-muted small fw-semibold">Status</th>
                            <th class="pe-4 text-end text-muted small fw-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($promotions as $promo)
                            <tr>
                                <td class="ps-4">
                                    <h6 class="mb-1 fw-semibold text-body">{{ $promo->name }}</h6>
                                    <span class="badge bg-light text-dark border font-monospace">{{ $promo->code }}</span>
                                </td>
                                <td>
                                    <span class="fw-medium">
                                        @if($promo->discount_type == 'percentage')
                                            {{ $promo->discount_value }}% Off
                                        @elseif($promo->discount_type == 'fixed')
                                            ${{ number_format($promo->discount_value, 2) }} Off
                                        @else
                                            Dynamic Rules
                                        @endif
                                    </span>
                                    <div class="small text-muted mt-1">
                                        {{ $promo->rules_count }} rules, {{ $promo->categories_count }} cats, {{ $promo->products_count }} prods
                                    </div>
                                </td>
                                <td>
                                    <div class="small">
                                        <div><i class="bi bi-calendar-event me-1 text-muted"></i> {{ $promo->valid_from ? $promo->valid_from->format('M d, Y H:i') : 'Always' }}</div>
                                        <div><i class="bi bi-calendar-x me-1 text-muted"></i> {{ $promo->valid_until ? $promo->valid_until->format('M d, Y H:i') : 'Never' }}</div>
                                    </div>
                                </td>
                                <td>
                                    @if($promo->is_active)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Active</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill">Inactive</span>
                                    @endif
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light border" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bi bi-three-dots"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                            <li><a class="dropdown-item py-2" href="{{ route('admin.promotions.edit', $promo->id) }}"><i class="bi bi-pencil me-2 text-muted"></i>Edit</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <form action="{{ route('admin.promotions.destroy', $promo->id) }}" method="POST" onsubmit="return confirm('Delete this promotion?');">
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
                                        <i class="bi bi-tags fs-1 text-muted opacity-50"></i>
                                    </div>
                                    <h6 class="text-body-emphasis">No Promotions Found</h6>
                                    <p class="text-muted small mb-3">You haven't created any campaigns or discount codes yet.</p>
                                    <a href="{{ route('admin.promotions.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">Create First Promotion</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($promotions->hasPages())
                <div class="card-footer bg-transparent border-top p-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <small class="text-muted">Showing <strong>{{ $promotions->firstItem() ?? 0 }}</strong> to <strong>{{ $promotions->lastItem() ?? 0 }}</strong> of <strong>{{ $promotions->total() }}</strong> promotions</small>
                    {{ $promotions->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.backend>
