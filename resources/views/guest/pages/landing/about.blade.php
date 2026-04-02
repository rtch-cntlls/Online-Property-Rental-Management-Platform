<section id="about" class="py-5" style="background: #ffffff;">
    <div class="container py-4">
        @php
            $siteName = $siteSettings && $siteSettings->site_name ? $siteSettings->site_name : 'E-Rent';
        @endphp
        <div class="row justify-content-center mb-5">
            <div class="col-lg-7 text-center">
                <h6 class="text-primary fw-bold text-uppercase mb-2" style="letter-spacing: 2px; font-size: 0.8rem;">Why Choose Us</h6>
                <h2 class="fw-bold text-dark mb-3" style="letter-spacing: -1px; font-size: 2.25rem;">Rethinking the way you rent.</h2>
                <p class="text-muted lead" style="font-size: 1.1rem;">
                    {{ $siteName }} is a streamlined rental ecosystem built for speed, security, and simplicity. 
                    Whether you're a traveler or a property owner, we've got you covered.
                </p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="p-4 h-100 transition-hover border-0 rounded-4" style="background: #f8f9fa;">
                    <div class="mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-3 shadow-sm"
                             style="width: 56px; height: 56px; background: #fff;">
                            <i class="fas fa-search text-primary fs-5"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold mb-3">Smart Search</h5>
                    <p class="text-muted mb-0" style="line-height: 1.6;">
                        Intuitive filters for location, property type, and budget. Find your next home without the endless scrolling.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 h-100 transition-hover border-0 rounded-4" style="background: #f8f9fa;">
                    <div class="mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-3 shadow-sm"
                             style="width: 56px; height: 56px; background: #fff;">
                            <i class="fas fa-shield-alt text-success fs-5"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold mb-3">Verified Listings</h5>
                    <p class="text-muted mb-0" style="line-height: 1.6;">
                        Peace of mind comes standard. Every property is managed by verified hosts to ensure transparency and safety.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 h-100 transition-hover border-0 rounded-4" style="background: #f8f9fa;">
                    <div class="mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-3 shadow-sm"
                             style="width: 56px; height: 56px; background: #fff;">
                            <i class="fas fa-bolt text-warning fs-5"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold mb-3">Instant Booking</h5>
                    <p class="text-muted mb-0" style="line-height: 1.6;">
                        A clean, mobile-first experience. Manage reservations and host communications all in one unified dashboard.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>