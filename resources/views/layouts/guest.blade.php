<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Find Your Perfect Rental Home</title>
    <meta name="description" content="Discover beautiful apartments, houses, and condos for rent. Modern living starts here.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="{{ asset('css/guest/layout.css')}}">
</head>
<body class="bg-light text-dark">
    <nav class="navbar navbar-expand-lg bg-white shadow-sm fixed-top py-2">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary fs-4 d-flex align-items-center logo" href="{{ url('/') }}">
                @php
                    $logoPath = $siteSettings && $siteSettings->site_logo 
                                ? asset('settings/' . $siteSettings->site_logo) 
                                : asset('images/logo.png');
            
                    $siteName = $siteSettings && $siteSettings->site_name ? $siteSettings->site_name : 'E-Rent';
            
                    $nameLength = strlen($siteName);
                    $normalPart = $nameLength > 5 ? substr($siteName, 0, $nameLength - 5) : '';
                    $redPart = substr($siteName, -5);
                @endphp
                <img src="{{ $logoPath }}" alt="{{ $siteName }} Logo" width="40">
                <span>{{ $normalPart }}</span><span class="text-danger">{{ $redPart }}</span>
            </a>
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav gap-3 align-items-center">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold modern-link d-flex align-items-center gap-2" href="{{ url('/') }}">
                            <img src="{{ asset('images/home.png') }}" alt="Home" width="22" height="22">
                            <span>Home</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold modern-link d-flex align-items-center gap-2" href="#properties">
                            <img src="{{ asset('images/property.png') }}" alt="Properties" width="22" height="22">
                            <span>Properties</span>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="d-none d-lg-flex align-items-center">
                @auth
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="{{ auth()->user()->avatar ?? asset('images/profile.jpg') }}" 
                                alt="Profile" width="30" height="30" class="rounded-circle">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end p-3 mt-3 shadow-sm" aria-labelledby="userDropdown" style="min-width: 280px;">
                           <a class="dropdown-item py-2 rounded" href="">
                                <div class="d-flex align-items-center gap-2">
                                    <div>
                                        <img src="{{ auth()->user()->avatar ?? asset('images/profile.jpg') }}" 
                                        alt="Profile Picture" width="60" height="60" class="rounded-circle mb-2">
                                    </div>
                                    <div>
                                        <p class="m-0 fw-semibold">{{ auth()->user()->name }}</p>
                                        <p class="m-0" style="font-size: 12px;">
                                            @if(auth()->user()->role === 'user')
                                                Personal Account
                                            @elseif(auth()->user()->role === 'host')
                                                Host Account
                                            @endif
                                        </p>
                                        <p class="m-0" style="font-size: 13px;">{{ auth()->user()->email }}</p>
                                    </div>
                                </div>
                           </a> 
                           @if(auth()->user()->role !== 'host')
                                <a class="dropdown-item fw-medium rounded" href="{{ route('guest.upgrade.form') }}">
                                    Convert to host account
                                </a>
                                <hr>
                            @endif
                            @if(auth()->user()->role === 'host')
                                <a class="dropdown-item fw-medium rounded"  href="{{ route('host.dashboard') }}">
                                    Host Dashboard
                                </a>
                            @endif
                            <li>
                                <a class="dropdown-item fw-semibold rounded py-2" href="{{ route('guest.settings') }}">
                                    Account Settings
                                </a>
                            </li>                 
                            <li>
                                <form action="{{ route('guest.logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item fw-medium py-2 rounded">
                                        Logout
                                    </button>
                                </form>
                            </li>                            
                        </ul>
                    </div>
                @endauth
                @guest
                    <a href="{{ route('guest.login') }}" class="nav-link fw-semibold modern-link me-2">Login</a>
                    <a href="{{ route('guest.register') }}" class="btn btn-primary px-3 py-2 rounded-pill shadow-sm">
                        Sign Up
                    </a>
                @endguest
            </div>            
        </div>
    </nav>
    <main class="pt-5">
        @yield('content')
    </main>
    <footer id="contact" class="py-5 mt-5" style="background: #f9fafb;">
        <div class="container">
            <div class="row g-4">
                @php
                    $siteName = $siteSettings && $siteSettings->site_name ? $siteSettings->site_name : 'E-Rent';
                    $tagline = $siteSettings && $siteSettings->tagline ? $siteSettings->tagline : 'A simple and reliable platform for listing properties and booking stays with ease.';
                @endphp
                <div class="col-md-4">
                    <h4 class="fw-bold mb-2">{{ $siteName }}</h4>
                    <p class="text-muted mb-3" style="max-width: 260px;">
                        {{ $tagline }}
                    </p>
                    <div class="d-flex gap-3 mt-3">
                        <i class="fab fa-facebook fa-lg text-muted"></i>
                        <i class="fab fa-instagram fa-lg text-muted"></i>
                        <i class="fab fa-twitter fa-lg text-muted"></i>
                    </div>
                </div>            
                <div class="col-md-2">
                    <h6 class="fw-semibold mb-3">Explore</h6>
                    <ul class="list-unstyled small">
                        <li><a href="#" class="text-muted text-decoration-none d-block mb-2">About Us</a></li>
                        <li><a href="#" class="text-muted text-decoration-none d-block mb-2">List Your Property</a></li>
                        <li><a href="#" class="text-muted text-decoration-none d-block mb-2">How It Works</a></li>
                        <li><a href="#" class="text-muted text-decoration-none d-block">FAQ</a></li>
                    </ul>
                </div>
                <div class="col-md-2">
                    <h6 class="fw-semibold mb-3">Legal</h6>
                    <ul class="list-unstyled small">
                        <li><a href="#" class="text-muted text-decoration-none d-block mb-2">Privacy Policy</a></li>
                        <li><a href="#" class="text-muted text-decoration-none d-block mb-2">Terms of Service</a></li>
                        <li><a href="#" class="text-muted text-decoration-none d-block">Cookie Policy</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-semibold mb-2">Stay Updated</h6>
                    <p class="text-muted small mb-3">
                        Join our mailing list to receive new rental listings and updates.
                    </p>
                    <form class="d-flex">
                        <input type="email" class="form-control rounded-pill me-2" placeholder="Your email">
                        <button class="btn btn-dark rounded-pill px-4">Join</button>
                    </form>
                </div>
            </div>
            <hr class="mt-5 mb-3">
            <div class="text-center small text-muted">
                &copy; 2025 E-rent. All rights reserved.
            </div>
        </div>
    </footer>    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
