@php
    $isHome = request()->routeIs('home');
    $navClass = 'bg-white shadow-sm transition-medium'; 
@endphp

<header id="main-header" class="bg-white border-bottom transition-medium">
    <!-- Top Row: Logo, Search, Actions -->
    <div class="container py-2 py-lg-3">
        <div class="row align-items-center g-2 g-lg-3">
            <!-- Mobile Menu Toggle (Left on Mobile) -->
            <div class="col-auto d-lg-none">
                <button class="btn btn-link text-dark p-1 border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-controls="mobileMenu">
                    <i class="bi bi-list fs-2"></i>
                </button>
            </div>

            <!-- Logo -->
            <div class="col col-lg-2 text-center text-lg-start">
                <a class="navbar-brand d-inline-block" href="{{ route('home') }}">
                    <img src="{{asset('/images/luxury/logo-dope.svg')}}" alt="dopejewells" style="max-height: 40px; width: auto;">
                </a>
            </div>

            <!-- Categories Dropdown (Desktop Only) -->
            <div class="col-auto d-none d-lg-block">
                <div class="dropdown">
                    <button class="btn btn-link text-dark text-decoration-none d-flex align-items-center gap-2 fw-bold px-2 py-1 border-0" type="button" id="categoriesDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-list fs-4"></i>
                        <span class="text-uppercase small letter-spacing-1">Categories</span>
                    </button>
                    <div class="dropdown-menu shadow-lg border-0 rounded-0 mt-2 py-0" aria-labelledby="categoriesDropdown" style="min-width: 250px;">
                        @foreach($headerCategories as $category)
                            <a class="dropdown-item py-3 border-bottom-light px-4 fw-medium text-dark hover-gold-bg transition d-flex justify-content-between align-items-center" href="{{ $category->slug ? route('frontend.category.show', $category->slug) : '#' }}">
                                {{ $category->name }}
                                <i class="bi bi-chevron-right small opacity-50"></i>
                            </a>
                        @endforeach
                        <a class="dropdown-item py-3 px-4 fw-bold text-center text-secondary small bg-light" href="{{ route('frontend.products.index') }}">View All Jewelry</a>
                    </div>
                </div>
            </div>

            <!-- Search Bar (Desktop: Full, Mobile: Toggle) -->
            <div class="col-lg-5 col-xl-6 d-none d-lg-block">
                <form action="{{ route('frontend.products.index') }}" method="GET" class="search-form-redesign">
                    <div class="input-group">
                        <input type="text" name="q" class="form-control rounded-start-pill border-2 border-end-0 border-dark px-4" placeholder="Search for anything..." value="{{ request('q') }}">
                        <button class="btn btn-dark rounded-end-pill px-4 border-2 border-dark" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>
            </div>

            <!-- User Actions -->
            <div class="col-auto col-lg-3 col-xl-2 ms-auto">
                <div class="d-flex align-items-center justify-content-end gap-2 gap-lg-4">
                    <!-- Mobile Search Toggle -->
                    <button class="btn btn-link text-dark d-lg-none p-1 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mobileSearch" aria-expanded="false">
                        <i class="bi bi-search fs-4"></i>
                    </button>

                    <!-- User Account -->
                    <div class="dropdown">
                        <a class="text-dark d-flex align-items-center gap-2 text-decoration-none hover-secondary transition" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person fs-4"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-0 mt-3 p-3" style="min-width: 250px;">
                            @auth('buyer')
                                <li class="p-2 border-bottom mb-3">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: 600;">
                                            {{ substr(Auth::guard('buyer')->user()->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-bold text-truncate" style="max-width: 150px;">{{ Auth::guard('buyer')->user()->name }}</h6>
                                            <small class="text-muted text-truncate d-block" style="max-width: 150px;">{{ Auth::guard('buyer')->user()->email }}</small>
                                        </div>
                                    </div>
                                </li>
                                <li><a class="dropdown-item py-2 hover-secondary" href="{{ route('customer.dashboard') }}">Dashboard</a></li>
                                <li><a class="dropdown-item py-2 hover-secondary" href="{{ route('frontend.wishlist.index') }}">My Wishlist</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 text-danger">Sign Out</button>
                                    </form>
                                </li>
                            @else
                                <li class="p-3 text-center">
                                    <h6 class="font-serif fw-bold mb-3">Welcome to DOPE</h6>
                                    <a href="{{ route('login') }}" class="btn btn-dark w-100 rounded-0 mb-2">Sign In</a>
                                    <p class="small text-muted mb-0">New here? <a href="{{ route('register') }}" class="text-secondary fw-bold">Register</a></p>
                                </li>
                            @endauth
                        </ul>
                    </div>

                    <!-- Wishlist (Hidden on mobile as it's in bottom nav) -->
                    <a class="text-dark position-relative hover-secondary transition d-none d-lg-block" href="{{ route('frontend.wishlist.index') }}" title="Wishlist">
                        <i class="bi bi-heart fs-4"></i>
                        @php 
                            $wishlistCustomerId = Auth::guard('buyer')->id() ?: session('guest_customer_id');
                            $wishlistCount = $wishlistCustomerId ? \App\Models\WishlistItem::whereHas('wishlist', function($q) use ($wishlistCustomerId) { 
                                $q->where('customer_id', $wishlistCustomerId); 
                            })->count() : 0; 
                        @endphp
                        <span id="wishlist-count-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-circle bg-secondary text-dark border border-white {{ $wishlistCount > 0 ? '' : 'd-none' }}" style="font-size: 0.6rem; padding: 0.35em;">
                            {{ $wishlistCount }}
                        </span>
                    </a>

                    <!-- Cart -->
                    <a class="text-dark position-relative hover-secondary transition" href="{{ route('frontend.cart.index') }}" title="Cart">
                        <i class="bi bi-cart3 fs-4"></i>
                        @php 
                            $cartCustomerId = Auth::guard('buyer')->id() ?: session('guest_customer_id');
                            $cartCount = $cartCustomerId ? \App\Models\CartItem::whereHas('cart', function($q) use ($cartCustomerId) { 
                                $q->where('customer_id', $cartCustomerId); 
                            })->count() : 0; 
                        @endphp
                        <span id="cart-count-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-circle bg-secondary text-dark border border-white {{ $cartCount > 0 ? '' : 'd-none' }}" style="font-size: 0.6rem; padding: 0.35em;">
                            {{ $cartCount }}
                        </span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Mobile Search Collapse -->
        <div class="collapse d-lg-none mt-2" id="mobileSearch">
            <form action="{{ route('frontend.products.index') }}" method="GET" class="search-form-redesign pb-2">
                <div class="input-group">
                    <input type="text" name="q" class="form-control rounded-start-pill border-2 border-end-0 border-dark px-4" placeholder="Search..." value="{{ request('q') }}">
                    <button class="btn btn-dark rounded-end-pill px-4 border-2 border-dark" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Desktop Bottom Row: Secondary Navigation -->
    <nav class="secondary-nav bg-white border-top py-2 d-none d-lg-block">
        <div class="container">
            <ul class="nav justify-content-center gap-4">
                <li class="nav-item">
                    <a class="nav-link text-uppercase small fw-bold letter-spacing-1 {{ request()->routeIs('home') ? 'text-secondary' : 'text-dark' }}" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-uppercase small fw-bold letter-spacing-1 {{ request()->routeIs('frontend.products.index') ? 'text-secondary' : 'text-dark' }}" href="{{ route('frontend.products.index') }}">Collections</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-uppercase small fw-bold letter-spacing-1 {{ request()->routeIs('frontend.blog.index') ? 'text-secondary' : 'text-dark' }}" href="{{ route('frontend.blog.index') }}">Journal</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-uppercase small fw-bold letter-spacing-1 {{ request()->routeIs('frontend.pages.about') ? 'text-secondary' : 'text-dark' }}" href="{{ route('frontend.pages.show','about-us') }}">Our Heritage</a>

                </li>
                <li class="nav-item">
                    <a class="nav-link text-uppercase small fw-bold letter-spacing-1 {{ request()->routeIs('frontend.contact') ? 'text-secondary' : 'text-dark' }}" href="{{ route('frontend.contact') }}">Contact</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-uppercase small fw-bold letter-spacing-1 {{ request()->routeIs('frontend.customize') ? 'text-secondary' : 'text-dark' }}" href="{{ route('frontend.customize') }}">
                        <i class="bi bi-pencil-square me-1"></i> Customize
                    </a>
                </li>
            </ul>
        </div>
    </nav>
</header>

<!-- Mobile Offcanvas Menu -->
<div class="offcanvas offcanvas-start border-0" tabindex="-1" id="mobileMenu" aria-labelledby="mobileMenuLabel">
    <div class="offcanvas-header border-bottom py-4">
        <h5 class="offcanvas-title font-serif fw-bold" id="mobileMenuLabel">MENU</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0">
        <!-- Shop Categories Accordion -->
        <div class="accordion accordion-flush" id="categoriesAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-bold text-uppercase py-3 letter-spacing-1" type="button" data-bs-toggle="collapse" data-bs-target="#flush-categories">
                        Shop by Category
                    </button>
                </h2>
                <div id="flush-categories" class="accordion-collapse collapse" data-bs-parent="#categoriesAccordion">
                    <div class="accordion-body p-0">
                        <ul class="list-unstyled">
                            @foreach($headerCategories as $category)
                                <li>
                                    <a class="d-block py-3 px-4 text-dark text-decoration-none border-bottom-light hover-gold-bg transition" href="{{ $category->slug ? route('frontend.category.show', $category->slug) : '#' }}">
                                        {{ $category->name }}
                                    </a>
                                </li>
                            @endforeach
                            <li>
                                <a class="d-block py-3 px-4 text-secondary fw-bold text-decoration-none bg-light" href="{{ route('frontend.products.index') }}">View All Jewelry</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation Links -->
        <ul class="list-unstyled p-0 mb-0">
            <li>
                <a class="d-block py-3 px-4 fw-bold text-uppercase letter-spacing-1 text-dark text-decoration-none border-bottom-light" href="{{ route('home') }}">Home</a>
            </li>
            <li>
                <a class="d-block py-3 px-4 fw-bold text-uppercase letter-spacing-1 text-dark text-decoration-none border-bottom-light" href="{{ route('frontend.products.index') }}">Collections</a>
            </li>
            <li>
                <a class="d-block py-3 px-4 fw-bold text-uppercase letter-spacing-1 text-dark text-decoration-none border-bottom-light" href="{{ route('frontend.blog.index') }}">Journal</a>
            </li>
            <li>
                <a class="d-block py-3 px-4 fw-bold text-uppercase letter-spacing-1 text-dark text-decoration-none border-bottom-light" href="{{ route('frontend.about') }}">Our Heritage</a>
            </li>
            <li>
                <a class="d-block py-3 px-4 fw-bold text-uppercase letter-spacing-1 text-dark text-decoration-none border-bottom-light" href="{{ route('frontend.contact') }}">Contact</a>
            </li>
            <li>
                <a class="d-block py-3 px-4 fw-bold text-uppercase letter-spacing-1 text-dark text-decoration-none border-bottom-light" href="{{ route('frontend.customize') }}">
                    <i class="bi bi-pencil-square me-2 text-secondary"></i>Customize Your Own
                </a>
            </li>
        </ul>

        <!-- Account Links for Mobile (If not in bottom nav) -->
        <div class="bg-light p-4 mt-auto">
            @auth('buyer')
                <p class="small text-muted mb-3 text-uppercase fw-bold letter-spacing-1">Logged in as</p>
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: 600;">
                        {{ substr(Auth::guard('buyer')->user()->name, 0, 1) }}
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">{{ Auth::guard('buyer')->user()->name }}</h6>
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('mobile-logout-form').submit();" class="small text-danger text-decoration-none">Sign Out</a>
                        <form id="mobile-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn btn-dark w-100 rounded-0 mb-3 py-3">SIGN IN</a>
                <p class="text-center small text-muted">New customer? <a href="{{ route('register') }}" class="text-secondary fw-bold">Register here</a></p>
            @endauth
        </div>
    </div>
</div>

<style>
    /* Etsy Style Redesign Styles */
    .search-form-redesign .input-group {
        border-radius: 50rem;
        background-color: #f4f4f4;
        transition: var(--transition-medium);
    }
    .search-form-redesign .form-control {
        background-color: transparent;
        border-color: #222 !important;
        height: 40px;
        font-size: 0.9rem;
    }
    @media (min-width: 992px) {
        .search-form-redesign .form-control {
            height: 48px;
            font-size: 1rem;
        }
    }
    .search-form-redesign .form-control:focus {
        background-color: #fff;
        box-shadow: 0 0 0 4px rgba(0,0,0,0.05);
    }
    .search-form-redesign .btn-dark {
        background-color: #222;
        border-color: #222 !important;
        height: 40px;
    }
    @media (min-width: 992px) {
        .search-form-redesign .btn-dark {
            height: 48px;
        }
    }
    .search-form-redesign .btn-dark:hover {
        background-color: #000;
    }
    
    .secondary-nav .nav-link {
        padding: 0.5rem 0;
        transition: var(--transition-medium);
        position: relative;
    }
    .secondary-nav .nav-link::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        height: 2px;
        background-color: var(--secondary-color);
        transition: var(--transition-medium);
    }
    .secondary-nav .nav-link:hover::after,
    .secondary-nav .nav-link.text-secondary::after {
        width: 100%;
    }
    .secondary-nav .nav-link:hover {
        color: var(--secondary-color) !important;
    }

    .border-bottom-light {
        border-bottom: 1px solid rgba(0,0,0,0.05);
    }
    .hover-gold-bg:hover {
        background-color: rgba(212, 175, 55, 0.05) !important;
        color: var(--secondary-color) !important;
    }

    /* Utility classes for Etsy Layout */
    .rounded-start-pill { border-top-left-radius: 50rem !important; border-bottom-left-radius: 50rem !important; }
    .rounded-end-pill { border-top-right-radius: 50rem !important; border-bottom-right-radius: 50rem !important; }
    
    .offcanvas {
        width: 85% !important;
        max-width: 320px !important;
    }
</style>
