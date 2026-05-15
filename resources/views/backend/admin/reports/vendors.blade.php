<x-layouts.backend title="Vendor List Report">
    <div class="container-fluid py-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-primary">
                    <i class="bi bi-people-fill me-2"></i> All Registered Vendors
                </h5>
                <span class="badge bg-primary rounded-pill">{{ $vendors->count() }} Total</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase fw-bold">
                            <tr>
                                <th class="ps-4">Vendor / Store</th>
                                <th>Contact Details</th>
                                <th>Business Type</th>
                                <th>Status</th>
                                <th class="pe-4 text-end">Joined At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($vendors as $vendor)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 38px; height: 38px;">
                                                {{ substr($vendor->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark">{{ $vendor->name }}</div>
                                                <small class="text-primary fw-medium">{{ $vendor->store->name ?? 'N/A' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small text-dark">{{ $vendor->email }}</div>
                                        <div class="small text-muted">{{ $vendor->phone }}</div>
                                    </td>
                                    <td>
                                        <span class="text-dark small">{{ $vendor->business_type ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        @php
                                            $statusClass = match($vendor->status) {
                                                'active' => 'bg-success',
                                                'pending_approval' => 'bg-warning text-dark',
                                                'rejected' => 'bg-danger',
                                                default => 'bg-secondary'
                                            };
                                        @endphp
                                        <span class="badge {{ $statusClass }} px-3 rounded-pill fw-medium">
                                            {{ str_replace('_', ' ', ucfirst($vendor->status)) }}
                                        </span>
                                    </td>
                                    <td class="pe-4 text-end">
                                        <div class="small text-dark">{{ $vendor->created_at->format('M d, Y') }}</div>
                                        <small class="text-muted">{{ $vendor->created_at->diffForHumans() }}</small>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="py-4">
                                            <i class="bi bi-person-exclamation display-4 text-muted mb-3 d-block"></i>
                                            <h5 class="text-muted">No vendors found in the system</h5>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-layouts.backend>
