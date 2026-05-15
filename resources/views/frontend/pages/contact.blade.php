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
    <!-- Premium Page Header -->
   

    <div class="bg-light ">
        <div class="container py-lg-5">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="card border-0 shadow-sm rounded-0 overflow-hidden">
                        <div class="row g-0">
                            <!-- Left Sidebar: Contact Info -->
                            <div class="col-lg-5 bg-dark text-white p-5 d-flex flex-column justify-content-between" style="background-color: #1a1a1a !important;">
                                <div>
                                    <h2 class="font-serif fw-bold mb-4" style="color: var(--secondary-color);">Get in Touch</h2>
                                    <p class="text-white-50 mb-5">Visit our boutique or reach out to our concierge for personalized assistance with your high jewelry selection.</p>
                                    
                                    <div class="d-flex align-items-center mb-4">
                                        <div class="bg-white bg-opacity-10 p-3 rounded-0 me-3">
                                            <i class="bi bi-geo-alt text-secondary fs-4"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1 fw-bold">Our Boutique</h6>
                                            <p class="mb-0 small text-white-50">{{ $setting->store_address ?? '123 Luxury Lane, Mayfair, London, UK' }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex align-items-center mb-4">
                                        <div class="bg-white bg-opacity-10 p-3 rounded-0 me-3">
                                            <i class="bi bi-telephone text-secondary fs-4"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1 fw-bold">Concierge</h6>
                                            <p class="mb-0 small text-white-50">{{ $setting->phone_number ?? '+44 20 7946 0000' }}</p>
                                        </div>
                                    </div>

                                    @if(!empty($setting->whatsapp_number))
                                    <div class="d-flex align-items-center mb-4">
                                        <div class="bg-white bg-opacity-10 p-3 rounded-0 me-3">
                                            <i class="bi bi-whatsapp text-secondary fs-4"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1 fw-bold">WhatsApp</h6>
                                            <p class="mb-0 small text-white-50">{{ $setting->whatsapp_number }}</p>
                                        </div>
                                    </div>
                                    @endif
                                    
                                    <div class="d-flex align-items-center mb-4">
                                        <div class="bg-white bg-opacity-10 p-3 rounded-0 me-3">
                                            <i class="bi bi-envelope text-secondary fs-4"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1 fw-bold">Email</h6>
                                            <p class="mb-0 small text-white-50">{{ $setting->support_email ?? 'concierge@dopejewells.com' }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="pt-5 border-top border-white border-opacity-10">
                                    <h6 class="small fw-bold text-uppercase tracking-wider mb-3">Follow Our Journey</h6>
                                    <div class="d-flex gap-3">
                                        @if(!empty($setting->instagram_url))
                                            <a href="{{ $setting->instagram_url }}" target="_blank" class="text-white hover-secondary transition"><i class="bi bi-instagram fs-5"></i></a>
                                        @endif
                                        @if(!empty($setting->facebook_url))
                                            <a href="{{ $setting->facebook_url }}" target="_blank" class="text-white hover-secondary transition"><i class="bi bi-facebook fs-5"></i></a>
                                        @endif
                                        @if(!empty($setting->pinterest_url))
                                            <a href="{{ $setting->pinterest_url }}" target="_blank" class="text-white hover-secondary transition"><i class="bi bi-pinterest fs-5"></i></a>
                                        @endif
                                        @if(!empty($setting->twitter_url))
                                            <a href="{{ $setting->twitter_url }}" target="_blank" class="text-white hover-secondary transition"><i class="bi bi-twitter-x fs-5"></i></a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Right Side: Contact Form -->
                            <div class="col-lg-7 bg-white p-5">
                                <h3 class="font-serif fw-bold mb-4">Send an Inquiry</h3>
                                <p class="text-muted small mb-4">Our artisans and specialists are ready to help you find or create your perfect piece. Fill out the form below and we will get back to you within 24 hours.</p>
                                
                                <form action="{{ route('frontend.inquiry.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="type" value="contact">
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold text-uppercase">First Name</label>
                                            <input type="text" name="name" class="form-control rounded-0 border-light bg-light py-2" placeholder="First Name" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold text-uppercase">Last Name</label>
                                            <input type="text" name="last_name" class="form-control rounded-0 border-light bg-light py-2" placeholder="Last Name">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label small fw-bold text-uppercase">Email Address</label>
                                            <input type="email" name="email" class="form-control rounded-0 border-light bg-light py-2" placeholder="Email Address" required>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label small fw-bold text-uppercase">Phone Number</label>
                                            <input type="text" name="phone" class="form-control rounded-0 border-light bg-light py-2" placeholder="Phone Number" required>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label small fw-bold text-uppercase">Subject</label>
                                            <input type="text" name="subject" class="form-control rounded-0 border-light bg-light py-2" placeholder="Subject" required>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label small fw-bold text-uppercase">Message</label>
                                            <textarea name="message" class="form-control rounded-0 border-light bg-light py-2" rows="5" placeholder="Message" required></textarea>
                                        </div>
                                        <div class="col-12 pt-3">
                                            <button type="submit" class="btn btn-dark rounded-0 px-5 py-3 w-100 fw-bold text-uppercase tracking-wider" style="background-color: #1a1a1a;">Send Message</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
