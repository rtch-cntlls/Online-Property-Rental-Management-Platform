<section id="about" class="about-section py-5">
    <div class="container px-3 px-lg-5 my-lg-2">
        @php
            $siteName = $siteSettings && $siteSettings->site_name ? $siteSettings->site_name : 'E-Rent';
        @endphp

        <div class="row align-items-center g-5">
            <!-- Left Editorial Column -->
            <div class="col-lg-6">
                <span class="about-eyebrow text-brand-primary fw-semibold text-uppercase d-block mb-2">
                    Who We Are
                </span>

                <h2 class="about-title fw-bold text-brand-ink mb-3">
                    About <span class="about-title-accent text-brand-primary">Us</span>
                </h2>

                <p class="about-copy text-brand-muted mb-3">
                    <span class="about-brand-name fw-semibold text-brand-ink">{{ $siteName }}</span> is a community marketplace built for guests searching for memorable stays and members ready to become hosts who list spaces for dependable income.
                </p>

                <p class="about-copy text-brand-muted mb-0">
                    Whether you are settling into a new residence or growing a hosting portfolio, our platform keeps booking, property management, and guest coordination clear and straightforward.
                </p>
            </div>

            <!-- Right Vision & Mission Cards -->
            <div class="col-lg-6">
                <div class="d-flex flex-column gap-3">

                    <div class="about-pillar-card shadow-sm rounded-0 bg-white border-0 p-4">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <h3 class="about-pillar-title fw-bold text-brand-ink mb-0">Our Vision</h3>
                        </div>
                        <p class="about-pillar-copy text-brand-muted mb-0">
                            To build a trusted rental ecosystem where guests easily find spaces that feel like home, and hosts turn well-kept properties into lasting, sustainable value.
                        </p>
                    </div>

                    <div class="about-pillar-card shadow-sm rounded-0 bg-white border-0 p-4">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <h3 class="about-pillar-title fw-bold text-brand-ink mb-0">Our Mission</h3>
                        </div>
                        <p class="about-pillar-copy text-brand-muted mb-0">
                            To equip guests and hosts with verified listings, transparent workflows, and intuitive tools that make booking and hosting effortless from day one.
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>