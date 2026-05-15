@extends('frontend.layouts.app')


@section('title', $pagesection->meta_title ?: $page->title)
@section('meta_description', $pagesection->meta_description)
@section('meta_keywords', $pagesection->meta_keywords)
@section('schema_markup')
    @if(!empty($pagesection->schema_markup))
            {!! $pagesection->schema_markup !!}
    @endif
@endsection


@section('content')

    <!-- Hero Section -->
    <div class="position-relative  hero-responsive overflow-hidden bg-dark">
        @if (isset($heroBanners) && $heroBanners->count() > 0)
            <div id="heroCarousel" class="carousel slide h-100 carousel-fade" data-bs-ride="carousel" data-bs-pause="false">
                <div class="carousel-indicators mb-5">
                    @foreach ($heroBanners as $index => $banner)
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $index }}"
                            class="{{ $index == 0 ? 'active' : '' }}" aria-current="{{ $index == 0 ? 'true' : 'false' }}"
                            aria-label="Slide {{ $index + 1 }}"></button>
                    @endforeach
                </div>
                <div class="carousel-inner h-100">
                    @foreach ($heroBanners as $index => $banner)
                        <div class="carousel-item {{ $index == 0 ? 'active' : '' }}" data-bs-interval="5000">
                            <!-- Background Assets -->
                            @if($banner->video_path)
                                <video autoplay muted loop playsinline class="position-absolute w-100 h-100 object-fit-cover" 
                                       style="opacity: 0.6;" poster="{{ asset('storage/' . $banner->image_path) }}">
                                    <source src="{{ asset('storage/' . $banner->video_path) }}" type="video/mp4">
                                </video>
                            @else
                                <div class="position-absolute w-100 h-100"
                                    style="background-image: url('{{ asset('storage/' . $banner->image_path) }}'); background-size: cover; background-position: center; opacity: 0.6;">
                                </div>
                            @endif

                            <!-- Gradient Overlay -->
                            <div class="position-absolute w-100 h-100"
                                style="background: linear-gradient(to bottom, rgba(21, 26, 33, 0.3) 0%, rgba(21, 26, 33, 0.8) 100%);">
                            </div>

                            <div
                                class="position-relative z-1 d-flex flex-column align-items-center justify-content-center h-100 text-center py-5">
                                @if ($banner->subtitle)
                                    <span
                                        class="badge bg-transparent border border-white text-white mb-4 px-4 py-2 font-serif text-uppercase letter-spacing-1 fade-in"
                                        style="font-size: 0.85rem; animation-delay: 0.2s;">{{ $banner->subtitle }}</span>
                                @else
                                    <span
                                        class="badge bg-transparent border border-white text-white mb-4 px-4 py-2 font-serif text-uppercase letter-spacing-1 fade-in"
                                        style="font-size: 0.85rem; animation-delay: 0.2s;">Exclusive</span>
                                @endif

                                <h1 class="display-1 fw-bold text-white mb-4 font-serif fade-in hero-title-responsive"
                                    style="line-height: 1.1; max-width: 900px; text-shadow: 0 4px 20px rgba(0,0,0,0.5); animation-delay: 0.4s;">
                                    {!! nl2br(e($banner->title ?? 'Timeless Elegance')) !!}
                                </h1>

                                <p class="fs-5 text-white-50 mb-5 font-serif fade-in"
                                    style="max-width: 600px; animation-delay: 0.6s;">
                                    {{ $banner->description ?? 'Discover the ultimate expression of luxury with our meticulously handcrafted jewelry pieces.' }}
                                </p>

                                <a href="{{ $banner->cta_url ?? route('frontend.products.index') }}"
                                    class="btn btn-outline-light bg-transparent rounded-0 border-white px-5 py-3 font-serif fw-normal fade-in hover-gold transition"
                                    style="letter-spacing: 2px; animation-delay: 0.8s;">
                                    {{ $banner->cta_text ?? 'EXPLORE NOW' }}
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        @else
            <!-- Fallback Static Hero Banner -->
            <div class="position-absolute w-100 h-100"
                style="background-image: url('{{ asset('images/luxury/hero_luxury_jewelry_1777270814110.png') }}'); background-size: cover; background-position: center; opacity: 0.6;">
            </div>

            <!-- Gradient Overlay -->
            <div class="position-absolute w-100 h-100"
                style="background: linear-gradient(to bottom, rgba(21, 26, 33, 0.3) 0%, rgba(21, 26, 33, 0.8) 100%);"></div>

            <div
                class="position-relative z-1 d-flex flex-column align-items-center justify-content-center h-100 text-center px-4 pt-5">
                <span
                    class="badge bg-transparent border border-white text-white mb-4 px-4 py-2 font-serif text-uppercase letter-spacing-1 fade-in"
                    style="font-size: 0.85rem; animation-delay: 0.2s;">The New Collection</span>

                <h1 class="display-1 fw-bold text-white mb-4 font-serif fade-in hero-title-responsive"
                    style="line-height: 1.1; max-width: 900px; text-shadow: 0 4px 20px rgba(0,0,0,0.5); animation-delay: 0.4s;">
                    Timeless Elegance,<br>Crafted for You.
                </h1>

                <p class="fs-5 text-white-50 mb-5 font-serif fade-in" style="max-width: 600px; animation-delay: 0.6s;">
                    Discover the ultimate expression of luxury with our meticulously handcrafted jewelry pieces.
                </p>

                <a href="{{ route('frontend.products.index') }}"
                    class="btn btn-outline-light bg-transparent rounded-0 border-white px-5 py-3 font-serif fw-normal fade-in hover-gold transition"
                    style="letter-spacing: 2px; animation-delay: 0.8s;">
                    EXPLORE COLLECTION
                </a>
            </div>
        @endif
    </div>

    <!-- Trust & Certification Section -->
    <div class="bg-white py-5 border-bottom shadow-sm position-relative z-2">
        <div class="container">
            <div class="row row-cols-2 row-cols-md-4 g-4 text-center">
                @php
                    $section = $page->sections->first();

                @endphp

                @if ($section)
                    @foreach ($section->content['features'] as $feature)
                        <div class="col hover-zoom transition-medium">
                            <i class="{{ $feature['icon'] }} fs-1 text-secondary mb-3 d-block"></i>
                            <h6 class="font-serif fw-bold mb-2 text-uppercase letter-spacing-1">
                                {{ $feature['title'] }}
                            </h6>
                            <small class="text-muted font-serif">
                                {{ $feature['description'] ?? '' }}
                            </small>
                        </div>
                    @endforeach
                @endif

            </div>
        </div>
    </div>

    <!-- Shop by Collection -->
    <div class="container py-5 my-md-5">
        <div class="text-center mb-5 pb-2">
            <span class="text-secondary fw-bold text-uppercase letter-spacing-1 mb-3 d-block font-serif"
                style="font-size: 0.8rem;">Curated Edits</span>
            <h2 class="font-serif display-5 fw-bold text-dark">Shop by Collection</h2>
        </div>

        <div class="row g-4">
            @foreach ($headerCategories as $category)
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 rounded-0 overflow-hidden collection-card h-100 position-relative shadow-sm"
                        style="min-height: 400px;">
                        <img src="{{ asset('storage/' . $category->image_url) }}"
                            class="card-img-top w-100 h-100 object-fit-cover collection-img position-absolute"
                            alt="Bridal Collection">
                        <div
                            class="position-absolute w-100 h-100 top-0 start-0 bg-dark opacity-25 collection-overlay transition-medium">
                        </div>
                        <div
                            class="position-absolute w-100 h-100 top-0 start-0 d-flex flex-column justify-content-end p-4 text-center z-1">
                            <h3 class="font-serif text-white fw-bold mb-4" style="text-shadow: 0 2px 10px rgba(0,0,0,0.5);">
                                {{ $category->name ?? '' }}</h3>
                            <div>
                                <a href="{{ $category->slug ? route('frontend.category.show', $category->slug) : '#' }}"
                                    class="btn btn-outline-light bg-transparent rounded-0 border-white px-4 py-2 font-serif text-uppercase letter-spacing-1">Shop
                                    Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>

    <!-- Dynamic Categories Section -->
    @if (isset($categories) && $categories->count() > 0)
        <div class="container py-5 my-md-4">
            <div class="text-center mb-5 pb-2">
                <span class="text-secondary fw-bold text-uppercase letter-spacing-1 mb-3 d-block font-serif"
                    style="font-size: 0.8rem;">Explore</span>
                <h2 class="font-serif display-6 fw-bold text-dark">Shop by Category</h2>
            </div>

            <div class="row row-cols-2 row-cols-md-4 row-cols-lg-6 g-4 justify-content-center">
                @foreach ($categories->take(6) as $category)
                    <div class="col text-center hover-zoom transition-medium">
                        <a href="{{ route('frontend.category.show', $category->slug) }}" class="text-decoration-none">
                            <div class="rounded-circle overflow-hidden mx-auto mb-3 border border-2 border-secondary border-opacity-25"
                                style="width: 120px; height: 120px;">
                                @if ($category->image_url)
                                    <img src="{{ asset('storage/' . $category->image_url) }}"
                                        class="w-100 h-100 object-fit-cover" alt="{{ $category->name }}">
                                @else
                                    <div
                                        class="w-100 h-100 bg-light d-flex align-items-center justify-content-center text-secondary">
                                        <i class="bi bi-gem fs-2"></i>
                                    </div>
                                @endif
                            </div>
                            <h6 class="font-serif fw-bold text-dark mb-1">{{ $category->name }}</h6>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- About Section -->

    @php
        $section = $page->sections->where('type', 'image_text')->first();
    @endphp
    @if ($section)
        <div class="bg-light py-5">
            <div class="container py-md-5">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <div class="position-relative">
                            <img src="{{ $section->content['image_url'] }}" class="img-fluid rounded-0 shadow-lg w-100"
                                style="object-fit: cover; height: 500px;" alt="About DOPE JEWELLS">
                            <div class="position-absolute bottom-0 end-0 bg-white p-4 text-center shadow-lg"
                                style="transform: translate(20px, 20px); max-width: 250px;">
                                <h4 class="font-serif fw-bold text-dark mb-1">Since 1994</h4>
                                <p class="text-muted small font-serif mb-0 text-uppercase letter-spacing-1">Master Jewelers
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5 offset-lg-1">
                        <span class="text-secondary fw-bold text-uppercase letter-spacing-1 mb-3 d-block font-serif"
                            style="font-size: 0.8rem;">Our Heritage</span>
                        <h2 class="font-serif display-5 fw-bold text-dark mb-4">{{ $section->content['title'] ?? '' }}
                        </h2>
                        <div class="text-muted font-serif fs-5 mb-4" style="line-height: 1.8;">
                            {!! $section->content['body'] ?? '' !!}
                        </div>

                        <a href="{{ route('frontend.pages.show', 'about-us') }}"
                            class="btn btn-outline-dark rounded-0 px-5 py-3 font-serif text-uppercase letter-spacing-1 transition hover-gold">
                            Discover Our Story
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
    
    <!-- Dynamic Video Banner Section -->
    @php
        $videoSection = $pagesection->sections->where('type', 'video_block')->first();
    @endphp
    @if ($videoSection)
        <x-video-banner :section="$videoSection" />
    @endif


    <!-- Exclusive Collection / Featured -->
    <div class="bg-light py-5">
        <div class="container py-md-4">
            <div
                class="d-flex justify-content-between align-items-end mb-5 border-bottom border-secondary border-opacity-25 pb-3">
                <div>
                    <span class="text-secondary fw-bold text-uppercase letter-spacing-1 mb-2 d-block font-serif"
                        style="font-size: 0.8rem;">Just In</span>
                    <h2 class="font-serif display-6 fw-bold text-dark mb-0">Exclusive Additions</h2>
                </div>
                <a href="{{ route('frontend.products.index') }}"
                    class="text-dark text-decoration-none fw-bold letter-spacing-1 text-uppercase pb-1 border-bottom border-dark d-none d-md-block hover-gold transition"
                    style="font-size: 0.8rem;">View All <i class="bi bi-arrow-right ms-1"></i></a>
            </div>

            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-md-4 mobile-swipeable">
                @forelse($featuredProducts->take(8) as $product)
                    <div class="col">
                        <x-product-card :product="$product" />
                    </div>
                @empty
                    <div class="col-12 text-center py-5 text-muted font-serif w-100">
                        <i class="bi bi-gem fs-1 d-block mb-3 text-secondary opacity-50"></i>
                        <p>Our exclusive collection is being curated. Check back soon.</p>
                    </div>
                @endforelse
            </div>

            <div class="text-center mt-5 d-md-none">
                <a href="{{ route('frontend.products.index') }}"
                    class="btn btn-outline-dark rounded-0 px-5 py-3 font-serif text-uppercase letter-spacing-1 w-100">View
                    All Pieces</a>
            </div>
        </div>
    </div>
    @php
        $section = $pagesection->sections->get(2);
    @endphp
    @if ($section)
        <!-- Full-Width Brand Story -->
        <div class="position-relative py-5 my-md-5" style="min-height: 70vh;">
            <div class="position-absolute w-100 h-100 top-0 start-0"
                style="background-image: url('{{ $section->content['image_url'] ?? asset('images/default.jpg') }}'); background-size: cover; background-position: center; background-attachment: fixed;">
            </div>
            <div class="position-absolute w-100 h-100 top-0 start-0 bg-dark opacity-75"></div>

            <div
                class="container position-relative z-1 h-100 d-flex align-items-center justify-content-center text-center py-5 my-5">
                <div style="max-width: 800px;" class="px-3">
                    <i class="bi bi-gem fs-1 text-secondary mb-4 d-block"></i>
                    <h2 class="font-serif display-4 fw-bold text-white mb-4" style="line-height: 1.2;">
                        {{ $section->content['title'] ?? '' }}</h2>
                    <div class="fs-5 text-white-50 font-serif mb-5 px-md-5" style="line-height: 1.8;">
                        {!! $section->content['body'] ?? '' !!}
                    </div>
                    <a href="{{ route('frontend.pages.show', 'about-us') }}"
                        class="btn btn-outline-light bg-transparent rounded-0 px-5 py-3 font-serif text-uppercase letter-spacing-1 hover-gold transition border-white">
                        Explore The Craft
                    </a>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-light py-5">
        <div class="container py-md-4">
            <div
                class="d-flex justify-content-between align-items-end mb-5 border-bottom border-secondary border-opacity-25 pb-3">
                <div>

                    <h2 class="font-serif display-6 fw-bold text-dark mb-0">Top Selling Product</h2>
                </div>
                <a href="{{ route('frontend.products.index') }}"
                    class="text-dark text-decoration-none fw-bold letter-spacing-1 text-uppercase pb-1 border-bottom border-dark d-none d-md-block hover-gold transition"
                    style="font-size: 0.8rem;">View All <i class="bi bi-arrow-right ms-1"></i></a>
            </div>

            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-md-4 mobile-swipeable">
                @forelse($topselling->take(8) as $product)
                    <div class="col">
                        <x-product-card :product="$product" />
                    </div>
                @empty
                    <div class="col-12 text-center py-5 text-muted font-serif w-100">
                        <i class="bi bi-gem fs-1 d-block mb-3 text-secondary opacity-50"></i>
                        <p>Our exclusive collection is being curated. Check back soon.</p>
                    </div>
                @endforelse
            </div>

            <div class="text-center mt-5 d-md-none">
                <a href="{{ route('frontend.products.index') }}"
                    class="btn btn-outline-dark rounded-0 px-5 py-3 font-serif text-uppercase letter-spacing-1 w-100">View
                    All Pieces</a>
            </div>
        </div>
    </div>
    <!-- Testimonial Section -->
    {{-- <div class="bg-white py-5 border-top border-bottom">
        <div class="container py-md-5 text-center">
            <span class="text-secondary fw-bold text-uppercase letter-spacing-2 mb-3 d-block font-serif"
                style="font-size: 0.75rem;">Client Experiences</span>
            <h2 class="font-serif display-6 fw-bold text-dark mb-5">Words From Our Patrons</h2>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000"
                        data-bs-pause="hover">
                        <div class="carousel-inner pb-5">
                            <div class="carousel-item active">
                                <div class="px-4">
                                    <i class="bi bi-quote fs-1 text-secondary opacity-25 mb-4 d-block"></i>
                                    <p class="fs-4 font-serif text-dark fst-italic mb-4 lh-lg">
                                        "The craftsmanship is absolutely breathtaking. My engagement ring from DOPE JEWELLS
                                        constantly receives compliments. It's more than jewelry; it's a piece of art."
                                    </p>
                                    <div class="d-flex align-items-center justify-content-center gap-3">
                                        <div class="vr h-25px text-secondary"></div>
                                        <h6
                                            class="fw-bold font-serif text-uppercase letter-spacing-1 mb-0 small text-secondary">
                                            - Sarah L., New York</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="px-4">
                                    <i class="bi bi-quote fs-1 text-secondary opacity-25 mb-4 d-block"></i>
                                    <p class="fs-4 font-serif text-dark fst-italic mb-4 lh-lg">
                                        "Exceptional service and unparalleled quality. The bespoke necklace I commissioned
                                        exceeded all my expectations. True masters of their craft."
                                    </p>
                                    <div class="d-flex align-items-center justify-content-center gap-3">
                                        <div class="vr h-25px text-secondary"></div>
                                        <h6
                                            class="fw-bold font-serif text-uppercase letter-spacing-1 mb-0 small text-secondary">
                                            - Eleanor R., London</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="px-4">
                                    <i class="bi bi-quote fs-1 text-secondary opacity-25 mb-4 d-block"></i>
                                    <p class="fs-4 font-serif text-dark fst-italic mb-4 lh-lg">
                                        "From the moment you hold their pieces, you feel the weight of quality. A seamless
                                        experience from selection to delivery."
                                    </p>
                                    <div class="d-flex align-items-center justify-content-center gap-3">
                                        <div class="vr h-25px text-secondary"></div>
                                        <h6
                                            class="fw-bold font-serif text-uppercase letter-spacing-1 mb-0 small text-secondary">
                                            - Michael V., Paris</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-indicators mb-0" style="bottom: 0;">
                            <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="0"
                                class="active border-0 bg-dark opacity-25" style="width: 30px; height: 2px;"
                                aria-current="true" aria-label="Slide 1"></button>
                            <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="1"
                                class="border-0 bg-dark opacity-25" style="width: 30px; height: 2px;"
                                aria-label="Slide 2"></button>
                            <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="2"
                                class="border-0 bg-dark opacity-25" style="width: 30px; height: 2px;"
                                aria-label="Slide 3"></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
     --}}

    @php
        $section = $pagesection->sections->get(3);
    @endphp
    @if ($section)
        <div class="row g-4 px-5">
            @php $testimonials = $section->content['testimonials'] ?? []; @endphp
            @foreach ($testimonials as $t)
                <div class="col-md-4">
                    <div class="testimonial-card p-4 h-100 border rounded-4 bg-white shadow-sm">
                        <div class="text-warning mb-3">
                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                class="bi bi-star-fill"></i>
                        </div>
                        <p class="text-muted font-italic mb-4">"{{ $t['text'] }}"</p>
                        <div class="d-flex align-items-center gap-3">
                            <div class="flex-shrink-0 bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                style="width: 40px; height: 40px;">
                                {{ strtoupper(substr($t['name'], 0, 1)) }}
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">{{ $t['name'] }}</h6>
                                <small class="text-muted">{{ $t['title'] }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif




    <!-- Latest from Journal -->
    <div class="container py-5 mb-md-5">
        <div class="text-center mb-5 pb-2">
            <span class="text-secondary fw-bold text-uppercase letter-spacing-2 mb-3 d-block font-serif"
                style="font-size: 0.75rem;">The Journal</span>
            <h2 class="font-serif display-6 fw-bold text-dark">Latest Stories</h2>
        </div>

        <div class="row g-4">
            @foreach ($blogPosts as $post)
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 rounded-0 h-100 group p-3">
                        <div class="overflow-hidden mb-3">
                            <a href="{{ route('frontend.blog.show', $post->slug) }}">
                                <img src="{{ Storage::url($post->featured_image) }}"
                                    class="card-img-top rounded-0 transition group-hover-zoom" alt="{{ $post->title }}"
                                    style="height: 250px; object-fit: cover;">
                            </a>
                        </div>
                        <div class="card-body p-0">
                            <div
                                class="d-flex align-items-center gap-2 mb-2 text-muted small text-uppercase letter-spacing-1 fw-bold">
                                <span>{{ $post->category->name }}</span>
                                <span class="vr" style="height: 10px;"></span>
                                <span>{{ $post->published_at->format('M d, Y') }}</span>
                            </div>
                            <h5 class="font-serif fw-bold mb-3">
                                <a href="{{ route('frontend.blog.show', $post->slug) }}"
                                    class="text-dark text-decoration-none hover-secondary transition">{{ $post->title }}</a>
                            </h5>
                            <p class="text-muted small font-serif mb-3 line-clamp-2">{{ $post->summary }}</p>
                            <a href="{{ route('frontend.blog.show', $post->slug) }}"
                                class="text-dark text-decoration-none small fw-bold text-uppercase letter-spacing-1 pb-1 border-bottom border-dark hover-gold transition">Read
                                More</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('frontend.blog.index') }}"
                class="btn btn-outline-dark rounded-0 px-5 py-3 font-serif text-uppercase letter-spacing-1 hover-gold transition">View
                All Stories</a>
        </div>
    </div>

    <style>
        .collection-img {
            transition: transform 1.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .collection-card:hover .collection-img {
            transform: scale(1.08);
        }

        .collection-card:hover .collection-overlay {
            opacity: 0.4 !important;
        }

        .insta-card:hover .insta-overlay {
            opacity: 0.5 !important;
            cursor: pointer;
        }

        .hover-zoom {
            transition: transform 0.4s ease;
        }

        .hover-zoom:hover {
            transform: translateY(-8px);
        }

        /* Mobile Swipeable Row */
        @media (max-width: 767.98px) {
            .mobile-swipeable {
                flex-wrap: nowrap;
                overflow-x: auto;
                padding-bottom: 1.5rem;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
                /* Firefox */
                margin-left: -0.75rem;
                margin-right: -0.75rem;
                padding-left: 0.75rem;
            }

            .mobile-swipeable::-webkit-scrollbar {
                display: none;
                /* Chrome/Safari/Opera */
            }

            .mobile-swipeable .col {
                flex: 0 0 80%;
                /* Show 80% of a card */
                max-width: 80%;
            }

            .mobile-swipeable::after {
                content: '';
                flex: 0 0 1rem;
                /* Spacer at the end */
            }
        }

        /* Simple Fade In Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            opacity: 0;
            animation: fadeIn 1.2s cubic-bezier(0.25, 0.8, 0.25, 1) forwards;
        }

        /* Hover gold text util */
        .hover-gold {
            transition: color 0.3s ease;
        }

        .hover-gold:hover {
            color: var(--secondary-color) !important;
        }

        /* Mobile Responsive Adjustments */
        @media (max-width: 767.98px) {
            .hero-responsive {
                /* min-height: 70vh !important; */
            }

            .hero-title-responsive {
                font-size: 2.5rem !important;
            }

            .display-5 {
                font-size: 2rem !important;
            }

            .display-6 {
                font-size: 1.75rem !important;
            }

            .vh-100 {
                height: auto !important;
                min-height: 80vh;
            }
        }
    </style>
@endsection
