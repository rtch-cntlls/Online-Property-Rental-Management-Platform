@extends('layouts.guest')
@section('title', 'Home - Premium Rental Marketplace')
@section('content')
@include('components.sweetAlert')

<section class="position-relative d-flex align-items-center overflow-hidden py-5">
    <div class="position-absolute hero-bg">
        <div class="position-absolute inset-0 w-100 h-100 hero-overlay"></div>
    </div>
    <div class="position-absolute rounded-circle animate-glow pointer-events-none hero-glow-1"></div>
    <div class="position-absolute rounded-circle animate-glow pointer-events-none hero-glow-2"></div>
    <div class="container position-relative hero-container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 text-start">

                <h1 class="text-white fw-bold mb-4 tracking-tight mt-5 hero-title">
                    Find a place you'll love.<br>
                    <span class="hero-gradient-text">Or earn by hosting yours.</span>
                </h1>

                <p class="text-light opacity-85 mb-5 hero-subtitle">
                    Discover verified rentals, apartments, houses, condos, and rooms with secure booking. Built for a community where anyone can list their property or find their next home seamlessly.
                </p>

                <div class="d-flex flex-wrap align-items-center gap-3 mb-5">
                    <a href="#explore" class="btn btn-primary-custom btn-lg rounded-pill px-4 py-3 fw-semibold shadow-sm d-inline-flex align-items-center gap-2 hero-btn-text">
                        Explore Properties <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="{{ route('guest.upgrade.form') }}" class="btn btn-secondary-custom btn-lg rounded-pill px-4 py-3 fw-semibold d-inline-flex align-items-center gap-2 hero-btn-text">
                        Become a Host <i class="bi bi-house-add"></i>
                    </a>
                </div>

                <div class="row g-3 pt-2 text-light opacity-90 hero-trust-text">
                    <div class="col-6 col-sm-3 d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill text-orange hero-icon-color"></i>
                        <span class="fw-medium">Verified Listings</span>
                    </div>
                    <div class="col-6 col-sm-3 d-flex align-items-center gap-2">
                        <i class="bi bi-shield-lock-fill text-orange hero-icon-color"></i>
                        <span class="fw-medium">Secure Payments</span>
                    </div>
                    <div class="col-6 col-sm-3 d-flex align-items-center gap-2">
                        <i class="bi bi-lightning-charge-fill text-orange hero-icon-color"></i>
                        <span class="fw-medium">Instant Booking</span>
                    </div>
                    <div class="col-6 col-sm-3 d-flex align-items-center gap-2">
                        <i class="bi bi-person-badge-fill text-orange hero-icon-color"></i>
                        <span class="fw-medium">Identity Verified</span>
                    </div>
                </div>

            </div>
            <div class="col-lg-6 position-relative d-none d-lg-block">
                <div class="position-relative mx-auto hero-right-wrapper">
                    
                    <div class="position-absolute top-0 end-0 w-75 overflow-hidden rounded-4 shadow-lg image-hover-zoom hero-img-main">
                        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80" alt="Luxury Interior Villa" class="w-100 h-100 object-fit-cover">
                    </div>

                    <div class="position-absolute bottom-0 start-0 w-50 overflow-hidden rounded-4 shadow-lg image-hover-zoom animate-float-slow hero-img-sub-1">
                        <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=600&q=80" alt="Modern Living Room" class="w-100 h-100 object-fit-cover">
                    </div>

                    <div class="position-absolute top-50 start-0 translate-middle-y overflow-hidden rounded-circle shadow-lg image-hover-zoom animate-float-fast d-none d-xl-block hero-img-sub-2">
                        <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=400&q=80" alt="Modern Architectural Home" class="w-100 h-100 object-fit-cover">
                    </div>

                    <div class="position-absolute glass-badge rounded-pill px-3 py-2 d-flex align-items-center gap-2 animate-float-slow shadow-lg hero-badge-1">
                        <div class="bg-success rounded-circle d-flex align-items-center justify-content-center text-white hero-badge-icon-box">
                            <i class="bi bi-check"></i>
                        </div>
                        <div class="text-start">
                            <p class="mb-0 fw-bold text-dark hero-badge-title">Verified Host</p>
                            <p class="mb-0 text-muted hero-badge-subtitle">100% ID Confirmed</p>
                        </div>
                    </div>

                    <div class="position-absolute glass-badge rounded-pill px-3 py-2 d-flex align-items-center gap-2 animate-float-fast shadow-lg hero-badge-2">
                        <span class="p-1.5 rounded-circle bg-orange d-inline-block hero-dot"></span>
                        <span class="fw-bold text-dark hero-badge-title">Available Now</span>
                    </div>

                    <div class="position-absolute glass-badge rounded-pill px-3 py-1.5 d-flex align-items-center gap-1.5 animate-float-slow shadow-lg hero-badge-3">
                        <i class="bi bi-stars text-orange hero-star-icon"></i>
                        <span class="fw-semibold text-dark hero-badge-tag">New Listing</span>
                    </div>

                </div>
            </div>
        </div>

        <div class="row mt-5 pt-3">
            <div class="col-12">
                <div class="glass-card rounded-5 p-3 p-md-4 shadow-lg mx-auto hero-search-card">
                    <form action="{{ route('guest.properties.search') }}" method="GET" class="row g-2 align-items-center">
                        
                        <div class="col-lg-4 col-md-6">
                            <div class="bg-white rounded-pill px-4 py-2.5 d-flex align-items-center shadow-sm hero-input-container">
                                <i class="bi bi-geo-alt text-orange fs-5 me-3 hero-input-icon"></i>
                                <div class="w-100">
                                    <label class="d-block text-uppercase fw-bold text-muted mb-0 hero-input-label">Location</label>
                                    <input type="text" name="search" value="{{ request('search') }}" class="form-control border-0 p-0 text-dark fw-medium bg-transparent shadow-none hero-input-field" placeholder="City, neighborhood...">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="bg-white rounded-pill px-4 py-2.5 d-flex align-items-center shadow-sm hero-input-container">
                                <i class="bi bi-house text-orange fs-5 me-3 hero-input-icon"></i>
                                <div class="w-100">
                                    <label class="d-block text-uppercase fw-bold text-muted mb-0 hero-input-label">Property Type</label>
                                    <select name="type" class="form-select border-0 p-0 text-dark fw-medium bg-transparent shadow-none hero-select-field">
                                        <option value="" class="bg-white text-dark">All Types</option>
                                        @foreach($allTypes as $type)
                                            <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }} class="bg-white text-dark">
                                                {{ $type }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="bg-white rounded-pill px-4 py-2.5 d-flex align-items-center shadow-sm hero-input-container">
                                <span class="text-orange fw-bold fs-5 me-3 hero-currency">₱</span>
                                <div class="w-100">
                                    <label class="d-block text-uppercase fw-bold text-muted mb-0 hero-input-label">Max Budget</label>
                                    <input type="number" name="max_price" value="{{ request('max_price') }}" class="form-control border-0 p-0 text-dark fw-medium bg-transparent shadow-none hero-input-field" placeholder="Max Price">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-2 col-md-6">
                            <button type="submit" class="btn btn-primary-custom w-100 rounded-pill py-3 fw-semibold shadow-sm d-flex align-items-center justify-content-center gap-2 hero-submit-btn">
                                <i class="bi bi-search"></i> Search
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

    </div>
</section>

<div class="bg-white">
    @include('guest.pages.landing.property')
</div>

@if(auth()->check() && auth()->user()->role !== 'host')
    @include('guest.pages.landing.upgrade')
@endif

<div class="bg-white">
    @include('guest.pages.landing.about')
</div>
@endsection