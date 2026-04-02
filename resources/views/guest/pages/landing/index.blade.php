@extends('layouts.guest')
@section('title', 'Home')
@section('content')
@include('components.sweetAlert')

<section id="home" class="text-white d-flex align-items-center" 
    style="min-height: 90vh; 
           background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('https://images.unsplash.com/photo-1586105251261-72a756497a11?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
           border-radius: 0 0 2rem 2rem;">
    <div class="container position-relative" style="z-index: 2;">
        <div class="row justify-content-center">
            <div class="col-lg-9 text-center">
                <h1 class="display-3 fw-bold mb-3" style="letter-spacing: -2px;">Find Your Dream Rental.</h1>
                <p class="lead mb-5 opacity-75">Modern apartments and cozy houses in prime locations.</p>
                
                <div class="p-2 bg-white rounded-pill shadow-lg mx-auto mb-4" style="max-width: 900px;">
                    <form action="{{ route('guest.properties.search') }}" method="GET" class="row g-0 align-items-center">
                        
                        <div class="col-md-5">
                            <div class="input-group border-0">
                                <span class="input-group-text bg-transparent border-0 text-primary ps-4"><i class="fas fa-search"></i></span>
                                <input type="text" name="search" value="{{ request('search') }}" 
                                       class="form-control border-0 shadow-none py-3" placeholder="Where are you going?">
                            </div>
                        </div>
                
                        <div class="col-md-2 d-none d-md-block border-start h-50">
                            <select name="type" class="form-select border-0 shadow-none py-3">
                                <option value="">Type</option>
                                @foreach($allTypes as $type)
                                    <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                
                        <div class="col-md-3 d-none d-md-block border-start h-50">
                            <input type="number" name="max_price" value="{{ request('max_price') }}" 
                                   class="form-control border-0 shadow-none py-3" placeholder="Max Price">
                        </div>
                
                        <div class="col-md-2 p-1">
                            <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold">Search</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@include('guest.pages.landing.property')
@if(auth()->check() && auth()->user()->role !== 'host')
    <section class="py-5">
        <div class="container">
            <div class="p-5 rounded-4 shadow-sm border-0 d-flex align-items-center" 
                 style="background: #f8f9fa; border: 1px solid #eee !important;">
                <div class="row w-100 align-items-center">
                    <div class="col-lg-7">
                        <span class="badge bg-primary-soft text-primary mb-3 px-3 py-2 rounded-pill fw-bold" style="background: rgba(13, 110, 253, 0.1);">EARN WITH E-RENT</span>
                        <h2 class="fw-bold mb-3 text-dark">Turn your spare room into a business</h2>
                        <p class="text-muted mb-4 lead" style="font-size: 1.1rem;">
                            Join thousands of hosts earning extra income. We provide the tools to list, manage, and get paid securely.
                        </p>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6 text-muted small"><i class="fas fa-check-circle text-success me-2"></i> Easy Property Listing</div>
                            <div class="col-md-6 text-muted small"><i class="fas fa-check-circle text-success me-2"></i> Secure Booking</div>
                            <div class="col-md-6 text-muted small"><i class="fas fa-check-circle text-success me-2"></i> Guest Management</div>
                            <div class="col-md-6 text-muted small"><i class="fas fa-check-circle text-success me-2"></i> Fast Payments</div>
                        </div>
                        <a href="{{ route('guest.upgrade.form') }}" class="btn btn-dark px-5 py-3 rounded-pill fw-bold">
                            Become a Host <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                    <div class="col-lg-5 d-none d-lg-block text-end">
                        <img src="{{ asset('images/earn.jpg') }}" width="400"
                             class="img-fluid rounded-4 shadow" alt="Hosting">
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

@include('guest.pages.landing.about')
@endsection