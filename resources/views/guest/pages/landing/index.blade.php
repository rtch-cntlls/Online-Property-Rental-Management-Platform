@extends('layouts.guest')
@section('title', 'Home - Premium Rental Marketplace')
@section('content')
@include('components.sweetAlert')

<section id="home" class="position-relative d-flex align-items-center overflow-hidden" 
         style="min-height: 85vh; background: linear-gradient(180deg, rgba(255, 255, 255, 0.627) 0%, #ffffff 100%), url('https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=1920&q=80') no-repeat center center; background-size: cover; border-bottom: 1px solid rgba(0, 0, 0, 0.05);">

    <div class="position-absolute top-0 start-50 translate-middle" 
         style="width: 600px; height: 600px; background: radial-gradient(circle, rgba(13, 110, 253, 0.04) 0%, rgba(0,0,0,0) 70%); z-index: 1; pointer-events: none;">
    </div>

    <div class="container position-relative py-5" style="z-index: 2;">
        <div class="row align-items-center g-5">

            <div class="col-lg-6 text-start">
                <h1 class="text-dark fw-bold mb-3 tracking-tight" style="font-size: 2.75rem; line-height: 1.2; letter-spacing: -1px;">
                    Find your next home <br><span class="text-orange">without the friction.</span>
                </h1>
                <p class="text-muted mb-4 col-md-11" style="font-size: 0.9rem; line-height: 1.6;">
                    Discover curated, high-end apartments and modern spaces across prime Philippine locations. Secure, verified, and completely digital.
                </p>

                <div class="p-2 bg-white rounded-3 shadow-lg mb-3" 
                     style="max-width: 720px; border: 1px solid rgba(0, 0, 0, 0.08);">
                    <form action="{{ route('guest.properties.search') }}" method="GET" 
                          class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center gap-2 gap-md-0">

                        <div class="flex-grow-1 px-2">
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-0 text-muted ps-1 pe-0" style="font-size: 0.85rem;">
                                    <i class="bi bi-geo-alt"></i>
                                </span>
                                <input type="text" name="search" value="{{ request('search') }}" 
                                       class="form-control bg-transparent border-0 text-dark shadow-none py-2" 
                                       placeholder="City, neighborhood..." style="font-size: 0.85rem;">
                            </div>
                        </div>

                        <div class="border-start border-light-subtle px-2 d-none d-md-block" style="min-width: 140px;">
                            <select name="type" class="form-select bg-transparent border-0 text-secondary shadow-none py-2" 
                                    style="font-size: 0.85rem; cursor: pointer; background-image: url(&quot;data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%236c757d' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e&quot;);">
                                <option value="" class="bg-white text-dark">All Types</option>
                                @foreach($allTypes as $type)
                                    <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }} class="bg-white text-dark">
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="border-start border-light-subtle px-2 d-none d-md-block" style="min-width: 120px;">
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-0 text-secondary pe-0 ps-1" style="font-size: 0.85rem;">₱</span>
                                <input type="number" name="max_price" value="{{ request('max_price') }}" 
                                       class="form-control bg-transparent border-0 text-dark shadow-none py-2" 
                                       placeholder="Max Price" style="font-size: 0.85rem;">
                            </div>
                        </div>

                        <div class="ps-md-2 flex-shrink-0">
                            <button type="submit" class="btn btn-orange h-100 rounded-2 px-4 py-2 fw-semibold" style="font-size: 0.85rem; white-space: nowrap;">
                                <i class="bi bi-search me-1 d-inline d-md-none"></i> Search
                            </button>
                        </div>
                    </form>
                </div>

            </div>

            <div class="col-lg-6 d-none d-lg-block position-relative">
                <div class="row g-3 align-items-center">

                    <div class="col-7">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1586105251261-72a756497a11?auto=format&fit=crop&w=600&q=80" 
                                 class="img-fluid rounded-4 shadow-lg position-relative w-100" 
                                 style="z-index: 2; border: 1px solid rgba(0, 0, 0, 0.08); object-fit: cover; height: 380px;" 
                                 alt="Main Living Space">
                        </div>
                    </div>

                    <div class="col-5 d-flex flex-column gap-3">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=400&q=80" 
                                 class="img-fluid rounded-3 shadow" 
                                 style="border: 1px solid rgba(0, 0, 0, 0.06); object-fit: cover; height: 182px; width: 100%;" 
                                 alt="Modern Kitchen Area">
                        </div>

                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=400&q=80" 
                                 class="img-fluid rounded-3 shadow" 
                                 style="border: 1px solid rgba(0, 0, 0, 0.06); object-fit: cover; height: 182px; width: 100%;" 
                                 alt="Minimalist Bedroom">
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<div class="bg-white">
    @include('guest.pages.landing.property')
