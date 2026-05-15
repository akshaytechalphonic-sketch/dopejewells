<x-layouts.backend title="Customer List Report">
    <div class="container-fluid py-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-success">
                    <i class="bi bi-person-badge-fill me-2"></i> Registered Customers
                </h5>
                <span class="badge bg-success rounded-pill">{{ $customers->count() }} Total</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase fw-bold">
                            <tr>
                                <th class="ps-4">Customer Name</th>
                                <th>Email Address</th>
                                <th>Phone Number</th>
                                <th class="pe-4 text-end">Joined At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customers as $customer)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 38px; height: 38px;">
                                                <i class="bi bi-person h5 mb-0"></i>
                                            </div>
                                            <div class="fw-bold text-dark">{{ $customer->name }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="mailto:{{ $customer->email }}" class="text-decoration-none text-dark">{{ $customer->email }}</a>
                                    </td>
                                    <td>
                                        <span class="text-muted small">{{ $customer->phone ?? 'Not Provided' }}</span>
                                    </td>
                                    <td class="pe-4 text-end">
                                        <div class="small text-dark">{{ $customer->created_at->format('M d, Y') }}</div>
                                        <small class="text-muted">{{ $customer->created_at->diffForHumans() }}</small>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <div class="py-4">
                                            <i class="bi bi-people display-4 text-muted mb-3 d-block"></i>
                                            <h5 class="text-muted">No customers found in the system</h5>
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
