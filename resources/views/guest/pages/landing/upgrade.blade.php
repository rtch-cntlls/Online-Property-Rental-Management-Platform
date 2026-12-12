<section class="upgrade-section py-5">
    <div class="container px-3 px-lg-5 my-lg-2">

        <div class="row align-items-center g-4 g-lg-5 mb-5">
            <!-- Left Showcase Image -->
            <div class="col-lg-5">
                <div class="upgrade-media-frame rounded-4 overflow-hidden border bg-white">
                    <img src="{{ asset('images/landing/about-image.avif') }}"
                         alt="A welcoming modern living room and home environment"
                         class="w-100 h-100 object-fit-cover upgrade-media-img">
                </div>
            </div>

            <!-- Right Editorial Pitch -->
            <div class="col-lg-7">
                <div class="ps-lg-3">
                    <span class="upgrade-eyebrow text-brand-primary fw-semibold text-uppercase d-block mb-2">
                        Host With Us
                    </span>

                    <h2 class="upgrade-title fw-bold text-brand-ink mb-3">
                        Turn your space into a trusted <br>
                        <span class="upgrade-title-accent text-brand-primary">destination for modern renters.</span>
                    </h2>

                    <p class="upgrade-copy text-brand-muted mb-4">
                        Anyone can become a host, and anyone can discover verified rentals. We connect trusted people directly through a secure, transparent platform designed to make finding and renting spaces effortless.
                    </p>

                    @if(auth()->check() && auth()->user()->role !== 'host')
                        <div>
                            <a href="{{ route('guest.upgrade.form') }}" class="btn btn-brand-primary px-4 py-2 fw-semibold rounded-3 d-inline-flex align-items-center gap-2">
                                <span>Start Hosting Today</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- 4-Step Hosting Strip (Numbered, No Icons) -->
        <div class="row g-0 upgrade-steps-row border-top border-bottom">

            <div class="col-6 col-lg-3 upgrade-step-col p-3 p-lg-4">
                <h3 class="upgrade-step-title fw-bold text-brand-ink mb-1">Verify Your Identity</h3>
                <p class="upgrade-step-copy text-brand-muted mb-0">
                    Build instant trust within the community with secure profile verification.
                </p>
            </div>

            <div class="col-6 col-lg-3 upgrade-step-col p-3 p-lg-4">
                <h3 class="upgrade-step-title fw-bold text-brand-ink mb-1">Publish Your Property</h3>
                <p class="upgrade-step-copy text-brand-muted mb-0">
                    List your room, apartment, or house in just a few clear steps.
                </p>
            </div>

            <div class="col-6 col-lg-3 upgrade-step-col p-3 p-lg-4">
                <h3 class="upgrade-step-title fw-bold text-brand-ink mb-1">Receive Booking Requests</h3>
                <p class="upgrade-step-copy text-brand-muted mb-0">
                    Connect with verified guests and manage inquiries smoothly.
                </p>
            </div>

            <div class="col-6 col-lg-3 upgrade-step-col p-3 p-lg-4">
                <h3 class="upgrade-step-title fw-bold text-brand-ink mb-1">Move In With Confidence</h3>
                <p class="upgrade-step-copy text-brand-muted mb-0">
                    Enjoy clear agreements and dependable operations from day one.
                </p>
            </div>

        </div>

    </div>
</section>