<x-layouts.backend title="Customer Inquiries">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0 fw-bold">Customer Inquiries</h4>
            </div>

            <!-- Filters -->
            <form action="{{ route('admin.inquiries.index') }}" method="GET" class="row g-3 mb-4 align-items-end bg-light p-3 rounded mx-0">
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">Type</label>
                    <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Types</option>
                        <option value="contact" {{ request('type') == 'contact' ? 'selected' : '' }}>Contact Us</option>
                        <option value="customization" {{ request('type') == 'customization' ? 'selected' : '' }}>Customization</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">Status</label>
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>New</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Resolved</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Customer</th>
                            <th>Summary</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inquiries as $inquiry)
                            <tr>
                                <td class="small">{{ $inquiry->created_at->format('M d, Y H:i') }}</td>
                                <td>
                                    @if($inquiry->type == 'customization')
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1">Customization</span>
                                    @else
                                        <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle px-2 py-1">Contact</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $inquiry->name }}</div>
                                    <small class="text-muted">{{ $inquiry->email }}</small>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 300px;">
                                        @if($inquiry->type == 'customization')
                                            <strong>Ref:</strong> {{ is_array($inquiry->jewelry_type) ? implode(', ', $inquiry->jewelry_type) : $inquiry->jewelry_type }}
                                        @else
                                            {{ $inquiry->subject }}
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $statusClass = [
                                            'new' => 'bg-danger',
                                            'pending' => 'bg-warning',
                                            'resolved' => 'bg-success',
                                            'cancelled' => 'bg-secondary'
                                        ][$inquiry->status] ?? 'bg-primary';
                                    @endphp
                                    <span class="badge {{ $statusClass }} px-2 py-1">{{ ucfirst($inquiry->status) }}</span>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group">
                                        <a href="{{ route('admin.inquiries.show', $inquiry->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                                        <form action="{{ route('admin.inquiries.destroy', $inquiry->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger ms-1"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">No inquiries found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $inquiries->links() }}
            </div>
        </div>
    </div>
</x-layouts.backend>
