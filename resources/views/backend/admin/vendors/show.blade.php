<x-layouts.backend title="Review Vendor Application">
    <div class="container-fluid py-4">
        <div class="mb-4">
            <a href="{{ route('admin.vendors.pending') }}" class="text-decoration-none text-muted">
                <i class="bi bi-arrow-left me-1"></i> Back to Pending Applications
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert">
                <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert">
                <h6 class="alert-heading fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i> Please correct the following:</h6>
                <ul class="mb-0 small">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row g-4">
            <!-- Vendor Details -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">Business Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="small text-muted d-block">Full Name</label>
                                <p class="fw-semibold">{{ $vendor->name }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted d-block">Email Address</label>
                                <p class="fw-semibold">{{ $vendor->email }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted d-block">Business Type</label>
                                <p class="fw-semibold">{{ $vendor->business_type }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted d-block">PAN Number</label>
                                <p class="fw-semibold">{{ $vendor->pan_number }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted d-block">GST Number</label>
                                <p class="fw-semibold">{{ $vendor->gst_number ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">KYC Documents</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            @foreach($vendor->documents as $doc)
                                <div class="col-md-6">
                                    <div class="border rounded p-3">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h6 class="mb-0 text-capitalize">{{ str_replace('_', ' ', $doc->document_type) }}</h6>
                                            <span class="badge bg-warning-subtle text-warning">Pending</span>
                                        </div>
                                        @if(Str::endsWith($doc->file_path, '.pdf'))
                                            <div class="bg-light p-4 text-center rounded mb-3">
                                                <i class="bi bi-file-pdf display-6 text-danger"></i>
                                                <p class="mt-2 text-muted small">PDF Document</p>
                                            </div>
                                        @else
                                            <img src="{{ asset('storage/' . $doc->file_path) }}" class="img-fluid rounded border mb-3" style="max-height: 200px; width: 100%; object-fit: cover;">
                                        @endif
                                        <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="btn btn-sm btn-outline-secondary w-100">
                                            <i class="bi bi-eye me-1"></i> View Full Document
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">Bank Account Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="small text-muted d-block">Account Holder</label>
                                <p class="fw-semibold">{{ optional($vendor->bankAccount)->account_holder_name }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted d-block">Account Number</label>
                                <p class="fw-semibold">{{ optional($vendor->bankAccount)->account_number }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted d-block">IFSC Code</label>
                                <p class="fw-semibold">{{ optional($vendor->bankAccount)->ifsc_code }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted d-block">UPI ID</label>
                                <p class="fw-semibold">{{ optional($vendor->bankAccount)->upi_id ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">Store Setup</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="small text-muted d-block">Store Name</label>
                                <p class="fw-semibold">{{ optional($vendor->store)->name }}</p>
                            </div>
                            <div class="col-md-12">
                                <label class="small text-muted d-block">Description</label>
                                <p class="fw-semibold">{{ optional($vendor->store)->description }}</p>
                            </div>
                            <div class="col-md-12">
                                <label class="small text-muted d-block">Pickup Address</label>
                                <p class="fw-semibold">
                                    {{ optional($vendor->store)->pickup_address }},<br>
                                    {{ optional($vendor->store)->city }}, {{ optional($vendor->store)->state }} - {{ optional($vendor->store)->zip }}<br>
                                    {{ optional($vendor->store)->country }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Sidebar -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm sticky-top" style="top: 2rem;">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">Decision</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <p class="text-muted small mb-4">Carefully review all documents and information before making a decision.</p>
                            
                            <div class="d-grid gap-3">
                                <form action="{{ route('admin.vendors.approve', $vendor->id) }}" method="POST" id="approvalForm">
                                    @csrf
                                    <button type="submit" class="btn btn-success w-100 py-3 fw-bold rounded-3 shadow-sm border-0" onclick="return confirm('Are you sure you want to APPROVE this vendor?')">
                                        <i class="bi bi-check-circle me-2"></i> Approve Application
                                    </button>
                                </form>
                                
                                <div class="text-center my-2">
                                    <div class="border-top w-100"></div>
                                    <span class="bg-white px-2 small text-muted text-uppercase tracking-wider" style="position: relative; top: -11px;">OR</span>
                                </div>
                                
                                <div class="p-3 border border-danger-subtle rounded-3 bg-danger-subtle bg-opacity-10">
                                    <h6 class="fw-bold mb-3 text-danger"><i class="bi bi-x-circle me-1"></i> Reject Application</h6>
                                    <form action="{{ route('admin.vendors.reject', $vendor->id) }}" method="POST" id="rejectionForm">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-danger">Reason for Rejection *</label>
                                            <textarea name="reason" class="form-control border-danger border-opacity-25" rows="4" placeholder="Explain why the application is being rejected..." required>{{ old('reason') }}</textarea>
                                        </div>
                                        <button type="submit" class="btn btn-danger w-100 py-2 fw-bold" onclick="return confirm('Are you sure you want to REJECT this application? This action cannot be undone.')">
                                            Reject & Notify Vendor
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.backend>
