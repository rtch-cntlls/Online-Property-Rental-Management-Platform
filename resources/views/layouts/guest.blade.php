<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Premium Property Operations Platform</title>
    <meta name="description" content="Discover beautiful apartments, houses, and condos for rent. Modern living starts here.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="{{ asset('css/guest/layout.css')}}">
    <link rel="stylesheet" href="{{ asset('css/guest/landing.css')}}">
    <link rel="preload" href="/font/font.ttf" as="font" type="font/ttf" crossorigin>
</head>
<body class="bg-white text-dark" style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">

    <nav class="navbar navbar-expand-lg bg-white fixed-top py-3" style="border-bottom: 1px solid rgba(0, 0, 0, 0.06); backdrop-filter: blur(8px); background: rgba(255, 255, 255, 0.95) !important;">
        <div class="container  px-md-5">
            <a class="navbar-brand fw-bold text-dark d-flex align-items-center logo gap-2" href="{{ url('/') }}" style="letter-spacing: -0.5px;">
                @php
                    $logoPath = $siteSettings && $siteSettings->site_logo 
                                ? asset('settings/' . $siteSettings->site_logo) 
                                : asset('images/NewLogo.png');
                
                    $siteName = $siteSettings && $siteSettings->site_name ? $siteSettings->site_name : 'E-Rent';
                
                    $nameLength = strlen($siteName);
                    $normalPart = $nameLength > 5 ? substr($siteName, 0, $nameLength - 5) : '';
                    $redPart = substr($siteName, -5);
                @endphp
                <img src="{{ $logoPath }}" alt="{{ $siteName }} Logo" width="45" height="50" style="object-fit: contain;">
                <div class="d-flex flex-column lh-1">
                    <span class="text-brand">{{ $normalPart }}<span>{{ $redPart }}</span></span>
                    <small class="mt-1 fw-normal font-monospace text-uppercase" style="font-size: 0.8rem;">Property Rental Marketplace</small>
                </div>
            </a>

            <button class="navbar-toggler border-0 shadow-none px-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon" style="width: 24px; height: 24px;"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
                <ul class="navbar-nav gap-2 gap-lg-4 align-items-lg-center mx-auto my-3 my-lg-0">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-secondary modern-link d-flex align-items-center gap-2 px-2 py-1 transition-all" href="{{ url('/') }}">
                            <img src="{{ asset('images/home.png') }}" alt="Home" width="20" height="20">
                            <span>Home</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-secondary modern-link d-flex align-items-center gap-2 px-2 py-1 transition-all" href="{{ route('guest.properties.index') }}">
                            <img src="{{ asset('images/property.png') }}" alt="Properties" width="20" height="20">
                            <span>Properties</span>
                        </a>
                    </li>
                </ul>

                <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-3 pt-3 pt-lg-0 border-top border-light-subtle border-top-lg-0">
                    @auth
                        <div class="d-lg-none p-3 mb-2 rounded-3 bg-light">
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ auth()->user()->avatar ?? asset('images/profile.jpg') }}" 
                                     alt="Profile Picture" width="44" height="44" class="rounded-circle border border-white shadow-sm">
                                <div class="overflow-hidden">
                                    <p class="m-0 fw-bold text-dark text-truncate small">{{ auth()->user()->name }}</p>
                                    <p class="m-0 text-orange fw-medium" style="font-size: 11px; letter-spacing: 0.3px; text-transform: uppercase;">
                                        {{ auth()->user()->role === 'host' ? 'Host Portfolio' : 'Personal Account' }}
                                    </p>
                                    <p class="m-0 text-muted text-truncate" style="font-size: 11px;">{{ auth()->user()->email }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="dropdown bg-light pe-2 rounded-pill d-none d-lg-block">
                            <div class="d-flex align-items-center gap-2 cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                                <div class="position-relative">
                                    <img src="{{ auth()->user()->avatar ?? asset('images/profile.jpg') }}" 
                                         alt="Profile" width="34" height="34" class="rounded-circle border border-dark">
                                </div>
                                <i class="bi bi-chevron-down text-muted small" style="font-size: 0.75rem;"></i>
                            </div>
                            <ul class="dropdown-menu dropdown-menu-end p-3 mt-3 shadow-lg border border-light-subtle" aria-labelledby="userDropdown" style="min-width: 290px; border-radius: 12px;">
                                <li class="p-2 mb-2 rounded-3 bg-light">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ auth()->user()->avatar ?? asset('images/profile.jpg') }}" 
                                             alt="Profile Picture" width="48" height="48" class="rounded-circle border border-white shadow-sm">
                                        <div class="overflow-hidden">
                                            <p class="m-0 fw-bold text-dark text-truncate small">{{ auth()->user()->name }}</p>
                                            <p class="m-0 text-orange fw-medium" style="font-size: 11px; letter-spacing: 0.3px; text-transform: uppercase;">
                                                {{ auth()->user()->role === 'host' ? 'Host Portfolio' : 'Personal Account' }}
                                            </p>
                                            <p class="m-0 text-muted text-truncate" style="font-size: 11px;">{{ auth()->user()->email }}</p>
                                        </div>
                                    </div>
                                </li> 
                                @if(auth()->user()->role !== 'host')
                                    <li>
                                        <a class="dropdown-item fw-medium rounded py-2 small d-flex align-items-center text-orange" href="{{ route('guest.upgrade.form') }}">
                                            <i class="bi bi-arrow-up-circle me-2"></i> Convert to host account
                                        </a>
                                    </li>
                                    <hr class="my-2 opacity-50">
                                @endif
                                @if(auth()->user()->role === 'host')
                                    <li>
                                        <a class="dropdown-item fw-medium rounded py-2 small" href="{{ route('host.dashboard') }}">
                                            <i class="bi bi-speedometer2 me-2 text-muted"></i> Host Dashboard
                                        </a>
                                    </li>
                                @endif
                                <li>
                                    <a class="dropdown-item fw-medium rounded py-2 small" href="{{ route('guest.reservations') }}">
                                        <i class="bi bi-calendar-check me-2 text-muted"></i> My Reservations
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item fw-medium rounded py-2 small" href="{{ route('guest.settings') }}">
                                        <i class="bi bi-gear me-2 text-muted"></i> Account Settings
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

                        <div class="d-lg-none d-flex flex-column gap-1 w-150">
                            @if(auth()->user()->role !== 'host')
                                <a class="btn btn-light text-start fw-medium rounded py-2 small d-flex align-items-center text-orange" href="{{ route('guest.upgrade.form') }}">
                                    <i class="bi bi-arrow-up-circle me-2"></i> Convert to host account
                                </a>
                            @endif
                            @if(auth()->user()->role === 'host')
                                <a class="btn btn-light text-start fw-medium rounded py-2 small" href="{{ route('host.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-2 text-muted"></i> Host Dashboard
                                </a>
                            @endif
                            <a class="btn btn-light text-start fw-medium rounded py-2 small" href="{{ route('guest.reservations') }}">
                                <i class="bi bi-calendar-check me-2 text-muted"></i> My Reservations
                            </a>
                            <a class="btn btn-light text-start fw-medium rounded py-2 small" href="{{ route('guest.settings') }}">
                                <i class="bi bi-gear me-2 text-muted"></i> Account Settings
                            </a>
                            <form action="{{ route('guest.logout') }}" method="POST" class="mt-1">
                                @csrf
                                <button type="submit" class="btn btn-danger text-start fw-semibold py-2 rounded small d-flex align-items-center w-100">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </button>
                            </form>
                        </div>
                    @endauth

                    @guest
                        <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2 w-100">
                            <a href="{{ route('guest.login') }}" class="btn btn-outline-dark btn-sm px-4 fw-semibold text-center transition-all shadow-none">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Login
                            </a>
                            <a href="{{ route('guest.register') }}" class="btn btn-primary btn-sm px-4 fw-semibold text-center transition-all shadow-sm">
                                <i class="bi bi-person-plus me-1"></i> Sign Up
                            </a>
                        </div>
                    @endguest
                </div>            
            </div>
        </div>
    </nav>

    <main style="padding-top: 4.5rem;">
        @yield('content')
    </main>

    <footer id="contact" class="py-5" style="background: #0a0a0a; color: #e5e7eb; border-top: 1px solid #1f2937;">
        <div class="container pt-4">
            @php
                $siteName = $siteSettings && $siteSettings->site_name ? $siteSettings->site_name : 'E-Rent';
                $tagline = $siteSettings && $siteSettings->tagline ? $siteSettings->tagline : 'A simple and reliable platform for listing properties and booking stays with ease.';
            @endphp
            
            <div class="row g-5">
                <div class="col-lg-4">
                    <h5 class="fw-bold mb-3 text-white d-flex align-items-center gap-2" style="letter-spacing: -0.5px;">
                        <img src="{{ $logoPath }}" alt="" width="24" height="24" style="filter: brightness(0) invert(1);">
                        {{ $siteName }}
                    </h5>
                    <p class="mb-4 small" style="color: #9ca3af; max-width: 320px; line-height: 1.6;">
                        {{ $tagline }}
                    </p>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-dark rounded-circle p-0 d-flex align-items-center justify-content-center transition-all" style="width: 36px; height: 36px; background: #171717; border: 1px solid #262626;">
                            <i class="fab fa-facebook-f text-secondary" style="font-size: 0.85rem; color: #a3a3a3 !important;"></i>
                        </a>
                        <a href="#" class="btn btn-dark rounded-circle p-0 d-flex align-items-center justify-content-center transition-all" style="width: 36px; height: 36px; background: #171717; border: 1px solid #262626;">
                            <i class="fab fa-instagram text-secondary" style="font-size: 0.85rem; color: #a3a3a3 !important;"></i>
                        </a>
                        <a href="#" class="btn btn-dark rounded-circle p-0 d-flex align-items-center justify-content-center transition-all" style="width: 36px; height: 36px; background: #171717; border: 1px solid #262626;">
                            <i class="fab fa-twitter text-secondary" style="font-size: 0.85rem; color: #a3a3a3 !important;"></i>
                        </a>
                    </div>
                </div>            
    
                <div class="col-6 col-md-3 col-lg-2">
                    <h6 class="fw-bold text-uppercase mb-4" style="color: #f5f5f5; font-size: 0.72rem; letter-spacing: 1px;">Platform</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="footer-link small">About Us</a></li>
                        <li class="mb-2"><a href="#" class="footer-link small">List Property</a></li>
                        <li class="mb-2"><a href="#" class="footer-link small">How It Works</a></li>
                        <li><a href="#" class="footer-link small">FAQ</a></li>
                    </ul>
                </div>
    
                <div class="col-6 col-md-3 col-lg-2">
                    <h6 class="fw-bold text-uppercase mb-4" style="color: #f5f5f5; font-size: 0.72rem; letter-spacing: 1px;">Compliance</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="footer-link small">Privacy Policy</a></li>
                        <li class="mb-2"><a href="#" class="footer-link small">Terms of Service</a></li>
                        <li><a href="#" class="footer-link small">Cookie Policy</a></li>
                    </ul>
                </div>
    
                <div class="col-lg-4">
                    <div class="p-4 rounded-4" style="background: #171717 !important; border: 1px solid #262626;">
                        <h6 class="fw-bold text-white mb-1 small">Stay Updated</h6>
                        <p class="small mb-3" style="color: #9ca3af;">Join our operations updates list for curated rental metrics.</p>
                        <form class="d-flex position-relative align-items-center">
                            <input type="email" class="form-control text-white rounded-pill ps-4 py-2 shadow-none" 
                                   placeholder="Your operational email" style="background: #0a0a0a; border: 1px solid #262626; font-size: 0.85rem; padding-right: 80px;">
                            <button class="btn btn-primary rounded-pill px-3 py-1.5 position-absolute end-0 me-1 fw-semibold small shadow-sm" 
                                    style="font-size: 0.8rem;">
                                Join
                            </button>
                        </form>
                    </div>
                </div>
            </div>
    
            <hr class="mt-5 mb-4" style="border-top: 1px solid #262626; opacity: 1;">
            
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <span class="small" style="color: #737373;">&copy; 2026 {{ $siteName }} Inc. All structural rights reserved.</span>
                </div>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>