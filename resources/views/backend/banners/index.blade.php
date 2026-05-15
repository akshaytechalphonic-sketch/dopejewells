<x-layouts.backend title="Banner Management">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1 text-body-emphasis fw-bold">Banner Management</h4>
            <p class="text-muted small mb-0">Manage all your homepage and internal page banners.</p>
        </div>
        <div>
            <a href="{{ route('admin.banners.create') }}" class="btn btn-primary shadow-sm">
                <i class="bi bi-plus-lg me-2"></i>Add New Banner
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Preview</th>
                            <th>Title</th>
                            <th>Position</th>
                            <th>Device</th>
                            <th>Page</th>
                            <th>Sorting</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($banners as $banner)
                            <tr>
                                <td class="ps-4">
                                    <div class="rounded overflow-hidden bg-light" style="width: 100px; height: 50px;">
                                        @if($banner->image_path)
                                            <img src="{{ Storage::url($banner->image_path) }}" class="w-100 h-100 object-fit-cover">
                                        @else
                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted small">No Image</div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <h6 class="mb-0 fw-bold">{{ $banner->title ?? 'No Title' }}</h6>
                                    <small class="text-muted">{{ $banner->subtitle }}</small>
                                </td>
                                <td><span class="badge bg-info-subtle text-info text-capitalize">{{ $banner->position }}</span></td>
                                <td><span class="badge bg-secondary-subtle text-secondary text-capitalize">{{ $banner->device }}</span></td>
                                <td><span class="badge bg-light text-dark">{{ $banner->page_type }}</span></td>
                                <td>{{ $banner->sort_order }}</td>
                                <td>
                                    @if($banner->status)
                                        <span class="badge bg-success-subtle text-success">Active</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="btn-group">
                                        <a href="{{ route('admin.banners.edit', $banner) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                        <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger ms-1"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <p class="text-muted mb-0">No banners found.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($banners->hasPages())
                <div class="p-4 border-top">
                    {{ $banners->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.backend>
