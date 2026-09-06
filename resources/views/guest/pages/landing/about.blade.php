<section id="about" class="about-section">
    <div class="container about-container p-4 p-lg-0 px-lg-5">
        @php
            $siteName = $siteSettings && $siteSettings->site_name ? $siteSettings->site_name : 'E-Rent';
        @endphp
        
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="about-badge">Who We Are</span>
                <h4 class="about-main-title">
                    About <span class="about-title-highlight">Us</span>
                </h4>
                
                <p class="about-desc">
                    <span class="about-site-name">{{ $siteName }}</span> is a vibrant community platform built for guests looking for exceptional stays and community members who want to transition into hosts, listing their properties to generate reliable revenue.
                </p>

                <p class="about-desc mb-0">
                    Whether you are a guest finding a fresh space to call home or an empowered host scaling your property business, our ecosystem provides seamless digital workflows to streamline your entire journey.
                </p>
            </div>

            <div class="col-lg-6">
                <div class="d-flex flex-column gap-4">
                    
                    <div class="about-feature-block">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <div class="about-icon-box">
                                <i class="bi bi-eye"></i>
                            </div>
                            <h4 class="about-feature-title">Our Vision</h4>
                        </div>
                        <p class="about-feature-text">
                            To build a thriving community where every guest can effortlessly discover remarkable places, and every host can turn their spaces into rewarding, sustainable revenue streams.
                        </p>
                    </div>

                    <div class="about-feature-block">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <div class="about-icon-box">
                                <i class="bi bi-compass"></i>
                            </div>
                            <h4 class="about-feature-title">Our Mission</h4>
                        </div>
                        <p class="about-feature-text">
                            Empowering our community members with secure tools, verified listings, and intuitive hosting features that make transitioning from guest to revenue-generating host completely frictionless.
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>