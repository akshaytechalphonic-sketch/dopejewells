@extends('frontend.layouts.app')

@section('title', $post->meta_title ?: $post->title)
@section('meta_description', $post->meta_description ?: Str::limit(strip_tags($post->summary ?? $post->content), 160))
@section('meta_keywords', $post->meta_keywords)

@section('schema_markup')
    @if(!empty($post->schema_markup))
        {!! $post->schema_markup !!}
    @endif
@endsection

@section('content')
    <!-- Blog Header with Hero Background -->
    <div class="position-relative  overflow-hidden" style="min-height: 400px;">
        <div class="position-absolute w-100 h-100 top-0 start-0" 
             style="background-image: url('{{ asset('storage/' . $post->featured_image) }}'); background-size: cover; background-position: center; filter: brightness(0.5);"></div>
        <div class="container position-relative z-1 d-flex flex-column align-items-center justify-content-center" style="min-height: 400px;">
            <div class="text-center px-3" style="max-width: 900px;">
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb justify-content-center mb-0 text-uppercase small letter-spacing-2 fw-bold">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none hover-gold transition">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('frontend.blog.index') }}" class="text-white-50 text-decoration-none hover-gold transition">Journal</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">{{ $post->category->name ?? 'Jewelry' }}</li>
                    </ol>
                </nav>
                <h1 class="display-3 font-serif fw-bold text-white mb-4 lh-1">{{ $post->title }}</h1>
                <div class="d-flex align-items-center justify-content-center gap-3 text-white-50 small text-uppercase fw-bold letter-spacing-1">
                    <span>By {{ $post->author->name ?? 'Dope Jewells' }}</span>
                    <span class="vr"></span>
                    <span>{{ $post->published_at ? $post->published_at->format('F d, Y') : 'Recently' }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="bg-white py-5">
        <div class="container py-lg-5">
            <div class="row g-5">
                <!-- Blog Body (8 cols) -->
                <div class="col-lg-8">
                    <div class="blog-post-content font-serif fs-5 text-body-secondary lh-lg mb-5">
                        {!! $post->content !!}
                    </div>

                    <!-- Tags & Social Share -->
                    <div class="py-4 border-top border-bottom mb-5 d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="small fw-bold text-uppercase letter-spacing-1 text-muted">Share:</span>
                            <div class="d-flex gap-2">
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ request()->url() }}" target="_blank" class="btn btn-sm btn-outline-dark rounded-circle" style="width: 35px; height: 35px; padding: 0; line-height: 35px;"><i class="bi bi-facebook"></i></a>
                                <a href="https://twitter.com/intent/tweet?url={{ request()->url() }}" target="_blank" class="btn btn-sm btn-outline-dark rounded-circle" style="width: 35px; height: 35px; padding: 0; line-height: 35px;"><i class="bi bi-twitter-x"></i></a>
                                <a href="https://pinterest.com/pin/create/button/?url={{ request()->url() }}" target="_blank" class="btn btn-sm btn-outline-dark rounded-circle" style="width: 35px; height: 35px; padding: 0; line-height: 35px;"><i class="bi bi-pinterest"></i></a>
                            </div>
                        </div>
                        <a href="{{ route('frontend.blog.index') }}" class="text-dark text-decoration-none small fw-bold text-uppercase letter-spacing-1 border-bottom border-dark pb-1 hover-gold transition">
                            <i class="bi bi-arrow-left me-2"></i>All Stories
                        </a>
                    </div>
                </div>

                <!-- Sidebar (4 cols) -->
                <div class="col-lg-4">
                    <div class="sticky-top" style="top: 100px;">
                        <!-- Search Widget -->
                        <div class="card border-0 bg-light rounded-4 mb-4 shadow-sm">
                            <div class="card-body p-4">
                                <form action="{{ route('frontend.blog.index') }}" method="GET">
                                    <div class="input-group">
                                        <input type="text" name="search" class="form-control border-0 bg-white px-4 py-3 font-serif" placeholder="Search stories...">
                                        <button class="btn btn-dark px-4" type="submit">
                                            <i class="bi bi-search"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Categories Widget -->
                        <div class="card border-0 bg-light rounded-4 mb-4 shadow-sm">
                            <div class="card-body p-4">
                                <h5 class="font-serif fw-bold mb-4">Blog Categories</h5>
                                <ul class="list-unstyled mb-0">
                                    @foreach($categories as $category)
                                        <li class="mb-3">
                                            <a href="{{ route('frontend.blog.index', ['category' => $category->slug]) }}" 
                                               class="text-decoration-none text-body d-flex justify-content-between align-items-center group">
                                                <span class="font-serif group-hover-gold transition">{{ $category->name }}</span>
                                                <span class="badge bg-white text-muted rounded-pill shadow-sm small fw-normal">{{ $category->posts_count }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <!-- Recent/Related Posts Widget -->
                        <div class="card border-0 bg-light rounded-4 mb-4 shadow-sm">
                            <div class="card-body p-4">
                                <h5 class="font-serif fw-bold mb-4">Recent Stories</h5>
                                @foreach($relatedPosts as $relPost)
                                    <div class="d-flex gap-3 mb-4 last-mb-0">
                                        <div class="flex-shrink-0">
                                            <a href="{{ route('frontend.blog.show', $relPost->slug) }}">
                                                <img src="{{ asset('storage/' . $relPost->featured_image) }}" 
                                                     class="rounded-3" style="width: 80px; height: 80px; object-fit: cover;" alt="{{ $relPost->title }}">
                                            </a>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="small font-serif fw-bold mb-1 lh-sm">
                                                <a href="{{ route('frontend.blog.show', $relPost->slug) }}" class="text-dark text-decoration-none hover-gold transition">{{ $relPost->title }}</a>
                                            </h6>
                                            <p class="text-muted mb-0" style="font-size: 0.75rem;">{{ $relPost->published_at ? $relPost->published_at->format('M d, Y') : 'Recently' }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Newsletter Widget (Optional but looks good) -->
                        <div class="card border-0 bg-dark rounded-4 shadow-lg overflow-hidden">
                            <div class="card-body p-4 text-center text-white">
                                <i class="bi bi-envelope-paper fs-1 text-secondary opacity-50 mb-3 d-block"></i>
                                <h5 class="font-serif fw-bold mb-2">Subscribe</h5>
                                <p class="small text-white-50 font-serif mb-4">Get the latest trends and exclusive updates delivered to your inbox.</p>
                                <form>
                                    <input type="email" class="form-control form-control-sm bg-white bg-opacity-10 border-0 text-white mb-2 text-center" placeholder="Your Email">
                                    <button class="btn btn-secondary w-100 fw-bold letter-spacing-1 py-2 mt-2">JOIN NOW</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .blog-post-content p {
            margin-bottom: 2rem;
        }
        .last-mb-0:last-child {
            margin-bottom: 0 !important;
        }
        .group-hover-gold:hover {
            color: var(--secondary-color) !important;
        }
        .hover-gold:hover {
            color: var(--secondary-color) !important;
        }
        .letter-spacing-2 {
            letter-spacing: 2px;
        }
        .vr {
            height: 15px;
            align-self: center;
        }
    </style>
@endsection
