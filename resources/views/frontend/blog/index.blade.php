@extends('frontend.layouts.app')

@section('title', $page->meta_title ?: $page->title)
@section('meta_description', $page->meta_description)
@section('meta_keywords', $page->meta_keywords)
@section('schema_markup')
    @if(!empty($page->schema_markup))
            {!! $page->schema_markup !!}
    @endif
@endsection

@section('content')
    <!-- Header -->
    <div class="bg-dark text-center position-relative" style="
            min-height: 350px;
            background: url('{{ asset('storage/' . $banners->image_path) }}') center/cover no-repeat;">

        <!-- Optional overlay for better text visibility -->
        <div class="position-absolute top-0 start-0 w-50 h-50" style="background: rgba(0,0,0,0.5);"></div>

        <div class="container py-5 position-relative" style="z-index: 1;">
            <h6 class="text-secondary fw-bold text-uppercase tracking-wider mb-2">
                Editorial
            </h6>

            <h1 class="font-serif fw-bold text-white mb-0" style="font-size: 3rem;">
                {{ $banners->title }}
            </h1>

            <p class="text-white-50 mt-3 mx-auto" style="max-width: 600px;">
                {{ $banners->subtitle }}
            </p>
        </div>
    </div>


    <!-- Blog List -->
    <div class="py-5 bg-white">
        <div class="container py-lg-5">
            <div class="row g-4">
                @forelse($posts as $post)
                    <div class="col-md-4">
                        <div class="card border-0 rounded-0 h-100 bg-transparent group">
                            <div class="overflow-hidden position-relative mb-3">
                                <a href="{{ route('frontend.blog.show', $post->slug) }}">
                                    <img src="{{ asset('storage/' . $post->featured_image) }}"
                                        class="card-img-top rounded-0 transition group-hover-zoom" alt="{{ $post->title }}"
                                        style="height: 300px; object-fit: cover;">
                                </a>
                                <div class="position-absolute top-0 start-0 m-3">
                                    <span
                                        class="badge bg-white text-dark rounded-0 px-3 py-2 fw-bold text-uppercase small">{{ $post->category->name ?? 'Jewelry' }}</span>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <p class="text-muted small mb-2 text-uppercase fw-bold letter-spacing-1">
                                    {{ $post->published_at ? $post->published_at->format('M d, Y') : 'Recently' }}
                                </p>
                                <h4 class="font-serif fw-bold mb-3">
                                    <a href="{{ route('frontend.blog.show', $post->slug) }}"
                                        class="text-dark text-decoration-none hover-secondary transition">{{ $post->title }}</a>
                                </h4>
                                <p class="text-muted small mb-4 line-clamp-3">{{ $post->summary }}</p>
                                <a href="{{ route('frontend.blog.show', $post->slug) }}"
                                    class="text-dark fw-bold text-uppercase small letter-spacing-1 text-decoration-none border-bottom border-dark pb-1 hover-secondary hover-border-secondary transition">Read
                                    More</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-journal-x fs-1 text-muted mb-3 d-block"></i>
                        <h3 class="font-serif fw-bold">No entries found</h3>
                        <p class="text-muted">Our journal is currently being curated. Please check back soon.</p>
                        <a href="{{ route('home') }}" class="btn btn-outline-dark rounded-0 px-5 mt-3">Back to Boutique</a>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-5 d-flex justify-content-center">
                {{ $posts->links() }}
            </div>
        </div>
    </div>
@endsection