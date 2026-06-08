<section id="about" class="py-5 position-relative overflow-hidden" 
         style="background: linear-gradient(180deg, rgba(250, 250, 250, 0.793) 0%, #fafafa 100%), url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1920&q=80') no-repeat center center; background-size: cover; border-top: 1px solid rgba(0, 0, 0, 0.04); border-bottom: 1px solid rgba(0, 0, 0, 0.04);">
 
    <div class="position-absolute top-0 start-50 translate-middle-x w-100 h-100" style="pointer-events: none; z-index: 1;">
        <div class="position-absolute" style="top: 20%; right: -10%; width: 600px; height: 600px; background: radial-gradient(circle, rgba(13, 110, 253, 0.05) 0%, rgba(0,0,0,0) 70%); filter: blur(60px);"></div>
        <div class="position-absolute" style="bottom: 10%; left: -10%; width: 500px; height: 500px; background: radial-gradient(circle, rgba(25, 135, 84, 0.04) 0%, rgba(0,0,0,0) 70%); filter: blur(50px);"></div>
    </div>

    <div class="container position-relative py-5" style="z-index: 2;">
        @php
            $siteName = $siteSettings && $siteSettings->site_name ? $siteSettings->site_name : 'E-Rent';
        @endphp
        
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                
                <h2 class="fw-bold text-dark mb-4 tracking-tight" style="letter-spacing: -1.2px; font-size: 2.5rem; line-height: 1.15;">
                    Rethinking how you <br><span class="text-orange">find & move into your space.</span>
                </h2>
                
                <p class="text-secondary mb-5" style="font-size: 0.92rem; line-height: 1.65; color: #64748b !important; max-width: 500px;">
                    {{ $siteName }} has engineered a modern rental journey around your convenience. We remove outdated paper layers, manual guesswork, and hidden traps so you get clarity, complete deposit protection, and total ease.
                </p>

                <div class="position-relative ps-2">

                    <div class="position-absolute top-0 start-0 h-100 bg-light-subtle" style="width: 2px; left: 30px !important;"></div>

                    <div class="d-flex gap-4 mb-4 position-relative">
                        <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-circle bg-white shadow-sm border border-light-subtle" style="width: 44px; height: 44px; z-index: 2;">
                            <i class="bi bi-search text-orange" style="font-size: 1rem;"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1" style="font-size: 1rem;">Smart Property Discovery</h6>
                            <p class="text-muted mb-0 small" style="line-height: 1.6; max-width: 400px;">
                                Explore 100% curated, fully verified listings. Filter by your target neighborhood, budget, and real-time availability variables with zero bait-and-switch cards.
                            </p>
                        </div>
                    </div>

                    <div class="d-flex gap-4 mb-4 position-relative">
                        <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-circle bg-white shadow-sm border border-light-subtle" style="width: 44px; height: 44px; z-index: 2;">
                            <i class="bi bi-shield-check text-orange" style="font-size: 1rem;"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1" style="font-size: 1rem;">Protected Digital Leases</h6>
                            <p class="text-muted mb-0 small" style="line-height: 1.6; max-width: 400px;">
                                Sign standardized agreements digitally and execute transactions securely. Your security deposit and reservation payments are fully protected under our transaction layer.
                            </p>
                        </div>
                    </div>

                    <div class="d-flex gap-4 position-relative">
                        <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-circle bg-white shadow-sm border border-light-subtle" style="width: 44px; height: 44px; z-index: 2;">
                            <i class="bi bi-lightning-charge text-orange" style="font-size: 1rem;"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1" style="font-size: 1rem;">Your Complete Renter Hub</h6>
                            <p class="text-muted mb-0 small" style="line-height: 1.6; max-width: 400px;">
                                Manage your monthly stay parameters natively. View your verified lease schedule, wire payments, message your host, or file utility upkeep tickets in a single click.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="position-relative p-4 p-sm-5 rounded-4 border bg-white shadow-lg overflow-hidden platform-preview-card" 
                     style="border-color: rgba(0,0,0,0.06) !important; backdrop-filter: blur(4px);">

                    <div class="d-flex gap-1.5 mb-4 border-bottom pb-3 opacity-75" style="border-color: rgba(0,0,0,0.05) !important;">
                        <span class="rounded-circle d-inline-block bg-danger opacity-50" style="width: 9px; height: 9px;"></span>
                        <span class="rounded-circle d-inline-block bg-warning opacity-50" style="width: 9px; height: 9px; margin-left: 4px;"></span>
                        <span class="rounded-circle d-inline-block bg-success opacity-50" style="width: 9px; height: 9px; margin-left: 4px;"></span>
                        <span class="text-muted small ms-3 font-monospace" style="font-size: 0.65rem; transform: translateY(-3px);">{{ strtolower($siteName) }}-user-app // tenant-portal</span>
                    </div>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 border border-light-subtle bg-light-subtle">
                                <div class="text-muted small mb-1" style="font-size: 11px;">Listing Verification</div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-bold text-orange">Verified Landlords</span>
                                    <i class="bi bi-patch-check-fill text-primary small"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 border border-light-subtle bg-light-subtle">
                                <div class="text-muted small mb-1" style="font-size: 11px;">Financial Safety Matrix</div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-bold text-orange">Fraud-Protected</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="p-4 rounded-3 border border-light-subtle bg-white shadow-xs position-relative overflow-hidden">
                                <div class="position-absolute end-0 top-0 p-3 opacity-10">
                                    <i class="bi bi-shield-shaded display-4 text-orange"></i>
                                </div>
                                <div class="badge bg-primary-subtle text-primary mb-2" style="font-size: 10px; font-weight: 600;">Tenant Safe-Guard</div>
                                <h6 class="fw-bold text-dark mb-1">Your Unified Digital Account</h6>
                                <p class="text-muted mb-0 small" style="font-size: 11px;">Track rent due dates, store active digital lease PDFs, and submit structural maintenance notifications straight to your host through your primary user interface.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</section>