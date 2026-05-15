<x-layouts.backend title="Blog Posts">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1 text-body-emphasis fw-bold">Blog Posts</h4>
            <p class="text-muted small mb-0">List and manage all your blog articles.</p>
        </div>
        <div>
            <a href="{{ route('admin.blog-posts.create') }}" class="btn btn-primary shadow-sm">
                <i class="bi bi-plus-lg me-2"></i>Create New Post
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-nowrap mb-0 align-middle">
                    <thead class="table-light sticky-top" style="z-index: 10;">
                        <tr>
                            <th scope="col" class="fw-semibold text-muted small text-uppercase">Featured</th>
                            <th scope="col" class="fw-semibold text-muted small text-uppercase">Title</th>
                            <th scope="col" class="fw-semibold text-muted small text-uppercase">Category</th>
                            <th scope="col" class="fw-semibold text-muted small text-uppercase">Published</th>
                            <th scope="col" class="fw-semibold text-muted small text-uppercase">Status</th>
                            <th scope="col" class="fw-semibold text-muted small text-uppercase text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($posts as $post)
                            <tr>
                                <td class="ps-4">
                                    <div class="rounded overflow-hidden bg-light" style="width: 80px; height: 50px;">
                                        @if($post->featured_image)
                                            <img src="{{ Storage::url($post->featured_image) }}" class="w-100 h-100 object-fit-cover">
                                        @else
                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted small">No Image</div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <h6 class="mb-0 fw-bold">{{ Str::limit($post->title, 40) }}</h6>
                                    <small class="text-muted">Slug: <code>{{ $post->slug }}</code></small>
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $post->category->name }}</span></td>
                                <td>{{ $post->published_at ? $post->published_at->format('M d, Y') : 'Not Set' }}</td>
                                <td>
                                    @switch($post->status)
                                        @case('published')
                                            <span class="badge bg-success-subtle text-success">Published</span>
                                            @break
                                        @case('draft')
                                            <span class="badge bg-secondary-subtle text-secondary">Draft</span>
                                            @break
                                        @case('scheduled')
                                            <span class="badge bg-info-subtle text-info">Scheduled</span>
                                            @break
                                    @endswitch
                                    @if($post->is_featured)
                                        <span class="badge bg-warning-subtle text-warning ms-1"><i class="bi bi-star-fill"></i> Featured</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="btn-group">
                                        <a href="{{ route('admin.blog-posts.edit', $post) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                        <form action="{{ route('admin.blog-posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger ms-1"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <p class="text-muted mb-0">No posts found.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($posts->hasPages())
                <div class="p-4 border-top">
                    {{ $posts->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.backend>
