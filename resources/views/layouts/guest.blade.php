<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @php
        $siteName = $siteSettings && $siteSettings->site_name ? $siteSettings->site_name : 'E-Rent';
        $logoPath = $siteSettings && $siteSettings->site_logo
            ? asset('settings/' . $siteSettings->site_logo)
            : asset('images/logo.png');

        $pageTitle = trim($__env->yieldContent('title', 'Home'));
        $fullTitle = $pageTitle . ' - ' . $siteName;
        $seoDescription = $metaDescription ?? ($siteSettings && $siteSettings->tagline
            ? $siteSettings->tagline
            : 'Discover curated apartments, houses, and condos for rent. Modern living starts here.');
        $seoImage = $metaImage ?? asset('images/landing/hero.avif');
        $seoCanonical = $canonicalUrl ?? url()->current();
        $seoRobots = $robots ?? 'index, follow';
    @endphp

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $fullTitle }}</title>

    <!-- Primary SEO Meta -->
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="robots" content="{{ $seoRobots }}">
    <link rel="canonical" href="{{ $seoCanonical }}">

    <!-- Open Graph / Social Sharing -->
    <meta property="og:type" content="{{ isset($property) ? 'website' : 'website' }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $seoCanonical }}">
    <meta property="og:image" content="{{ $seoImage }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $fullTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoImage }}">

    <!-- Structured Data (JSON-LD) -->
    @if(!empty($schemaData))
        <script type="application/ld+json">
            {!! json_encode($schemaData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
        </script>
    @endif

    @stack('meta')

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="shortcut icon" href="{{ asset('images/logo.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('css/guest/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/guest/landing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/guest/property/property-page.css') }}">
    <link rel="stylesheet" href="{{ asset('css/guest/property/property-section.css') }}">
    <link rel="stylesheet" href="{{ asset('css/guest/property/show.css') }}">
    <link rel="stylesheet" href="{{ asset('css/guest/property/search.css') }}">
    <link rel="stylesheet" href="{{ asset('css/guest/property/booking.css') }}">
    <link rel="stylesheet" href="{{ asset('css/guest/upgrade.css') }}">
    <link rel="stylesheet" href="{{ asset('css/guest/about.css') }}">
    <link rel="stylesheet" href="{{ asset('css/guest/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/guest/host-upgrade.css') }}">
    <link rel="stylesheet" href="{{ asset('css/guest/reservation.css') }}">
    <link rel="stylesheet" href="{{ asset('css/guest/settings.css') }}">
</head>
<body class="layout-body overflow-x-hidden">

    <nav class="navbar navbar-expand-lg fixed-top site-navbar">
        <div class="container px-3 px-md-5">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ url('/') }}">
                @php
                    $logoPath = $siteSettings && $siteSettings->site_logo
                        ? asset('settings/' . $siteSettings->site_logo)
                        : asset('images/logo.png');

                    $siteName = $siteSettings && $siteSettings->site_name ? $siteSettings->site_name : 'E-Rent';

                    $nameLength = strlen($siteName);
                    $normalPart = $nameLength > 5 ? substr($siteName, 0, $nameLength - 5) : '';
                    $accentPart = substr($siteName, -5);
                @endphp
                <img src="{{ $logoPath }}" alt="{{ $siteName }} Logo" width="40" height="40" class="navbar-brand-logo object-fit-contain">
                <div class="d-flex flex-column lh-1">
                    <span class="navbar-brand-title fw-bold text-uppercase">{{ $normalPart }}<span class="text-brand-primary">{{ $accentPart }}</span></span>
                    <small class="mt-1 fw-normal text-uppercase navbar-brand-subtitle">Property Rental Marketplace</small>
                </div>
            </a>

            <button class="navbar-toggler border-0 shadow-none px-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon navbar-toggler-icon-custom"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
                <ul class="navbar-nav gap-2 gap-lg-4 align-items-lg-center mx-auto my-2 my-lg-0">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold navbar-nav-link d-flex align-items-center gap-2 px-2 py-1" href="{{ url('/') }}">
                            Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold navbar-nav-link d-flex align-items-center gap-2 px-2 py-1" href="{{ route('guest.properties.index') }}">
                            Properties
                        </a>
                    </li>
                </ul>

                <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-3 pt-3 pt-lg-0 border-lg-0">
                    @auth
                        <!-- Mobile Account Menu -->
                        <div class="d-lg-none w-100">
                            <div class="d-flex align-items-center gap-3 pb-3 mb-2 border-bottom px-1">
                                <img src="{{ auth()->user()->avatar ?? asset('images/profile.jpg') }}"
                                     alt="Profile Picture" width="40" height="40" class="rounded-circle border">
                                <div class="overflow-hidden">
                                    <p class="m-0 fw-bold text-brand-ink text-truncate small">{{ auth()->user()->name }}</p>
                                    <p class="m-0 text-brand-primary fw-semibold user-account-role">
                                        {{ auth()->user()->role === 'host' ? 'Host Portfolio' : 'Personal Account' }}
                                    </p>
                                    <p class="m-0 text-truncate user-account-email">{{ auth()->user()->email }}</p>
                                </div>
                            </div>

                            <div class="d-flex flex-column gap-1 py-1">
                                @if(auth()->user()->role !== 'host')
                                    <a class="mobile-menu-link text-brand-primary fw-semibold" href="{{ route('guest.upgrade.form') }}">
                                        <i class="bi bi-arrow-up-circle fs-6 me-2"></i> Convert to host account
                                    </a>
                                @endif
                                @if(auth()->user()->role === 'host')
                                    <a class="mobile-menu-link" href="{{ route('host.dashboard') }}">
                                        <i class="bi bi-speedometer2 fs-6 me-2 text-brand-primary"></i> Host Dashboard
                                    </a>
                                @endif
                                <a class="mobile-menu-link" href="{{ route('guest.reservations') }}">
                                    <i class="bi bi-calendar-check fs-6 me-2 text-brand-primary"></i> My Reservations
                                </a>
                                <a class="mobile-menu-link" href="{{ route('guest.settings') }}">
                                    <i class="bi bi-gear fs-6 me-2 text-brand-primary"></i> Account Settings
                                </a>

                                <div class="my-2 border-top"></div>

                                <form action="{{ route('guest.logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="mobile-menu-link text-danger border-0 bg-transparent w-100 text-start">
                                        <i class="bi bi-box-arrow-right fs-6 me-2"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Desktop Account Pill Dropdown -->
                        <div class="dropdown user-menu-trigger px-2 py-1 rounded-pill d-none d-lg-block">
                            <div class="d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="{{ auth()->user()->avatar ?? asset('images/profile.jpg') }}"
                                     alt="Profile" width="30" height="30" class="rounded-circle border">
                                <i class="bi bi-chevron-down text-brand-primary user-menu-chevron"></i>
                            </div>
                            <ul class="dropdown-menu dropdown-menu-end p-3 mt-2 shadow-sm border user-menu-dropdown" aria-labelledby="userDropdown">
                                <li class="p-2 mb-2 rounded-3 bg-brand-tint">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ auth()->user()->avatar ?? asset('images/profile.jpg') }}"
                                             alt="Profile Picture" width="42" height="42" class="rounded-circle border border-white shadow-sm">
                                        <div class="overflow-hidden">
                                            <p class="m-0 fw-bold text-brand-ink text-truncate small">{{ auth()->user()->name }}</p>
                                            <p class="m-0 text-brand-primary fw-semibold user-account-role">
                                                {{ auth()->user()->role === 'host' ? 'Host Portfolio' : 'Personal Account' }}
                                            </p>
                                            <p class="m-0 text-truncate user-account-email">{{ auth()->user()->email }}</p>
                                        </div>
                                    </div>
                                </li>
                                @if(auth()->user()->role !== 'host')
                                    <li>
                                        <a class="dropdown-item fw-semibold rounded py-2 small d-flex align-items-center text-brand-primary" href="{{ route('guest.upgrade.form') }}">
                                            <i class="bi bi-arrow-up-circle me-2"></i> Convert to host account
                                        </a>
                                    </li>
                                    <hr class="my-2 opacity-50">
                                @endif
                                @if(auth()->user()->role === 'host')
                                    <li>
                                        <a class="dropdown-item fw-medium rounded py-2 small" href="{{ route('host.dashboard') }}">
                                            <i class="bi bi-speedometer2 me-2 text-brand-primary"></i> Host Dashboard
                                        </a>
                                    </li>
                                @endif
                                <li>
                                    <a class="dropdown-item fw-medium rounded py-2 small" href="{{ route('guest.reservations') }}">
                                        <i class="bi bi-calendar-check me-2 text-brand-primary"></i> My Reservations
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item fw-medium rounded py-2 small" href="{{ route('guest.settings') }}">
                                        <i class="bi bi-gear me-2 text-brand-primary"></i> Account Settings
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider opacity-50"></li>
                                <li>
                                    <form action="{{ route('guest.logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item fw-semibold text-danger py-2 rounded small d-flex align-items-center">
                                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endauth

                    @guest
                        <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2 w-100">
                            <a href="{{ route('guest.login') }}" class="btn btn-brand-outline border-0 btn-sm px-3 fw-semibold text-center shadow-none">
                                Login
                            </a>
                            <a href="{{ route('guest.register') }}" class="btn btn-brand-primary btn-sm px-3 fw-semibold text-center shadow-sm rounded-pill">
                                Sign Up
                            </a>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <main class="layout-main overflow-hidden px-1">
        @yield('content')
    </main>

    <footer id="contact" class="py-5 site-footer overflow-hidden">
        <div class="container pt-4 px-3 px-md-5">
            @php
                $siteName = $siteSettings && $siteSettings->site_name ? $siteSettings->site_name : 'E-Rent';
                $tagline = $siteSettings && $siteSettings->tagline ? $siteSettings->tagline : 'A refined platform for curating residences and booking stays with ease.';
            @endphp

            <div class="row g-4 g-lg-5">
                <div class="col-lg-4">
                    <h5 class="fw-bold mb-3 text-white d-flex align-items-center gap-2 footer-brand-title">
                        <img src="{{ $logoPath }}" alt="" width="24" height="24" class="footer-brand-logo">
                        {{ $siteName }}
                    </h5>
                    <p class="mb-4 small footer-brand-desc">
                        {{ $tagline }}
                    </p>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn rounded-circle p-0 d-flex align-items-center justify-content-center footer-social-link">
                            <i class="fab fa-facebook-f footer-social-icon"></i>
                        </a>
                        <a href="#" class="btn rounded-circle p-0 d-flex align-items-center justify-content-center footer-social-link">
                            <i class="fab fa-instagram footer-social-icon"></i>
                        </a>
                        <a href="#" class="btn rounded-circle p-0 d-flex align-items-center justify-content-center footer-social-link">
                            <i class="fab fa-twitter footer-social-icon"></i>
                        </a>
                    </div>
                </div>

                <div class="col-6 col-md-3 col-lg-2">
                    <h6 class="fw-bold text-uppercase mb-4 footer-heading">Platform</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="footer-nav-link small">About Us</a></li>
                        <li class="mb-2"><a href="#" class="footer-nav-link small">List Property</a></li>
                        <li class="mb-2"><a href="#" class="footer-nav-link small">How It Works</a></li>
                        <li><a href="#" class="footer-nav-link small">FAQ</a></li>
                    </ul>
                </div>

                <div class="col-6 col-md-3 col-lg-2">
                    <h6 class="fw-bold text-uppercase mb-4 footer-heading">Compliance</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="footer-nav-link small">Privacy Policy</a></li>
                        <li class="mb-2"><a href="#" class="footer-nav-link small">Terms of Service</a></li>
                        <li><a href="#" class="footer-nav-link small">Cookie Policy</a></li>
                    </ul>
                </div>

                <div class="col-lg-4">
                    <div class="p-4 rounded-4 footer-newsletter-card">
                        <h6 class="fw-bold text-white mb-1 small">Stay Updated</h6>
                        <p class="small mb-3 footer-newsletter-text">Join our operations updates list for curated rental metrics.</p>
                        <form class="d-flex flex-column flex-sm-row gap-2">
                            <input type="email" class="form-control text-white rounded-pill ps-3 py-2 shadow-none footer-newsletter-input"
                                   placeholder="Your operational email">
                            <button type="submit" class="btn btn-brand-primary rounded-pill px-4 py-2 fw-semibold small shadow-sm footer-newsletter-btn">
                                Join
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <hr class="mt-5 mb-4 footer-divider">

            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <span class="small footer-copyright">&copy; 2026 {{ $siteName }} Inc. All structural rights reserved.</span>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</body>
</html>