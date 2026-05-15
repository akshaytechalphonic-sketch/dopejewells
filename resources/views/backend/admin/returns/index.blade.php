<x-layouts.backend title="Return Requests">
    <div class="container-fluid py-4">
        <div class="row align-items-center mb-4">
            <div class="col">
                <h2 class="fw-bold mb-1">Return Requests</h2>
                <p class="text-muted mb-0">Manage customer returns and refund requests ({{ $returns->total() }} total)</p>
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-primary border-2 rounded-pill px-4 fw-semibold" type="button"
                    data-bs-toggle="collapse" data-bs-target="#filterCollapse">
                    <i class="bi bi-funnel me-2"></i> Filters
                </button>
            </div>
        </div>

        <!-- Advanced Filters -->
        <div class="collapse {{ request()->anyFilled(['order_number', 'status', 'date_from', 'date_to']) ? 'show' : '' }} mb-4"
            id="filterCollapse">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <form action="{{ route('admin.returns.index') }}" method="GET" id="filterForm">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-uppercase text-muted">Order #</label>
                                <input type="text" name="order_number" class="form-control rounded-3"
                                    placeholder="Search Order Number..." value="{{ request('order_number') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-uppercase text-muted">Status</label>
                                <select name="status" class="form-select rounded-3">
                                    <option value="">All Statuses</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                    <option value="received" {{ request('status') == 'received' ? 'selected' : '' }}>Received</option>
                                    <option value="refunded" {{ request('status') == 'refunded' ? 'selected' : '' }}>Refunded</option>
                                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-muted text-uppercase">Date From</label>
                                <input type="date" name="date_from" class="form-control rounded-3" value="{{ request('date_from') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-muted text-uppercase">Date To</label>
                                <input type="date" name="date_to" class="form-control rounded-3" value="{{ request('date_to') }}">
                            </div>
                            <div class="col-12 text-end">
                                <a href="{{ route('admin.returns.index') }}" class="btn btn-light rounded-3 px-4 me-2">Reset</a>
                                <button type="submit" class="btn btn-primary rounded-3 px-5 fw-semibold">Apply Filters</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Data Table -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="returnsTable">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3">ID / Date</th>
                                <th class="py-3">Order Info</th>
                                <th class="py-3">Customer</th>
                                <th class="py-3">Product</th>
                                <th class="py-3">Reason</th>
                                <th class="py-3">Type / logic</th>
                                <th class="py-3">Status</th>
                                <th class="py-3 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($returns as $return)
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold text-dark">#REQ-{{ $return->id }}</span>
                                            <small class="text-muted">{{ $return->created_at->format('M d, Y') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold text-primary">#{{ $return->order->order_number }}</span>
                                            <small class="text-muted">Item: #{{ $return->order_item_id }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-medium text-dark">{{ $return->customer->name }}</span>
                                            <small class="text-muted">{{ $return->customer->email }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if($return->orderItem->variant->product->galleries->first())
                                                <img src="{{ asset('storage/' . $return->orderItem->variant->product->galleries->first()->image_url) }}" 
                                                     class="rounded shadow-xs" style="width: 32px; height: 32px; object-fit: cover;">
                                            @endif
                                            <div class="d-flex flex-column" style="max-width: 150px;">
                                                <span class="fw-bold small text-truncate">{{ $return->orderItem->variant->product->name }}</span>
                                                <small class="text-muted" style="font-size: 0.7rem;">SKU: {{ $return->orderItem->variant->sku }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small text-dark text-wrap" style="max-width: 200px;">
                                            <span class="fw-bold">{{ $return->reason->title ?? 'N/A' }}</span>
                                            @if($return->description)
                                                <p class="mb-0 text-muted text-truncate" title="{{ $return->description }}" style="font-size: 0.75rem;">
                                                    "{{ $return->description }}"
                                                </p>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="badge bg-light text-dark border small text-uppercase" style="font-size: 0.65rem;">{{ $return->type }}</span>
                                            <small class="text-muted mt-1" style="font-size: 0.7rem;">
                                                Pickup: @if($return->pickup_required) <span class="text-success">Yes</span> @else <span class="text-muted">No</span> @endif
                                            </small>
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $statusClass = match ($return->status) {
                                                'pending' => 'bg-warning',
                                                'approved' => 'bg-info',
                                                'received' => 'bg-primary',
                                                'refunded' => 'bg-success',
                                                'completed' => 'bg-success',
                                                'rejected' => 'bg-danger',
                                                default => 'bg-secondary'
                                            };
                                        @endphp
                                        <span class="badge {{ $statusClass }} bg-opacity-10 text-{{ str_replace('bg-', '', $statusClass) }} px-3 py-2 rounded-pill text-uppercase"
                                            style="font-size: 0.7rem; letter-spacing: 0.5px;">
                                            {{ ucfirst($return->status) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.returns.show', $return->id) }}" class="btn btn-sm btn-light border rounded-pill px-3 fw-semibold">
                                            View Details
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <div class="py-5">
                                            <i class="bi bi-arrow-counterclockwise fs-1 d-block mb-3 opacity-25"></i>
                                            <h5 class="fw-bold">No return requests found</h5>
                                            <p class="mb-0">You don't have any customer return requests at the moment.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($returns->hasPages())
                <div class="card-footer bg-white border-top py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="small text-muted">
                            Showing {{ $returns->firstItem() }} to {{ $returns->lastItem() }} of {{ $returns->total() }} requests
                        </div>
                        <div>
                            {{ $returns->links() }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @push('styles')
        <style>
            #returnsTable thead th {
                font-size: 0.75rem;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                font-weight: 700;
                color: #6c757d;
            }
            .page-link {
                border-radius: 8px !important;
                margin: 0 2px;
                border: none;
                color: var(--bs-dark);
                font-weight: 500;
            }
            .page-item.active .page-link {
                background-color: var(--bs-primary);
                color: white;
                box-shadow: 0 4px 10px rgba(var(--bs-primary-rgb), 0.3);
            }
        </style>
    @endpush
</x-layouts.backend>