</div>

@if(auth()->check() && auth()->user()->role !== 'host')
    <section class="py-5" style="background: #ffffff; border-top: 1px solid rgba(0, 0, 0, 0.05); border-bottom: 1px solid rgba(0, 0, 0, 0.05);">
        <div class="container py-4">
            <div class="rounded-4 p-4 p-lg-5 position-relative overflow-hidden" 
                 style="background: #f8f9fa; border: 1px solid rgba(0, 0, 0, 0.06); box-shadow: 0 15px 35px rgba(0, 0, 0, 0.03);">
                
                <div class="position-absolute bottom-0 end-0 translate-middle-x" 
                     style="width: 300px; height: 300px; background: radial-gradient(circle, rgba(13, 110, 253, 0.04) 0%, rgba(0,0,0,0) 70%); z-index: 1; pointer-events: none;">
                </div>

                <div class="row align-items-center g-5 position-relative" style="z-index: 2;">
                    <div class="col-lg-6">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="badge bg-primary-soft text-primary px-2.5 py-1.5 rounded fw-semibold border border-primary-subtle" 
                                  style="background: rgba(13, 110, 253, 0.06); font-size: 0.7rem; letter-spacing: 0.5px;">
                                ₱ MONETIZE SPACE
                            </span>
                            <span class="text-muted small fw-medium" style="font-size: 0.75rem;">E-RENT FOR PROPERTY MANAGERS</span>
                        </div>
                        
                        <h2 class="fw-bold text-dark mb-3 tracking-tight" style="font-size: 2.2rem; line-height: 1.25; letter-spacing: -0.5px;">
                            Turn your real estate assets into <span class="text-orange">recurring revenue.</span>
                        </h2>
                        
                        <p class="text-muted mb-4" style="font-size: 0.88rem; line-height: 1.6;">
                            Join thousands of Filipino hosts scaling their leasing portfolios. From automated tenant checking sequences to secure, instantaneous digital payouts, we handle the operational infrastructure so you can focus on scale.
                        </p>
                        
                        <div class="row g-3 mb-4 pb-2">
                            <div class="col-sm-6">
                                <div class="p-3 rounded-3 bg-white" style="border: 1px solid rgba(0, 0, 0, 0.06);">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <i class="bi bi-lightning text-orange" style="font-size: 0.95rem;"></i>
                                        <span class="text-dark fw-semibold" style="font-size: 0.8rem;">Instant Onboarding</span>
                                    </div>
                                    <p class="text-muted mb-0" style="font-size: 0.75rem;">List your studio or condominium units in under 10 minutes.</p>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-3 rounded-3 bg-white" style="border: 1px solid rgba(0, 0, 0, 0.06);">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <i class="bi bi-shield-check text-orange" style="font-size: 0.95rem;"></i>
                                        <span class="text-dark fw-semibold" style="font-size: 0.8rem;">Escrow Protection</span>
                                    </div>
                                    <p class="text-muted mb-0" style="font-size: 0.75rem;">Funds are held securely and released directly to your local bank.</p>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-3 rounded-3 bg-white" style="border: 1px solid rgba(0, 0, 0, 0.06);">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <i class="bi bi-person-check text-orange" style="font-size: 0.95rem;"></i>
                                        <span class="text-dark fw-semibold" style="font-size: 0.8rem;">Tenant Screening</span>
                                    </div>
                                    <p class="text-muted mb-0" style="font-size: 0.75rem;">Automated background and identity verification for all guests.</p>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-3 rounded-3 bg-white" style="border: 1px solid rgba(0, 0, 0, 0.06);">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <i class="bi bi-wallet2 text-orange" style="font-size: 0.95rem;"></i>
                                        <span class="text-dark fw-semibold" style="font-size: 0.8rem;">Zero FX Friction</span>
                                    </div>
                                    <p class="text-muted mb-0" style="font-size: 0.75rem;">Direct native clearing in PHP via InstaPay, PESONet, or GCash.</p>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('guest.upgrade.form') }}" class="btn btn-orange px-4 py-2.5 rounded-2 fw-semibold shadow-sm inline-flex align-items-center transition-all hover-translate" style="font-size: 0.85rem;">
                            Get Started as Host <i class="bi bi-arrow-right ms-2" style="font-size: 0.75rem;"></i>
                        </a>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="p-4 rounded-4 bg-white" style="border: 1px solid rgba(0, 0, 0, 0.08); box-shadow: 0 10px 25px rgba(0,0,0,0.02);">
                            <div class="mb-3">
                                <span class="text-muted uppercase fw-bold tracking-wider" style="font-size: 0.65rem;">INTERACTIVE SIMULATOR</span>
                                <h3 class="text-dark fw-bold mt-1 mb-0" style="font-size: 1.15rem;">Estimate your monthly earnings</h3>
                            </div>
                            
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="rateRange" class="text-secondary" style="font-size: 0.8rem;">Average Rent per night (₱)</label>
                                    <span class="text-dark fw-bold" id="rateVal" style="font-size: 0.85rem;">₱2,500</span>
                                </div>
                                <input type="range" class="form-range custom-slider" id="rateRange" min="1000" max="10000" step="100" value="2500" style="cursor: pointer;">
                            </div>

                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="nightsRange" class="text-secondary" style="font-size: 0.8rem;">Occupancy rate (Nights / month)</label>
                                    <span class="text-dark fw-bold" id="nightsVal" style="font-size: 0.85rem;">15 nights</span>
                                </div>
                                <input type="range" class="form-range custom-slider" id="nightsRange" min="1" max="30" step="1" value="15" style="cursor: pointer;">
                            </div>

                            <div class="p-3 rounded-3 mb-0" style="background: rgba(13, 110, 253, 0.03); border: 1px solid rgba(13, 110, 253, 0.12);">
                                <div class="text-secondary mb-1" style="font-size: 0.75rem;">Projected Monthly Net Income</div>
                                <div class="text-dark fw-bold tracking-tight" id="totalEarnings" style="font-size: 2rem;">₱37,500</div>
                                <div class="text-muted mt-2 pt-2 border-top border-light-subtle" style="font-size: 0.68rem;">
                                    *Calculated based on an average platform uptime velocity of 87.4% across metro markets.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const rateRange = document.getElementById('rateRange');
            const nightsRange = document.getElementById('nightsRange');
            const rateVal = document.getElementById('rateVal');
            const nightsVal = document.getElementById('nightsVal');
            const totalEarnings = document.getElementById('totalEarnings');

            function calculateRevenue() {
                const rate = parseInt(rateRange.value);
                const nights = parseInt(nightsRange.value);
                const total = rate * nights;
                
                rateVal.innerText = '₱' + rate.toLocaleString('en-US');
                nightsVal.innerText = nights + ' nights';
                totalEarnings.innerText = '₱' + total.toLocaleString('en-US');
            }

            rateRange.addEventListener('input', calculateRevenue);
            nightsRange.addEventListener('input', calculateRevenue);
        });
    </script>

    <style>
        .custom-slider::-webkit-slider-runnable-track {
            background: rgba(0, 0, 0, 0.08);
            height: 6px;
            border-radius: 3px;
        }
        .custom-slider::-webkit-slider-thumb {
            background: #df512e;
            margin-top: -5px;
        }
        .hover-translate {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .hover-translate:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(13, 110, 253, 0.15) !important;
        }
    </style>
@endif

<div class="bg-white">
    @include('guest.pages.landing.about')
</div>
@endsection