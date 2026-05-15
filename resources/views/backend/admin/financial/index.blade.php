<x-layouts.backend title="Financial Overview & Settlements">
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body p-4">
                    <h6 class="text-white-50 mb-2">Total Funds in Escrow</h6>
                    <h3 class="fw-bold mb-0">${{ number_format($totalEscrow, 2) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-warning text-dark">
                <div class="card-body p-4">
                    <h6 class="text-dark-50 mb-2">Pending Payouts</h6>
                    <h3 class="fw-bold mb-0">${{ number_format($totalPayoutsPending, 2) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-success text-white">
                <div class="card-body p-4">
                    <h6 class="text-white-50 mb-2">Platform Revenue</h6>
                    <h3 class="fw-bold mb-0">${{ number_format(\App\Models\WalletTransaction::where('description', 'like', '%commission%')->sum('amount'), 2) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Payout Requests -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-bold">Pending Payout Requests</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-3">Vendor</th>
                            <th>Amount</th>
                            <th>Bank Details</th>
                            <th>Date</th>
                            <th class="pe-3 text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingPayouts as $payout)
                        <tr>
                            <td class="ps-3">
                                <div class="fw-bold">{{ $payout->vendor->shop_name }}</div>
                                <small class="text-muted">{{ $payout->vendor->email }}</small>
                            </td>
                            <td class="fw-bold">${{ number_format($payout->amount, 2) }}</td>
                            <td>
                                @php $bank = $payout->bank_details; @endphp
                                @if($bank)
                                    <small class="d-block">Acc: {{ $bank['account_number'] ?? 'N/A' }}</small>
                                    <small class="d-block text-muted">IFSC: {{ $bank['ifsc_code'] ?? 'N/A' }}</small>
                                @else
                                    <span class="text-danger small">No bank details provided.</span>
                                @endif
                            </td>
                            <td><small>{{ $payout->created_at->format('M d, Y') }}</small></td>
                            <td class="pe-3 text-end">
                                <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#processPayout-{{ $payout->id }}">
                                    Process
                                </button>
                                
                                <!-- Process Payout Modal -->
                                <div class="modal fade" id="processPayout-{{ $payout->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog text-start">
                                        <div class="modal-content">
                                            <form action="{{ route('admin.financial.payout.process', $payout->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Process Payout: ${{ number_format($payout->amount, 2) }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Status</label>
                                                        <select name="status" class="form-select">
                                                            <option value="paid">Mark as Paid</option>
                                                            <option value="rejected">Reject Request</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Transaction Number / Ref</label>
                                                        <input type="text" name="transaction_number" class="form-control" placeholder="TXN123456">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Note</label>
                                                        <textarea name="admin_note" class="form-control" rows="2" placeholder="Internal or vendor note"></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    <button type="submit" class="btn btn-primary">Process Payout</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No pending payout requests found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Global Ledger -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-bold">Recent System Ledger Entries</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-3">Date</th>
                            <th>Entity</th>
                            <th>Description</th>
                            <th>Type</th>
                            <th>Amount</th>
                            <th class="pe-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTransactions as $transaction)
                        <tr>
                            <td class="ps-3"><small>{{ $transaction->created_at->format('M d, Y H:i') }}</small></td>
                            <td>
                                <div class="fw-medium">{{ $transaction->wallet->holder->name ?? $transaction->wallet->holder->shop_name }}</div>
                                <small class="text-muted">{{ class_basename($transaction->wallet->holder_type) }}</small>
                            </td>
                            <td>{{ $transaction->description }}</td>
                            <td>
                                <span class="badge {{ $transaction->type == 'credit' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} text-capitalize">
                                    {{ $transaction->type }}
                                </span>
                            </td>
                            <td class="fw-bold text-dark">${{ number_format($transaction->amount, 2) }}</td>
                            <td class="pe-3">
                                <span class="badge {{ $transaction->status == 'completed' ? 'bg-success' : ($transaction->status == 'pending' ? 'bg-warning' : 'bg-danger') }}">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No transactions found in system history.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $recentTransactions->links() }}
            </div>
        </div>
    </div>
</x-layouts.backend>
