<x-layouts.backend title="My Wallet & Earnings">
    <div class="row g-4">
        <!-- Balance Cards -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body p-4">
                    <h6 class="text-white-50 mb-2">Available Balance</h6>
                    <h2 class="fw-bold mb-0">${{ number_format($wallet->balance, 2) }}</h2>
                    <p class="small mt-2 mb-0">Settled and ready for withdrawal</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-info text-white">
                <div class="card-body p-4">
                    <h6 class="text-white-50 mb-2">Pending Balance (Escrow)</h6>
                    <h2 class="fw-bold mb-0">${{ number_format($wallet->pending_balance, 2) }}</h2>
                    <p class="small mt-2 mb-0">Held until order delivery/return period</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="text-muted mb-3">Request Payout</h6>
                    <form action="{{ route('seller.wallet.payout') }}" method="POST">
                        @csrf
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" name="amount" class="form-control" placeholder="Min. 100" min="100" max="{{ $wallet->balance }}">
                            <button class="btn btn-primary" type="submit">Withdraw</button>
                        </div>
                        @if(!$vendor->bankAccount)
                            <div class="alert alert-warning py-2 px-3 mt-2 small mb-0">
                                <i class="bi bi-exclamation-triangle me-1"></i> Please <a href="{{ route('seller.profile.edit') }}">add bank details</a> to receive payouts.
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">Recent Transactions</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-3">Date</th>
                                    <th>Description</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th class="pe-3">Balance After</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $transaction)
                                <tr>
                                    <td class="ps-3"><small>{{ $transaction->created_at->format('M d, Y H:i') }}</small></td>
                                    <td>
                                        <div class="fw-medium">{{ $transaction->description }}</div>
                                        @if($transaction->reference_id)
                                            <small class="text-muted">Ref: #{{ $transaction->reference_id }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $transaction->type == 'credit' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} text-capitalize">
                                            {{ $transaction->type }}
                                        </span>
                                    </td>
                                    <td class="fw-bold {{ $transaction->type == 'credit' ? 'text-success' : 'text-danger' }}">
                                        {{ $transaction->type == 'credit' ? '+' : '-' }} ${{ number_format($transaction->amount, 2) }}
                                    </td>
                                    <td>
                                        <span class="badge {{ $transaction->status == 'completed' ? 'bg-success' : ($transaction->status == 'pending' ? 'bg-warning' : 'bg-danger') }}">
                                            {{ ucfirst($transaction->status) }}
                                        </span>
                                    </td>
                                    <td class="pe-3">${{ number_format($transaction->balance_after, 2) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">No transactions found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="p-3">
                        {{ $transactions->links() }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Payout History -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">Payout History</h6>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @forelse($payoutRequests as $payout)
                        <li class="list-group-item px-0 py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold">${{ number_format($payout->amount, 2) }}</div>
                                    <small class="text-muted">{{ $payout->created_at->format('M d, Y') }}</small>
                                </div>
                                <span class="badge rounded-pill {{ $payout->status == 'paid' ? 'bg-success' : ($payout->status == 'rejected' ? 'bg-danger' : 'bg-secondary') }}">
                                    {{ ucfirst($payout->status) }}
                                </span>
                            </div>
                        </li>
                        @empty
                        <li class="list-group-item px-0 text-center text-muted py-4">No payout requests found.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-layouts.backend>
