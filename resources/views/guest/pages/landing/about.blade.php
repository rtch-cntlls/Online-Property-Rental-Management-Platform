<section id="about" class="py-5 position-relative overflow-hidden" 
        style="background: linear-gradient(180deg, rgba(250, 250, 250, 0.793) 0%, #fafafa 100%), url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1920&q=80') no-repeat center center; background-size: cover; border-top: 1px solid rgba(0, 0, 0, 0.04); border-bottom: 1px solid rgba(0, 0, 0, 0.04);">
    
    <div class="container position-relative py-5" style="z-index: 2;">
        @php
            $siteName = $siteSettings && $siteSettings->site_name ? $siteSettings->site_name : 'E-Rent';
        @endphp
        
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <h2 class="fw-bold text-dark mb-4 tracking-tight" style="letter-spacing: -1.2px; font-size: 2.3rem; line-height: 1.15;">
                   ABOUT <span class="text-orange">US</span>
                </h2>
                
                <p class="text-secondary mb-4" style="line-height: 1.7; color: #64748b !important; max-width: 500px; text-align: justify; text-justify: inter-word;">
                    <span class="text-uppercase">{{ $siteName }}</span> is a vibrant community platform built for guests looking for exceptional stays and community members who want to transition into hosts, listing their properties to generate reliable revenue.
                </p>

                <p class="text-secondary mb-0" style="line-height: 1.7; color: #64748b !important; max-width: 500px; text-align: justify; text-justify: inter-word;">
                    Whether you are a guest finding a fresh space to call home or an empowered host scaling your property business, our ecosystem provides seamless digital workflows to streamline your entire journey.
                </p>
            </div>

            <div class="col-lg-6">
                <div class="d-flex flex-column gap-3">
                    
                    <div class="p-4 p-sm-4 rounded-4 border bg-white shadow-sm transition-all" style="border-color: rgba(0,0,0,0.06) !important;">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="d-flex align-items-center justify-content-center rounded-circle bg-light text-orange" style="width: 40px; height: 40px;">
                                <i class="bi bi-eye" style="font-size: 1.1rem;"></i>
                            </div>
                            <h4 class="fw-bold text-dark mb-0" style="font-size: 1.15rem;">Our Vision</h4>
                        </div>
                        <p class="text-muted mb-0" style="line-height: 1.6; font-size: 15px !important; text-align: justify; text-justify: inter-word;">
                            To build a thriving community where every guest can effortlessly discover remarkable places, and every host can turn their spaces into rewarding, sustainable revenue streams.
                        </p>
                    </div>

                    <div class="p-4 p-sm-4 rounded-4 border bg-white shadow-sm transition-all" style="border-color: rgba(0,0,0,0.06) !important;">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="d-flex align-items-center justify-content-center rounded-circle bg-light text-orange" style="width: 40px; height: 40px;">
                                <i class="bi bi-compass" style="font-size: 1.1rem;"></i>
                            </div>
                            <h4 class="fw-bold text-dark mb-0" style="font-size: 1.15rem;">Our Mission</h4>
                        </div>
                        <p class="text-muted mb-0" style="line-height: 1.6; font-size: 15px !important; text-align: justify; text-justify: inter-word;">
                            Empowering our community members with secure tools, verified listings, and intuitive hosting features that make transitioning from guest to revenue-generating host completely frictionless.
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>

</section>