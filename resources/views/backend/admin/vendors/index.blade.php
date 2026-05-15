<x-layouts.backend title="Pending Vendor Applications">
    <div class="container-fluid py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert">
                <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Pending Vendor Applications</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Business Type</th>
                                <th>Submitted At</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($vendors as $vendor)
                                <tr>
                                    <td>
                                        <div class="fw-bold">{{ $vendor->name }}</div>
                                        <small class="text-muted">{{ $vendor->phone }}</small>
                                    </td>
                                    <td>{{ $vendor->email }}</td>
                                    <td>
                                        <span class="badge bg-info-subtle text-info border border-info-subtle">
                                            {{ $vendor->business_type ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td>{{ $vendor->onboarding_completed_at ? $vendor->onboarding_completed_at->diffForHumans() : 'N/A' }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.vendors.review', $vendor->id) }}" class="btn btn-primary btn-sm rounded-pill px-3">
                                            Review Application
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <i class="bi bi-inbox display-4 text-muted d-block mb-3"></i>
                                        <p class="text-muted">No pending applications found.</p>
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
