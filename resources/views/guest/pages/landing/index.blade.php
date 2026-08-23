@extends('layouts.guest')
@section('title', 'Home - Premium Rental Marketplace')
@section('content')
@include('components.sweetAlert')

<section class="position-relative d-flex align-items-center overflow-hidden py-5">
    <div class="position-absolute hero-bg">
    </div>
    <div class="container position-relative hero-container py-5 px-5">
        <div class="row align-items-center justify-content-between g-5">
            <div class="col-lg-7 text-start">
                <h2 class="text-white fw-bold mb-4 tracking-tight hero-title">
                    Find Rental Properties You'll Love.<br>
                    <span class="hero-gradient-text">List Your Property & Earn Today.</span>
                </h2>

                <p class="text-muted mb-5 hero-subtitle">
                    Discover verified apartments, houses, condos, and rooms for rent with secure online booking. Whether you want to find your next home or become a property host, our trusted marketplace connects you seamlessly.
                </p>

                <div class="d-flex flex-wrap align-items-center gap-3 mb-5">
                    <a href="{{ route('guest.properties.index') }}" class="btn btn-outline-light btn-sm px-4 py-2 fw-semibold shadow-sm d-inline-flex align-items-center gap-2 hero-btn-text">
                        Explore Properties <i class="bi bi-arrow-right"></i>
                    </a>
                    @if(auth()->check() && auth()->user()->role !== 'host')
                        <a href="{{ route('guest.upgrade.form') }}" class="btn btn-primary btn-sm px-4 py-2 fw-semibold d-inline-flex align-items-center gap-2 hero-btn-text">
                            Become a Host <i class="bi bi-house-add"></i>
                        </a>
                    @endif
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block"></div>
        </div>

        <div class="row p-2">
            <div class="col-12">
                <div class="modern-filter-container p-4 p-md-4 mx-auto">
                    <div class="mb-3 px-2">
                        <span class="text-uppercase tracking-wider fw-bold text-dark small">
                            <i class="bi bi-sliders me-2 text-dark"></i> Filter Your Search
                        </span>
                    </div>
        
                    <form action="{{ route('guest.properties.search') }}" method="GET" class="row g-3 align-items-center">
                        
                        <div class="col-lg-4 col-md-6">
                            <div class="filter-input-wrapper rounded-3 px-4 py-1 d-flex align-items-center shadow-sm">
                                <i class="bi bi-geo-alt text-dark fs-5 me-3"></i>
                                <div class="w-100">
                                    <input type="text" name="search" value="{{ request('search') }}" class="form-control border-0 text-dark bg-transparent shadow-none hero-input-field" placeholder="City, neighborhood...">
                                </div>
                            </div>
                        </div>
        
                        <div class="col-lg-3 col-md-6">
                            <div class="filter-input-wrapper rounded-3 px-4 py-1 d-flex align-items-center shadow-sm">
                                <i class="bi bi-house text-dark fs-5 me-3"></i>
                                <div class="w-100">
                                    <select name="type" class="form-select border-0 text-dark bg-transparent shadow-none hero-select-field">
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
                            <div class="filter-input-wrapper rounded-3 px-4 py-1 d-flex align-items-center shadow-sm">
                                <span class="text-dark fw-bold fs-5 me-3">₱</span>
                                <div class="w-100">
                                    <input type="number" name="max_price" value="{{ request('max_price') }}" class="form-control border-0 text-dark bg-transparent shadow-none hero-input-field" placeholder="Max Price">
                                </div>
                            </div>
                        </div>
        
                        <div class="col-lg-2 col-md-6">
                            <button type="submit" class="btn btn-dark w-100 fw-semibold shadow-sm d-flex align-items-center justify-content-center gap-2 hero-submit-btn">
                                <i class="bi bi-search"></i> Search
                            </button>
                        </div>
        
                    </form>
                </div>
            </div>
        </div>

    </div>
</section>

<div class="bg-light">
    @include('guest.pages.landing.property')
</div>

<div class="bg-white">
    @include('guest.pages.landing.upgrade')
</div>

<div class="bg-light">
    @include('guest.pages.landing.about')
</div>
@endsection
