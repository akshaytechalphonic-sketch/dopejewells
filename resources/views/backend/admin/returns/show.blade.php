<x-layouts.backend title="Return Request Details #{{ $returnRequest->id }}">
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="mb-4">
            <a href="{{ route('admin.returns.index') }}" class="text-decoration-none text-muted mb-2 d-inline-block">
                <i class="bi bi-arrow-left me-1"></i> Back to Return Requests
            </a>
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-0">Return Request Details</h2>
                    <p class="text-muted mb-0 px-1">ID: <span class="text-dark fw-bold">#REQ-{{ $returnRequest->id }}</span> | Submitted on {{ $returnRequest->created_at->format('M d, Y') }}</p>
                </div>
                <div class="d-flex gap-2 align-items-center">
                    @php
                        $statusClass = match ($returnRequest->status) {
                            'pending' => 'bg-warning',
                            'approved' => 'bg-info',
                            'received' => 'bg-primary',
                            'refunded' => 'bg-success',
                            'completed' => 'bg-success',
                            'rejected' => 'bg-danger',
                            default => 'bg-secondary'
                        };
                    @endphp
                    <span class="badge {{ $statusClass }} bg-opacity-10 text-{{ str_replace('bg-', '', $statusClass) }} px-4 py-2 fs-6 rounded-pill text-uppercase" style="letter-spacing: 1px;">
                        {{ ucfirst($returnRequest->status) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left Column: Product & Reason -->
            <div class="col-lg-8">
                <!-- Product Information -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom p-4">
                        <h5 class="fw-bold mb-0">Item Information</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-4">
                            @if($returnRequest->orderItem->variant->product->galleries->first())
                                <img src="{{ asset('storage/' . $returnRequest->orderItem->variant->product->galleries->first()->image_url) }}" 
                                     class="rounded-4 shadow-sm" style="width: 100px; height: 100px; object-fit: cover;">
                            @endif
                            <div class="flex-grow-1">
                                <h5 class="fw-bold mb-1">{{ $returnRequest->orderItem->variant->product->name }}</h5>
                                <p class="text-muted mb-2">SKU: <span class="text-dark">{{ $returnRequest->orderItem->variant->sku }}</span></p>
                                <div class="d-flex gap-4">
                                    <div>
                                        <label class="small text-muted text-uppercase fw-bold d-block">Quantity</label>
                                        <span class="fw-bold">{{ $returnRequest->orderItem->quantity }}</span>
                                    </div>
                                    <div>
                                        <label class="small text-muted text-uppercase fw-bold d-block">Refund Amount</label>
                                        <span class="fw-bold text-primary">${{ number_format($returnRequest->refund_amount, 2) }}</span>
                                    </div>
                                    <div>
                                        <label class="small text-muted text-uppercase fw-bold d-block">Return Type</label>
                                        <span class="badge bg-light text-dark border small text-uppercase">{{ $returnRequest->type }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Return Reason & Description -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom p-4">
                        <h5 class="fw-bold mb-0">Return Reason</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <label class="small text-muted text-uppercase fw-bold d-block mb-1">Primary Reason</label>
                            <h6 class="fw-bold text-dark mb-0">{{ $returnRequest->reason->reason_text ?? 'Not specified' }}</h6>
                        </div>
                        <div>
                            <label class="small text-muted text-uppercase fw-bold d-block mb-1">Customer Description</label>
                            <div class="bg-light rounded-4 p-4 border-start border-4 border-primary bg-opacity-10 text-dark">
                                @if($returnRequest->description)
                                    <p class="mb-0 italic">"{{ $returnRequest->description }}"</p>
                                @else
                                    <p class="mb-0 text-muted">No additional comments provided.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Return Items (If multiple) -->
                @if($returnRequest->items->count() > 0)
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom p-4">
                        <h5 class="fw-bold mb-0">Request Components</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">Item</th>
                                        <th>Reason</th>
                                        <th class="text-end pe-4">Qty</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($returnRequest->items as $item)
                                        <tr>
                                            <td class="ps-4 py-3">
                                                <div class="small fw-bold">{{ $item->variant->product->name }}</div>
                                            </td>
                                            <td>
                                                <span class="small text-muted">{{ $item->reason->reason_text ?? 'Same as main' }}</span>
                                            </td>
                                            <td class="text-end pe-4">
                                                <span class="fw-bold">{{ $item->quantity }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Right Column: Process & Context -->
            <div class="col-lg-4">
                <!-- Action Card -->
                @if(in_array($returnRequest->status, ['pending', 'shipped', 'requested', 'approved', 'received']))
                <div class="card border-0 shadow-sm rounded-4 mb-4 border-start border-4 border-warning">
                    <div class="card-header bg-white border-bottom p-4">
                        <h5 class="fw-bold mb-0 text-warning"><i class="bi bi-lightning-charge me-2"></i>Process Request</h5>
                    </div>
                    <div class="card-body p-4">
                        @if(in_array($returnRequest->status, ['pending', 'shipped', 'requested']))
                            <p class="small text-muted mb-4">Accepting this request will automatically schedule a reverse pickup for the customer.</p>
                            <div class="d-grid gap-2">
                                <form action="{{ route('admin.returns.approve', $returnRequest->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success w-100 rounded-pill fw-bold" onclick="return confirm('Are you sure you want to approve this return and initiate pickup?')">
                                        <i class="bi bi-check-circle me-1"></i> Approve & Schedule Pickup
                                    </button>
                                </form>
                                <button type="button" class="btn btn-outline-danger w-100 rounded-pill fw-bold" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                    <i class="bi bi-x-circle me-1"></i> Reject Request
                                </button>
                            </div>
                        @elseif($returnRequest->status === 'approved')
                            <p class="small text-muted mb-4">The item is in transit. Once it arrives at your warehouse, mark it as received to proceed with QC.</p>
                            <form action="{{ route('admin.returns.receive', $returnRequest->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold">
                                    <i class="bi bi-download me-1"></i> Mark as Received
                                </button>
                            </form>
                        @elseif($returnRequest->status === 'received')
                            <p class="small text-muted mb-4">Item received. Perform a Quality Check to decide whether to issue a refund/replacement or reject the return.</p>
                            <button type="button" class="btn btn-info text-white w-100 rounded-pill fw-bold" data-bs-toggle="modal" data-bs-target="#qcModal">
                                <i class="bi bi-search me-1"></i> Perform Quality Check
                            </button>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Settlement Info -->
                @if($returnRequest->status === 'refunded' && $returnRequest->refundTransaction)
                <div class="card border-0 shadow-sm rounded-4 mb-4 border-start border-4 border-success">
                    <div class="card-header bg-white border-bottom p-4">
                        <h5 class="fw-bold mb-0 text-success"><i class="bi bi-cash-stack me-2"></i>Refund Settled</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="small text-muted text-uppercase fw-bold d-block">Transaction ID</label>
                            <span class="fw-bold text-dark">{{ $returnRequest->refundTransaction->payment_reference }}</span>
                        </div>
                        <div class="mb-3">
                            <label class="small text-muted text-uppercase fw-bold d-block">Tracking Number</label>
                            <span class="fw-bold text-dark">{{ $returnRequest->shipment->tracking_number }}</span>
                        </div>
                        <div class="mb-3">
                            <label class="small text-muted text-uppercase fw-bold d-block">Amount Refunded</label>
                            <span class="fw-bold text-success fs-5">${{ number_format($returnRequest->refundTransaction->amount, 2) }}</span>
                        </div>
                        <div class="p-2 bg-light rounded-3 small text-muted text-center">
                            Refunded via {{ strtoupper($returnRequest->refundTransaction->mode) }}
                        </div>
                    </div>
                </div>
                @endif

                @if($returnRequest->status === 'replacement_created')
                <div class="card border-0 shadow-sm rounded-4 mb-4 border-start border-4 border-primary">
                    <div class="card-header bg-white border-bottom p-4">
                        <h5 class="fw-bold mb-0 text-primary"><i class="bi bi-arrow-repeat me-2"></i>Replacement Active</h5>
                    </div>
                    <div class="card-body p-4 text-center">
                        <p class="small text-muted mb-3">A new replacement order has been generated for the customer.</p>
                        <i class="bi bi-box-seam fs-2 text-primary d-block mb-3"></i>
                        <span class="text-muted d-block small mb-1">New Sub-Order</span>
                        <h6 class="fw-bold mb-0">Check your Orders list for the REPL order.</h6>
                    </div>
                </div>
                @endif

                <!-- Shipment Info -->
                {{-- @if($returnRequest->shipment)
                <div class="card border-0 shadow-sm rounded-4 mb-4 border-start border-4 border-info">
                    <div class="card-header bg-white border-bottom p-4">
                        <h5 class="fw-bold mb-0 text-info"><i class="bi bi-truck me-2"></i>Return Logistics</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="small text-muted text-uppercase fw-bold d-block">Tracking Number</label>
                            <span class="fw-bold text-dark">{{ $returnRequest->shipment->tracking_number }}</span>
                        </div>
                        <div class="mb-3">
                            <label class="small text-muted text-uppercase fw-bold d-block">Courier</label>
                            <span class="text-dark">{{ $returnRequest->shipment->courier_name }}</span>
                        </div>
                        <div class="mb-0">
                            <label class="small text-muted text-uppercase fw-bold d-block">Shipment Status</label>
                            <span class="badge bg-info bg-opacity-10 text-info px-2 py-1 rounded-pill small text-uppercase" style="font-size: 0.65rem;">
                                {{ str_replace('_', ' ', $returnRequest->shipment->status) }}
                            </span>
                        </div>
                    </div>
                </div>
                @endif --}}

                <!-- Order Context -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom p-4">
                        <h5 class="fw-bold mb-0">Order Context</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <label class="small text-muted text-uppercase fw-bold d-block">Order Number</label>
                            <a href="{{ route('admin.orders.show', $returnRequest->order->id) }}" class="fw-bold text-primary text-decoration-none">
                                #{{ $returnRequest->order->order_number }}
                                <i class="bi bi-box-arrow-up-right ms-1" style="font-size: 0.8rem;"></i>
                            </a>
                        </div>
                        <div class="mb-4">
                            <label class="small text-muted text-uppercase fw-bold d-block">Fulfillment Tracking</label>
                            <span class="text-dark small fw-medium">
                                @if($returnRequest->orderItem && $returnRequest->orderItem->shipments && $returnRequest->orderItem->shipments->first())
                                    <i class="bi bi-truck me-1"></i> {{ $returnRequest->orderItem->shipments->first()->tracking_number }}
                                @else
                                    <span class="text-muted">No original tracking info</span>
                                @endif
                            </span>
                        </div>
                        <hr class="my-3 opacity-10">
                        <div class="bg-light rounded-4 p-3">
                            <h6 class="small fw-bold text-muted text-uppercase mb-2">Refund Logistics</h6>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="small text-muted">Mode:</span>
                                <span class="small fw-bold">{{ strtoupper($returnRequest->refund_mode) }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="small text-muted">Pickup:</span>
                                <span class="small fw-bold @if($returnRequest->pickup_required) text-success @endif">
                                    {{ $returnRequest->pickup_required ? 'Required' : 'Customer Drop' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Customer Information -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom p-4">
                        <h5 class="fw-bold mb-0">Customer</h5>
                    </div>
                    <div class="card-body p-4 text-center">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3 d-inline-block mb-3">
                            <i class="bi bi-person fs-3"></i>
                        </div>
                        <h6 class="fw-bold mb-1">{{ $returnRequest->customer->name }}</h6>
                        <p class="text-muted small mb-3">{{ $returnRequest->customer->email }}</p>
                        
                        @if($returnRequest->order->shippingAddress)
                        <div class="text-start bg-light rounded-4 p-3 border-start border-4 border-info">
                            <h6 class="small fw-bold text-muted text-uppercase mb-2">Original Address</h6>
                            <div class="small">
                                {{ $returnRequest->order->shippingAddress->street }}<br>
                                {{ $returnRequest->order->shippingAddress->city }}, {{ $returnRequest->order->shippingAddress->state_name }}<br>
                                {{ $returnRequest->order->shippingAddress->postal_code }}
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Timeline / History -->
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-bottom p-4">
                        <h5 class="fw-bold mb-0">Timeline</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="timeline small">
                            <div class="d-flex gap-3 mb-4">
                                <div class="text-primary"><i class="bi bi-plus-circle-fill fs-5"></i></div>
                                <div>
                                    <div class="fw-bold">Request Created</div>
                                    <div class="text-muted">{{ $returnRequest->created_at->format('M d, Y h:i A') }}</div>
                                </div>
                            </div>
                            @foreach($returnRequest->history as $log)
                            <div class="d-flex gap-3 mb-4">
                                <div class="text-muted"><i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i></div>
                                <div>
                                    <div class="fw-bold text-capitalize">Status Changed: {{ $log->status }}</div>
                                    @if($log->comment) <div class="small fst-italic text-muted">"{{ $log->comment }}"</div> @endif
                                    <div class="text-muted" style="font-size: 0.7rem;">{{ $log->created_at->format('M d, Y h:i A') }}</div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title fw-bold">Reject Return Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.returns.reject', $returnRequest->id) }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-uppercase text-muted">Rejection Reason</label>
                            <textarea name="reason" class="form-control rounded-3" rows="4" placeholder="Explain why the return is being rejected..." required></textarea>
                            <div class="form-text small mt-2">This reason will be visible to the customer.</div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold">Confirm Rejection</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- QC Modal -->
    <div class="modal fade" id="qcModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title fw-bold">Process Quality Check</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.returns.qc', $returnRequest->id) }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-uppercase text-muted">QC Result</label>
                            <div class="d-flex gap-3 mt-2">
                                <input type="radio" class="btn-check" name="status" id="qcPass" value="pass" checked>
                                <label class="btn btn-outline-success flex-grow-1 py-3 fw-bold rounded-4" for="qcPass">
                                    <i class="bi bi-check-circle d-block fs-3 mb-1"></i> PASS
                                </label>

                                <input type="radio" class="btn-check" name="status" id="qcFail" value="fail">
                                <label class="btn btn-outline-danger flex-grow-1 py-3 fw-bold rounded-4" for="qcFail">
                                    <i class="bi bi-x-circle d-block fs-3 mb-1"></i> FAIL
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-uppercase text-muted">QC Remarks</label>
                            <textarea name="remarks" class="form-control rounded-3" rows="3" placeholder="Condition of product, tags, packaging..." required></textarea>
                            <div id="qcHelp" class="form-text small mt-2">
                                <span class="text-success" id="passHelp">Passing QC will trigger a <b>{{ $returnRequest->type === 'return' ? 'Refund' : 'Replacement' }}</b>.</span>
                                <span class="text-danger d-none" id="failHelp">Failing QC will <b>Reject</b> the return request.</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Submit QC Result</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const qcPass = document.getElementById('qcPass');
            const qcFail = document.getElementById('qcFail');
            const passHelp = document.getElementById('passHelp');
            const failHelp = document.getElementById('failHelp');

            if (qcPass && qcFail) {
                qcPass.addEventListener('change', function() {
                    passHelp.classList.remove('d-none');
                    failHelp.classList.add('d-none');
                });

                qcFail.addEventListener('change', function() {
                    failHelp.classList.remove('d-none');
                    passHelp.classList.add('d-none');
                });
            }
        });
    </script>
    @endpush

    <!-- Alert Handling -->
    @if(session('success'))
        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1050">
            <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-4 border-0 p-4" role="alert">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-check-circle-fill fs-4"></i>
                    <div>
                        <h6 class="fw-bold mb-0">Success!</h6>
                        <p class="mb-0 small">{{ session('success') }}</p>
                    </div>
                </div>
                <button type="button" class="btn-close mt-2 me-2" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1050">
            <div class="alert alert-danger alert-dismissible fade show shadow-sm rounded-4 border-0 p-4" role="alert">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-exclamation-triangle-fill fs-4"></i>
                    <div>
                        <h6 class="fw-bold mb-0">Error</h6>
                        <p class="mb-0 small">{{ session('error') }}</p>
                    </div>
                </div>
                <button type="button" class="btn-close mt-2 me-2" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif
</x-layouts.backend>
