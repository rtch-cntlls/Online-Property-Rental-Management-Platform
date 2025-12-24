@extends('layouts.guest')
@section('title', 'Home')
@section('content')
@include('components.sweetAlert')
<section  id="home" class="text-white d-flex align-items-center" 
    style="min-height: 100vh; 
          background: url('https://images.unsplash.com/photo-1586105251261-72a756497a11?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
           position: relative;">
    <div style="position:absolute; inset:0; background:rgba(0,0,0,0.5);"></div>
    <div class="container text-center position-relative" style="z-index: 2;">
        <h1 class="display-4 fw-bold mb-4">Find Your Dream Rental Home</h1>
        <p class="lead mb-4">Discover modern apartments, houses, and condos in the best locations. Your perfect home is just one click away.</p>
        <form class="row g-2 justify-content-center">
            <div class="col-md-4">
                <input type="text" class="form-control" placeholder="City, neighborhood or address">
            </div>
            <div class="col-md-2">
                <select class="form-select">
                    <option value="">Any Type</option>
                    @foreach($allTypes as $type)
                        <option value="{{ $type }}">{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" class="form-control" placeholder="Max Price">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-dark w-100">Search Properties</button>
            </div>
        </form>        
    </div>
</section>
@include('guest.pages.landing.property')
@if(auth()->check() && auth()->user()->role !== 'host')
    <section class="py-5" style="background: linear-gradient(135deg, #1f2937, #111827); color: #fff;">
        <div class="container text-center py-5">
            <div class="mx-auto mb-4" style="max-width: 650px;">
                <h3 class="fw-bold mb-3">Become a Host. Earn with E-Rent.</h3>
                <p class="text-light mb-4">
                    Turn your extra space into income. List your property, manage bookings effortlessly, and
                    welcome guests with confidence using our streamlined hosting tools.
                </p>
            </div>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <div class="p-3 px-4 rounded-3 bg-dark bg-opacity-25 border border-secondary small">
                    ✔ Easy Property Listing
                </div>
                <div class="p-3 px-4 rounded-3 bg-dark bg-opacity-25 border border-secondary small">
                    ✔ Secure Booking System
                </div>
                <div class="p-3 px-4 rounded-3 bg-dark bg-opacity-25 border border-secondary small">
                    ✔ Manage Guests & Payments
                </div>
            </div>
            <a href="{{ route('guest.upgrade.form') }}" 
            class="btn btn-light mt-4 px-5 fw-semibold shadow-sm">
                Upgrade to Host
            </a>
        </div>
    </section>
@endif
@include('guest.pages.landing.about')
@endsection
