<section class="upgrade-account-section">
    <div class="container px-md-5">
        
        <div class="row align-items-center g-4 g-lg-5 mb-5">
            <div class="col-lg-5">
                <div class="position-relative upgrade-image-wrapper">
                    <div class="upgrade-image-container rounded-3 overflow-hidden shadow-sm border">
                        <img src="{{ asset('images/landing/about-image.avif') }}" 
                             alt="A welcoming modern living room and home environment" 
                             class="w-100 h-100 object-fit-cover upgrade-img">
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="ps-lg-3">
                    <span class="upgrade-badge">Host With Us</span>
                    <h3 class="upgrade-title">
                        Turn your space into a trusted <br>
                        <span class="upgrade-title-highlight">destination for modern renters.</span>
                    </h3>
                    <p class="upgrade-desc">
                        Anyone can become a host, and anyone can discover verified rentals. We connect trusted people directly through a secure, transparent digital platform designed to make finding home effortless.
                    </p>
                    <div>
                        @if(auth()->check() && auth()->user()->role !== 'host')
                            <a href="{{ route('guest.upgrade.form') }}" class="btn btn-dark rounded-3 px-4 py-2.5 fw-semibold shadow-sm d-inline-flex align-items-center gap-2">
                                Start Hosting Today <i class="bi bi-arrow-right"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 g-lg-0 upgrade-steps-container border-top border-bottom py-4">
            
            <div class="col-6 col-lg-3 upgrade-step-item px-lg-3 py-lg-0">
                <div class="upgrade-icon-box">
                    <i class="bi bi-shield-check fs-5"></i>
                </div>
                <h6 class="upgrade-item-title">Verify Your Identity</h6>
                <p class="upgrade-item-text">Build instant trust within the community with secure profile verification.</p>
            </div>
            
            <div class="col-6 col-lg-3 upgrade-step-item px-lg-3 py-lg-0">
                <div class="upgrade-icon-box">
                    <i class="bi bi-house-add fs-5"></i>
                </div>
                <h6 class="upgrade-item-title">Publish Your Property</h6>
                <p class="upgrade-item-text">List your extra room, apartment, or house in just a few simple steps.</p>
            </div>
            
            <div class="col-6 col-lg-3 upgrade-step-item px-lg-3 py-lg-0 pt-lg-0 pt-4">
                <div class="upgrade-icon-box">
                    <i class="bi bi-chat-heart fs-5"></i>
                </div>
                <h6 class="upgrade-item-title">Receive Booking Requests</h6>
                <p class="upgrade-item-text">Connect with verified guests and manage inquiries seamlessly.</p>
            </div>
            
            <div class="col-6 col-lg-3 upgrade-step-item px-lg-3 py-lg-0 pt-lg-0 pt-4">
                <div class="upgrade-icon-box">
                    <i class="bi bi-key fs-5"></i>
                </div>
                <h6 class="upgrade-item-title">Move In With Confidence</h6>
                <p class="upgrade-item-text">Enjoy secure agreements and complete peace of mind from day one.</p>
            </div>

        </div>

    </div>
</section>