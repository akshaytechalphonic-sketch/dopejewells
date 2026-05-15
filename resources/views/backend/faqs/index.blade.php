<x-layouts.backend title="FAQs">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1 text-body-emphasis fw-bold">General FAQs</h4>
            <p class="text-muted small mb-0">Manage frequently asked questions for your store.</p>
        </div>
        <div>
            <a href="{{ route('admin.faqs.create') }}" class="btn btn-primary shadow-sm">
                <i class="bi bi-plus-lg me-2"></i>Add New FAQ
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4" style="width: 50px;">#</th>
                            <th>Question</th>
                            <th>Target Page</th>
                            <th>Sort Order</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($faqs as $faq)
                            <tr>
                                <td class="ps-4 text-muted">{{ $faq->id }}</td>
                                <td>
                                    <h6 class="mb-1 fw-bold">{{ $faq->question }}</h6>
                                    <div class="small text-muted text-truncate" style="max-width: 400px;">{{ strip_tags($faq->answer) }}</div>
                                </td>
                                <td>
                                    @if($faq->page)
                                        <span class="badge bg-info-subtle text-info">{{ $faq->page->title }}</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Global</span>
                                    @endif
                                </td>
                                <td>{{ $faq->sort_order }}</td>
                                <td class="text-end pe-4">
                                    <div class="btn-group">
                                        <a href="{{ route('admin.faqs.edit', $faq) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                        <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger ms-1"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <p class="text-muted mb-0">No FAQs found.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($faqs->hasPages())
                <div class="p-4 border-top">
                    {{ $faqs->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.backend>
