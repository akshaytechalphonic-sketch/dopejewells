<x-layouts.backend title="reivews">
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div
                        class="card-header bg-transparent border-bottom py-3 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">Product Reviews Management</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive" style="max-height: 60vh;">
                            <table class="table table-hover table-nowrap mb-0 align-middle">
                                <thead class="table-light sticky-top" style="z-index: 10;">
                                    <tr>
                                        <th class="ps-4 py-3 text-muted small fw-bold text-uppercase">Product</th>
                                        <th class="py-3 text-muted small fw-bold text-uppercase">Customer</th>
                                        <th class="py-3 text-muted small fw-bold text-uppercase">Rating</th>
                                        <th class="py-3 text-muted small fw-bold text-uppercase">Review</th>
                                        <th class="py-3 text-muted small fw-bold text-uppercase text-center">Status</th>
                                        <th class="py-3 text-muted small fw-bold text-uppercase">Date</th>
                                        <th class="pe-4 py-3 text-muted small fw-bold text-uppercase text-end">Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($reviews as $review)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center gap-3">
                                                    @if ($review->product->galleries->count() > 0)
                                                        <img src="{{ asset('storage/' . $review->product->galleries->first()->image_url) }}"
                                                            class="rounded shadow-sm"
                                                            style="width: 40px; height: 40px; object-fit: cover;">
                                                    @else
                                                        <div class="bg-light rounded d-flex align-items-center justify-content-center shadow-sm"
                                                            style="width: 40px; height: 40px;">
                                                            <i class="bi bi-image text-muted opacity-50"></i>
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <h6 class="mb-0 small fw-bold">
                                                            {{ Str::limit($review->product->name, 30) }}</h6>
                                                        <span class="text-muted x-small">ID:
                                                            #{{ $review->product->id }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                                        style="width: 30px; height: 30px; font-size: 0.75rem;">
                                                        {{ strtoupper(substr($review->customer->name ?? 'G', 0, 2)) }}
                                                    </div>
                                                    <span
                                                        class="small fw-medium">{{ $review->customer->name ?? 'Guest User' }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="text-warning small">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <i
                                                            class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>
                                                    @endfor
                                                </div>
                                            </td>
                                            <td>
                                                <p class="mb-0 text-muted small" title="{{ $review->review }}">
                                                    {{ Str::limit($review->review, 50) }}
                                                </p>
                                            </td>
                                            <td class="text-center">
                                                <span
                                                    class="badge bg-{{ $review->status == 'approved' ? 'success' : ($review->status == 'pending' ? 'warning' : 'danger') }} bg-opacity-10 text-{{ $review->status == 'approved' ? 'success' : ($review->status == 'pending' ? 'warning' : 'danger') }} border border-{{ $review->status == 'approved' ? 'success' : ($review->status == 'pending' ? 'warning' : 'danger') }} x-small">
                                                    {{ strtoupper($review->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span
                                                    class="text-muted small">{{ $review->created_at->format('M d, Y') }}</span>
                                            </td>
                                            <td class="pe-4 text-end">
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-light border dropdown-toggle"
                                                        type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        Action
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm">
                                                        @if ($review->status != 'approved')
                                                            <li>
                                                                <form
                                                                    action="{{ route('admin.reviews.status', $review) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    <input type="hidden" name="status"
                                                                        value="approved">
                                                                    <button type="submit"
                                                                        class="dropdown-item text-success small"><i
                                                                            class="bi bi-check-circle me-2"></i>
                                                                        Approve</button>
                                                                </form>
                                                            </li>
                                                        @endif
                                                        @if ($review->status != 'rejected')
                                                            <li>
                                                                <form
                                                                    action="{{ route('admin.reviews.status', $review) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    <input type="hidden" name="status"
                                                                        value="rejected">
                                                                    <button type="submit"
                                                                        class="dropdown-item text-danger small"><i
                                                                            class="bi bi-x-circle me-2"></i>
                                                                        Reject</button>
                                                                </form>
                                                            </li>
                                                        @endif
                                                        <li>
                                                            <hr class="dropdown-divider">
                                                        </li>
                                                        <li>
                                                            <form
                                                                action="{{ route('admin.reviews.destroy', $review) }}"
                                                                method="POST"
                                                                onsubmit="return confirm('Are you sure you want to delete this review?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="dropdown-item text-danger small"><i
                                                                        class="bi bi-trash me-2"></i> Delete
                                                                    Forever</button>
                                                            </form>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-5">
                                                <i
                                                    class="bi bi-chat-left-dots fs-1 text-muted opacity-25 mb-3 d-block"></i>
                                                <p class="text-muted mb-0">No reviews found in the system.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div
                            class="card-footer bg-white border-top py-3 d-flex align-items-center justify-content-between flex-wrap gap-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="text-muted small">Rows per page:</span>
                                <select class="form-select form-select-sm w-auto border-0 shadow-sm"
                                    aria-label="Per page">
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                    <option value="500">500</option>
                                </select>
                            </div>

                            <nav aria-label="Page navigation">
                                {{ $reviews->links('pagination::bootstrap-5') }}
                            </nav>
                        </div>
                    </div>
                    {{-- <div class="card-footer bg-transparent border-0 py-3">
                        {{ $reviews->links() }}
                    </div> --}}
                </div>
            </div>
        </div>
    </div>
</x-layouts.backend>
