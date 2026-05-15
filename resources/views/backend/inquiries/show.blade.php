<x-layouts.backend title="Inquiry Details">
    <div class="row g-4">
        <!-- Main Inquiry Content -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                        <h5 class="mb-0 fw-bold">Inquiry Message</h5>
                        <div class="d-flex gap-2">
                            <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle px-2 py-1">{{ ucfirst($inquiry->type) }}</span>
                            <span class="badge {{ $inquiry->status == 'new' ? 'bg-danger' : 'bg-success' }} px-2 py-1">{{ ucfirst($inquiry->status) }}</span>
                        </div>
                    </div>
                    
                    <div class="bg-light p-4 rounded mb-4">
                        <p class="mb-0 fs-6 lh-lg text-body-secondary">{{ $inquiry->message }}</p>
                    </div>

                    @if($inquiry->type == 'customization')
                        <h6 class="fw-bold mb-3">Customization Requirements</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <tr>
                                    <th width="30%" class="bg-light px-3 py-2">Jewelry Type</th>
                                    <td class="px-3 py-2">{{ is_array($inquiry->jewelry_type) ? implode(', ', $inquiry->jewelry_type) : $inquiry->jewelry_type }}</td>
                                </tr>
                                <tr>
                                    <th class="bg-light px-3 py-2">Stone Type</th>
                                    <td class="px-3 py-2">{{ is_array($inquiry->stone_type) ? implode(', ', $inquiry->stone_type) : $inquiry->stone_type }}</td>
                                </tr>
                                <tr>
                                    <th class="bg-light px-3 py-2">Budget Range</th>
                                    <td class="px-3 py-2 text-primary fw-bold">{{ $inquiry->budget }}</td>
                                </tr>
                                <tr>
                                    <th class="bg-light px-3 py-2">Metal Type</th>
                                    <td class="px-3 py-2">{{ $inquiry->metal_type }}</td>
                                </tr>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            @if($inquiry->attachments && count($inquiry->attachments) > 0)
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3">Reference Images</h6>
                        <div class="row g-3">
                            @foreach($inquiry->attachments as $file)
                                <div class="col-md-4">
                                    <div class="card h-100 border-light overflow-hidden">
                                        <a href="{{ asset('storage/' . $file) }}" target="_blank">
                                            <img src="{{ asset('storage/' . $file) }}" class="card-img-top" style="height: 180px; object-fit: cover;">
                                        </a>
                                        <div class="card-footer bg-white border-0 text-center">
                                            <a href="{{ asset('storage/' . $file) }}" download class="btn btn-sm btn-link text-primary text-decoration-none">
                                                <i class="bi bi-download me-1"></i>Download
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar Actions & Customer Info -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-4">Update Status</h6>
                    <form action="{{ route('admin.inquiries.status.update', $inquiry->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <select name="status" class="form-select border-primary-subtle" onchange="this.form.submit()">
                                <option value="new" {{ $inquiry->status == 'new' ? 'selected' : '' }}>New</option>
                                <option value="pending" {{ $inquiry->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="resolved" {{ $inquiry->status == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                <option value="cancelled" {{ $inquiry->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <p class="small text-muted mb-0"><i class="bi bi-info-circle me-1"></i>Updating status helps track conversation history.</p>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-4">Customer Details</h6>
                    <div class="mb-4">
                        <label class="text-muted small fw-bold text-uppercase d-block mb-1">Full Name</label>
                        <p class="fw-bold mb-0 text-body-emphasis fs-5">{{ $inquiry->name }}</p>
                    </div>
                    <div class="mb-4">
                        <label class="text-muted small fw-bold text-uppercase d-block mb-1">Email Address</label>
                        <p class="mb-0"><a href="mailto:{{ $inquiry->email }}" class="text-primary text-decoration-none fw-medium"><i class="bi bi-envelope me-2"></i>{{ $inquiry->email }}</a></p>
                    </div>
                    <div class="mb-4">
                        <label class="text-muted small fw-bold text-uppercase d-block mb-1">Phone Number</label>
                        <p class="mb-0 text-body-emphasis fw-medium">
                            <i class="bi bi-phone me-2"></i>{{ $inquiry->phone }}
                        </p>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $inquiry->phone) }}" target="_blank" class="btn btn-sm btn-outline-success mt-2 w-100">
                            <i class="bi bi-whatsapp me-2"></i>WhatsApp Chat
                        </a>
                    </div>
                    <div class="border-top pt-3">
                        <label class="text-muted small fw-bold text-uppercase d-block mb-1">Submission Date</label>
                        <p class="mb-0 small text-muted">{{ $inquiry->created_at->format('l, F d, Y @ H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.backend>
