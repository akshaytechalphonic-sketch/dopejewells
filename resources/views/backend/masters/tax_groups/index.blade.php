<x-layouts.backend title="Tax Groups">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h4 class="mb-1 text-body-emphasis fw-bold">Tax Groups</h4>
            <p class="text-muted small mb-0">Manage Tax Groups (GST Standard, etc).</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.tax-groups.create') }}" class="btn btn-primary shadow-sm"><i class="bi bi-plus-lg me-2"></i>New Entry</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show" role="alert"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom p-3">
            <form action="{{ route('admin.tax-groups.index') }}" method="GET" class="d-flex gap-2" style="max-width: 300px;">
                <input type="text" name="search" class="form-control form-control-sm form-control-search" placeholder="Search..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-sm btn-dark">Search</button>
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-muted small fw-semibold">Group Name</th>
                            <th class="text-muted small fw-semibold">CGST (%)</th>
                            <th class="text-muted small fw-semibold">SGST (%)</th>
                            <th class="text-muted small fw-semibold">IGST (%)</th>
                            <th class="text-muted small fw-semibold">Status</th>
                            <th class="pe-4 text-end text-muted small fw-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($records as $record)
                            <tr>
                                <td class="fw-medium text-body">{{ $record->name ?? '-' }}</td>
                                <td class="fw-medium text-body">{{ $record->cgst ?? '-' }}</td>
                                <td class="fw-medium text-body">{{ $record->sgst ?? '-' }}</td>
                                <td class="fw-medium text-body">{{ $record->igst ?? '-' }}</td>
                                <td>
                                    @if($record->is_active)
                                        <span class="badge bg-success-subtle text-success rounded-pill px-2">Active</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger rounded-pill px-2">Inactive</span>
                                    @endif
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light border" type="button" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                            <li><a class="dropdown-item py-2" href="{{ route('admin.tax-groups.edit', $record->id) }}"><i class="bi bi-pencil me-2 text-muted"></i>Edit</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <form action="{{ route('admin.tax-groups.destroy', $record->id) }}" method="POST" onsubmit="return confirm('Delete this record?');">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="dropdown-item py-2 text-danger"><i class="bi bi-trash me-2"></i>Delete</button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="10" class="text-center py-5"><h6 class="text-body-emphasis">No Data Found</h6></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($records->hasPages())
                <div class="card-footer bg-transparent border-top p-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <small class="text-muted">Simple Pagination (Optimized for Millions of Rows)</small>
                    {{ $records->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.backend>