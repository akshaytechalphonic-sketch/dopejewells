<x-layouts.backend title="Edit Blog Post">
    @push('styles')
    <script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
    <style>
        .ck-editor__editable { min-height: 400px; border-radius: 0 0 0.5rem 0.5rem !important; }
        .ck-toolbar { border-radius: 0.5rem 0.5rem 0 0 !important; }
    </style>
    @endpush

    <div class="mb-4">
        <a href="{{ route('admin.blog-posts.index') }}" class="btn btn-link text-decoration-none p-0 mb-2 text-muted">
            <i class="bi bi-arrow-left me-1"></i>Back to Posts
        </a>
        <h4 class="fw-bold mb-0">Edit Post: {{ $blogPost->title }}</h4>
    </div>

    <form action="{{ route('admin.blog-posts.update', $blogPost) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <label class="form-label fw-bold">Post Title</label>
                            <input type="text" name="title" class="form-control form-control-lg @error('title') is-invalid @enderror" value="{{ old('title', $blogPost->title) }}" placeholder="Enter post title..." required>
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Slug (Optional)</label>
                            <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $blogPost->slug) }}" placeholder="Auto-generated if empty">
                            @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Post Content</label>
                            <textarea name="content" id="editor" class="form-control @error('content') is-invalid @enderror">{{ old('content', $blogPost->content) }}</textarea>
                            @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-bold">Summary / Excerpt</label>
                            <textarea name="summary" class="form-control" rows="3" placeholder="Brief summary for listing pages">{{ old('summary', $blogPost->summary) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- SEO Section -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-4"><i class="bi bi-search me-2"></i>SEO Optimization</h5>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $blogPost->meta_title) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Meta Description</label>
                            <textarea name="meta_description" class="form-control" rows="2">{{ old('meta_description', $blogPost->meta_description) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Meta Keywords</label>
                            <input type="text" name="meta_keywords" class="form-control" value="{{ old('meta_keywords', $blogPost->meta_keywords) }}" placeholder="keyword1, keyword2,...">
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-semibold">Schema Markup (JSON-LD)</label>
                            <textarea name="schema_markup" class="form-control" rows="4" placeholder='<script type="application/ld+json">...</script>'>{{ old('schema_markup', $blogPost->schema_markup) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-4">Publication</h5>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Category</label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $blogPost->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select">
                                <option value="draft" {{ old('status', $blogPost->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ old('status', $blogPost->status) == 'published' ? 'selected' : '' }}>Published</option>
                                <option value="scheduled" {{ old('status', $blogPost->status) == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Published At</label>
                            <input type="datetime-local" name="published_at" class="form-control" value="{{ old('published_at', $blogPost->published_at ? $blogPost->published_at->format('Y-m-d\TH:i') : '') }}">
                        </div>

                        <div class="form-check form-switch mb-4">
                            <input type="hidden" name="is_featured" value="0">
                            <input class="form-check-input" type="checkbox" name="is_featured" id="featuredSwitch" value="1" {{ old('is_featured', $blogPost->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="featuredSwitch">Mark as Featured</label>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg shadow-sm">Update Post</button>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-4">Featured Image</h5>
                        @php
                            $imageMedia = \App\Models\Media::where('path', $blogPost->featured_image)->first();
                        @endphp
                        <x-backend.media-picker name="image_id" label="" :value="$imageMedia?->id" />
                    </div>
                </div>
            </div>
        </div>
    </form>

    @push('scripts')
    <script>
        ClassicEditor
            .create(document.querySelector('#editor'), {
                toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', '|', 'undo', 'redo']
            })
            .catch(error => {
                console.error(error);
            });
    </script>
    @endpush
</x-layouts.backend>
