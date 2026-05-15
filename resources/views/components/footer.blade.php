<footer class="text-white pt-5 pb-4 mt-5" style="background-color: var(--primary-color);">
    <div class="container pt-4">
        <div class="row gx-5 gy-5 mb-5 justify-content-between">
            
            <!-- Company Info & Brand Story Snippet -->
            <div class="col-lg-4 col-md-12 pe-lg-5">
                <a class="navbar-brand d-inline-flex align-items-center gap-1 mb-4" href="{{ route('home') }}">
                   @if(!empty($setting->logo_light))
                        <img src="{{ asset($setting->logo_light) }}" class="py-2 px-4" style="background: whitesmoke; max-height: 60px;">
                   @else
                        <img src="{{ asset('/images/luxury/logo-dope.svg') }}" class="py-2 px-4" style="background: whitesmoke;">
                   @endif
                </a>
               
                <p class="mb-4 font-serif text-white-50" style="font-size: 0.95rem; line-height: 1.8;">
                    {{ $setting->site_description ?? 'Crafting timeless elegance and sustainable luxury since inception. Our journey is defined by precision, certified quality, and the pursuit of perfection in every piece.' }}
                </p>
                
                <div class="d-flex gap-3 mt-4">
                    @if(!empty($setting->instagram_url))
                        <a href="{{ $setting->instagram_url }}" target="_blank" class="btn btn-outline-light rounded-circle d-flex align-items-center justify-content-center hover-gold transition" style="width: 40px; height: 40px; border-color: rgba(255,255,255,0.2);"><i class="bi bi-instagram"></i></a>
                    @endif
                    @if(!empty($setting->facebook_url))
                        <a href="{{ $setting->facebook_url }}" target="_blank" class="btn btn-outline-light rounded-circle d-flex align-items-center justify-content-center hover-gold transition" style="width: 40px; height: 40px; border-color: rgba(255,255,255,0.2);"><i class="bi bi-facebook"></i></a>
                    @endif
                    @if(!empty($setting->pinterest_url))
                        <a href="{{ $setting->pinterest_url }}" target="_blank" class="btn btn-outline-light rounded-circle d-flex align-items-center justify-content-center hover-gold transition" style="width: 40px; height: 40px; border-color: rgba(255,255,255,0.2);"><i class="bi bi-pinterest"></i></a>
                    @endif
                    @if(!empty($setting->twitter_url))
                        <a href="{{ $setting->twitter_url }}" target="_blank" class="btn btn-outline-light rounded-circle d-flex align-items-center justify-content-center hover-gold transition" style="width: 40px; height: 40px; border-color: rgba(255,255,255,0.2);"><i class="bi bi-twitter-x"></i></a>
                    @endif
                    @if(!empty($setting->youtube_url))
                        <a href="{{ $setting->youtube_url }}" target="_blank" class="btn btn-outline-light rounded-circle d-flex align-items-center justify-content-center hover-gold transition" style="width: 40px; height: 40px; border-color: rgba(255,255,255,0.2);"><i class="bi bi-youtube"></i></a>
                    @endif
                </div>
            </div>

            <!-- Shop Collections -->
            <div class="col-lg-2 col-md-4 col-6">
                <h6 class="text-uppercase fw-bold letter-spacing-1 mb-4" style="color: var(--secondary-color); font-size: 0.85rem;">Collections</h6>
                <ul class="list-unstyled mb-0 d-flex flex-column gap-3">
                    <li><a href="{{ route('frontend.products.index') }}" class="text-white-50 text-decoration-none hover-gold transition font-serif">All Jewelry</a></li>

                    @foreach ($headerCategories as $category)

                    <li><a href="{{ $category->slug ? route('frontend.category.show', $category->slug) : '#' }}" class="text-white-50 text-decoration-none hover-gold transition font-serif">{{$category->name ?? ''}}</a></li>
                    
                    @endforeach
                   
                </ul>
            </div>

            <!-- Customer Care -->
            <div class="col-lg-2 col-md-4 col-6">
                <h6 class="text-uppercase fw-bold letter-spacing-1 mb-4" style="color: var(--secondary-color); font-size: 0.85rem;">Customer Care</h6>
                <ul class="list-unstyled mb-0 d-flex flex-column gap-3">
                    <li><a href="{{ route('frontend.pages.show','about-us') }}" class="text-white-50 text-decoration-none hover-gold transition font-serif">Our Story</a></li>
                    <li><a href="{{ route('frontend.blog.index') }}" class="text-white-50 text-decoration-none hover-gold transition font-serif">The Journal</a></li>
                    <li><a href="{{ route('frontend.contact') }}" class="text-white-50 text-decoration-none hover-gold transition font-serif">Contact Us</a></li>
                    <li><a href="{{ route('frontend.customize') }}" class="text-white-50 text-decoration-none hover-gold transition font-serif">Customize Your Own</a></li>
                   
                </ul>
            </div>

            <!-- Newsletter -->
            <div class="col-lg-2 col-md-4 col-6">
                <h6 class="text-uppercase fw-bold letter-spacing-1 mb-4" style="color: var(--secondary-color); font-size: 0.85rem;">The Dope Insider</h6>
                <p class="text-white-50 font-serif mb-4" style="font-size: 0.9rem;">Sign up to receive exclusive offers, new collection previews, and styling inspiration.</p>
                <form class="d-flex position-relative">
                    <input type="email" class="form-control rounded-0 bg-transparent text-white border-top-0 border-end-0 border-start-0 border-bottom px-0 shadow-none footer-input" placeholder="Email Address" aria-label="Email Address" required style="border-color: rgba(255,255,255,0.3) !important;">
                    <button class="btn btn-link text-white position-absolute end-0 p-0 hover-gold transition" type="submit" style="top: 50%; transform: translateY(-50%); text-decoration: none;">
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>

        <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">

        <div class="row align-items-center py-2">
            <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                <small class="text-white-50 font-serif">&copy; {{ date('Y') }} DOPE JEWELLS. All rights reserved.</small>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <small class="d-flex gap-4 justify-content-center justify-content-md-end font-serif">
                    <a href="{{ route('frontend.pages.show', 'privacy-policy') }}" class="text-white-50 text-decoration-none hover-gold transition">Privacy Policy</a>
                    <a href="{{ route('frontend.pages.show','return-refund-policy') }}" class="text-white-50 text-decoration-none hover-gold transition">Terms of Service</a>
                </small>
            </div>
        </div>
    </div>
</footer>

<style>
    .hover-gold:hover {
        color: var(--secondary-color) !important;
        border-color: var(--secondary-color) !important;
    }
    
    .footer-input:focus {
        box-shadow: none !important;
        border-color: var(--secondary-color) !important;
    }
    
    .footer-input::placeholder {
        color: rgba(255,255,255,0.4);
        font-family: var(--font-serif);
    }
</style>





