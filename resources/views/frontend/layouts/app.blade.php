<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'dopejewells')</title>
    <meta name="description" content="@yield('meta_description', 'Discover premium handcrafted jewellery at DOPE JEWELLS. Explore timeless designs in gold, diamond, and bespoke collections crafted with precision, elegance, and certified quality.')">
    <meta name="keywords" content="@yield('meta_keywords', 'DOPE JEWELLS, luxury jewellery, gold jewellery, diamond jewellery, handcrafted jewellery, bridal jewellery, custom jewellery, certified jewellery, fine jewellery India')">

     @yield('schema_markup')

    <!-- Google Fonts: Playfair Display & Montserrat -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&display=swap" rel="stylesheet">
    <link rel="icon" href="{{asset('/images/favicon.png')}}" sizes="32x32"/>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Global CSS Variables & Overrides -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    @stack('styles')
</head>
<body>

    <!-- Header Component -->
    <x-header />

    <!-- Main Content Area -->
    <main>
        @if(session('success'))
            <div class="container mt-3">
                <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm border-0" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="container mt-3">
                <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm border-0" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer Component -->
    <x-footer />

    <!-- Mobile Bottom Navigation Bar -->
    <div class="mobile-bottom-nav d-md-none position-fixed bottom-0 start-0 w-100 bg-white border-top shadow-lg z-3 transition-medium pb-safe">
        <ul class="nav justify-content-around py-2 m-0 w-100">
            <li class="nav-item text-center flex-grow-1">
                <a class="nav-link {{ request()->routeIs('home') ? 'text-primary' : 'text-muted' }} p-1 d-flex flex-column align-items-center" href="{{ route('home') }}">
                    <i class="bi bi-house-door{{ request()->routeIs('home') ? '-fill' : '' }} fs-5 mb-1"></i>
                    <span class="fw-medium" style="font-size: 0.65rem; letter-spacing: 0.5px;">Home</span>
                </a>
            </li>
            <li class="nav-item text-center flex-grow-1">
                <a class="nav-link {{ request()->routeIs('frontend.products.*') || request()->routeIs('frontend.category.*') ? 'text-primary' : 'text-muted' }} p-1 d-flex flex-column align-items-center" href="{{ route('frontend.products.index') }}">
                    <i class="bi bi-gem fs-5 mb-1"></i>
                    <span class="fw-medium" style="font-size: 0.65rem; letter-spacing: 0.5px;">Shop</span>
                </a>
            </li>
            <li class="nav-item text-center flex-grow-1">
                <a class="nav-link {{ request()->routeIs('frontend.wishlist.*') ? 'text-primary' : 'text-muted' }} p-1 position-relative d-flex flex-column align-items-center" href="{{ route('frontend.wishlist.index') }}">
                    <i class="bi bi-heart{{ request()->routeIs('frontend.wishlist.*') ? '-fill' : '' }} fs-5 mb-1"></i>
                    <span class="fw-medium" style="font-size: 0.65rem; letter-spacing: 0.5px;">Wishlist</span>
                    @php 
                        $wishlistCustomerId = Auth::guard('buyer')->id() ?: session('guest_customer_id');
                        $wishlistCount = $wishlistCustomerId ? \App\Models\WishlistItem::whereHas('wishlist', function($q) use ($wishlistCustomerId) { 
                            $q->where('customer_id', $wishlistCustomerId); 
                        })->count() : 0; 
                    @endphp
                    <span id="mobile-wishlist-count" class="{{ $wishlistCount > 0 ? '' : 'd-none' }} position-absolute top-0 start-50 translate-middle-x ms-2 badge rounded-pill bg-primary" style="font-size: 0.55rem; padding: 0.25em 0.4em;">
                        {{ $wishlistCount }}
                    </span>
                </a>
            </li>
            <li class="nav-item text-center flex-grow-1">
                <a class="nav-link {{ request()->routeIs('frontend.cart.*') ? 'text-primary' : 'text-muted' }} p-1 position-relative d-flex flex-column align-items-center" href="{{ route('frontend.cart.index') }}">
                    <i class="bi bi-bag{{ request()->routeIs('frontend.cart.*') ? '-fill' : '' }} fs-5 mb-1"></i>
                    <span class="fw-medium" style="font-size: 0.65rem; letter-spacing: 0.5px;">Cart</span>
                    @php 
                        $cartCustomerId = Auth::guard('buyer')->id() ?: session('guest_customer_id');
                        $cartCount = $cartCustomerId ? \App\Models\CartItem::whereHas('cart', function($q) use ($cartCustomerId) { 
                            $q->where('customer_id', $cartCustomerId); 
                        })->count() : 0; 
                    @endphp
                    <span id="mobile-cart-count" class="{{ $cartCount > 0 ? '' : 'd-none' }} position-absolute top-0 start-50 translate-middle-x ms-2 badge rounded-pill bg-primary" style="font-size: 0.55rem; padding: 0.25em 0.4em;">
                        {{ $cartCount }}
                    </span>
                </a>
            </li>
            <li class="nav-item text-center flex-grow-1">
                <a class="nav-link text-muted p-1 d-flex flex-column align-items-center" href="{{ Auth::guard('buyer')->check() ? route('customer.dashboard') : route('login') }}">
                    <i class="bi bi-person{{ Auth::guard('buyer')->check() ? '-fill' : '' }} fs-5 mb-1"></i>
                    <span class="fw-medium" style="font-size: 0.65rem; letter-spacing: 0.5px;">Profile</span>
                </a>
            </li>
        </ul>
    </div>
    
    <style>
        /* Mobile padding adjustment */
        body { padding-bottom: 60px; }
        @media (min-width: 768px) { body { padding-bottom: 0; } }
        [data-bs-theme="dark"] .mobile-bottom-nav { background-color: var(--bg-dark) !important; border-top-color: rgba(255,255,255,0.05) !important; }
        .pb-safe { padding-bottom: env(safe-area-inset-bottom); }
    </style>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Global Theme Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const htmlElement = document.documentElement;
            const themeToggleBtn = document.getElementById('themeToggle');
            const themeIcon = document.getElementById('themeIcon');
            const mobileThemeToggleBtn = document.getElementById('mobileThemeToggle');
            const mobileThemeIcon = document.getElementById('mobileThemeIcon');

            // Check local storage for preference
            const savedTheme = localStorage.getItem('theme') || 'light';
            setTheme(savedTheme);

            function setTheme(theme) {
                htmlElement.setAttribute('data-bs-theme', theme);
                localStorage.setItem('theme', theme);
                
                const isDark = theme === 'dark';
                
                if (themeIcon) {
                    themeIcon.className = isDark ? 'bi bi-sun fs-5' : 'bi bi-moon-stars fs-5';
                }
                if (mobileThemeIcon) {
                    mobileThemeIcon.className = isDark ? 'bi bi-sun me-2' : 'bi bi-moon-stars me-2';
                }
            }

            if (themeToggleBtn) {
                themeToggleBtn.addEventListener('click', () => {
                    const currentTheme = htmlElement.getAttribute('data-bs-theme');
                    setTheme(currentTheme === 'dark' ? 'light' : 'dark');
                });
            }

            if (mobileThemeToggleBtn) {
                mobileThemeToggleBtn.addEventListener('click', () => {
                    const currentTheme = htmlElement.getAttribute('data-bs-theme');
                    setTheme(currentTheme === 'dark' ? 'light' : 'dark');
                });
            }

            // Global Function to update counts
            window.updateCounts = function(type, count) {
                if (type === 'wishlist') {
                    const desktopBadge = document.getElementById('wishlist-count-badge');
                    const mobileBadge = document.getElementById('mobile-wishlist-count');
                    
                    if (desktopBadge) {
                        if (count > 0) {
                            desktopBadge.innerText = count;
                            desktopBadge.classList.remove('d-none');
                        } else {
                            desktopBadge.classList.add('d-none');
                        }
                    }
                    if (mobileBadge) {
                        if (count > 0) {
                            mobileBadge.innerText = count;
                            mobileBadge.classList.remove('d-none');
                        } else {
                            mobileBadge.classList.add('d-none');
                        }
                    }
                } else if (type === 'cart') {
                    const desktopBadge = document.getElementById('cart-count-badge');
                    const mobileBadge = document.getElementById('mobile-cart-count');
                    
                    if (desktopBadge) {
                        if (count > 0) {
                            desktopBadge.innerText = count;
                            desktopBadge.classList.remove('d-none');
                        } else {
                            desktopBadge.classList.add('d-none');
                        }
                    }
                    if (mobileBadge) {
                        if (count > 0) {
                            mobileBadge.innerText = count;
                            mobileBadge.classList.remove('d-none');
                        } else {
                            mobileBadge.classList.add('d-none');
                        }
                    }
                }
            };

            // AJAX Wishlist Toggle Global Logic
            document.body.addEventListener('click', function(e) {
                const toggle = e.target.closest('.wishlist-toggle');
                if (toggle) {
                    e.preventDefault();
                    const productId = toggle.getAttribute('data-product-id');
                    const icon = toggle.querySelector('.bi');
                    
                    fetch("{{ route('frontend.wishlist.toggle') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ product_id: productId })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data && data.status === 'success') {
                            // Toggle icon classes
                            if (data.action === 'added') {
                                icon.classList.remove('bi-heart');
                                icon.classList.add('bi-heart-fill');
                                if (!toggle.classList.contains('p-0')) { // product-card or detail button
                                    toggle.classList.remove('btn-light');
                                    toggle.classList.add('btn-danger');
                                } else { // list view button
                                    toggle.classList.remove('text-muted');
                                    toggle.classList.add('text-danger');
                                }
                                toggle.setAttribute('title', 'Remove from Wishlist');
                            } else {
                                icon.classList.remove('bi-heart-fill');
                                icon.classList.add('bi-heart');
                                if (!toggle.classList.contains('p-0')) {
                                    toggle.classList.remove('btn-danger');
                                    toggle.classList.add('btn-light');
                                } else {
                                    toggle.classList.remove('text-danger');
                                    toggle.classList.add('text-muted');
                                }
                                toggle.setAttribute('title', 'Add to Wishlist');
                            }
                            
                            // Update counts
                            updateCounts('wishlist', data.count);
                        }
                    })
                    .catch(error => console.error('Error:', error));
                }
            });

            // AJAX Add to Cart Global Logic
            document.body.addEventListener('submit', function(e) {
                if (e.target.matches('form[action*="/cart/add"]')) {
                    e.preventDefault();
                    const form = e.target;
                    const formData = new FormData(form);
                    const btn = form.querySelector('.btn-add-cart') || form.querySelector('button[type="submit"]');
                    const originalHtml = btn ? btn.innerHTML : '';

                    if (btn) {
                        btn.innerHTML = '<div class="spinner-border spinner-border-sm" role="status"></div> Adding...';
                        btn.disabled = true;
                    }

                    fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (btn) {
                            btn.innerHTML = originalHtml;
                            btn.disabled = false;
                        }

                        if (data.status === 'success') {
                            updateCounts('cart', data.count);
                            // Optional: Show a toast or small notification
                            alert(data.message); // Replace with a better toast if available
                        } else {
                            alert(data.message || 'Something went wrong');
                        }
                    })
                    .catch(error => {
                        if (btn) {
                            btn.innerHTML = originalHtml;
                            btn.disabled = false;
                        }
                        console.error('Error:', error);
                    });
                }
            });
        });

    </script>
    @include('components.whatsapp-sticky')
    @stack('scripts')
</body>
</html>
