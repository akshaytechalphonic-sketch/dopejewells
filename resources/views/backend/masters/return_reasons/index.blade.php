<x-layouts.backend title="Return Reasons">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0 fw-bold">Return Reasons</h4>
            <p class="text-muted small mb-0">Manage reasons for product returns and replacements.</p>
        </div>
        <a href="{{ route('admin.return-reasons.create') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> Add New Reason
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-bottom py-3">
            <form action="{{ route('admin.return-reasons.index') }}" method="GET" class="row g-2">
                <div class="col-md-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Search by title..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-sm btn-light border w-100">Filter</button>
                </div>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light bg-opacity-50">
                    <tr>
                        <th class="ps-4 fw-bold small text-uppercase py-3" style="width: 50px;">ID</th>
                        <th class="fw-bold small text-uppercase py-3">Title</th>
                        <th class="fw-bold small text-uppercase py-3">Type</th>
                        <th class="fw-bold small text-uppercase py-3">Status</th>
                        <th class="text-end pe-4 fw-bold small text-uppercase py-3" style="width: 150px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $record)
                    <tr>
                        <td class="ps-4 small text-muted">#{{ $record->id }}</td>
                        <td>
                            <div class="fw-medium text-dark">{{ $record->title }}</div>
                        </td>
                        <td>
                            @php
                                $badgeClass = match($record->type) {
                                    'return' => 'bg-danger-subtle text-danger',
                                    'replacement' => 'bg-info-subtle text-info',
                                    'both' => 'bg-primary-subtle text-primary',
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }} small border-0 px-2 py-1">
                                {{ ucfirst($record->type) }}
                            </span>
                        </td>
                        <td>
                            @if($record->is_active)
                                <span class="badge bg-success-subtle text-success small border-0 px-2 py-1">Active</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary small border-0 px-2 py-1">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.return-reasons.edit', $record->id) }}" class="btn btn-sm btn-light border px-2 py-1 shadow-xs" title="Edit">
                                    <i class="bi bi-pencil-square text-primary"></i>
                                </a>
                                <form action="{{ route('admin.return-reasons.destroy', $record->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this reason?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border px-2 py-1 shadow-xs" title="Delete">
                                        <i class="bi bi-trash text-danger"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="text-muted">No return reasons found.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($records->hasPages())
        <div class="card-footer bg-transparent border-top py-3 px-4">
            {{ $records->links() }}
        </div>
        @endif
    </div>
</x-layouts.backend>
