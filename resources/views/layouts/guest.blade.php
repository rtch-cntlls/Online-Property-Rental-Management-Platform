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
                        <a class="nav-link fw-semibold modern-link d-flex align-items-center gap-2" href="{{ route('guest.properties.index') }}">
                            <img src="{{ asset('images/property.png') }}" alt="Properties" width="22" height="22">
                            <span>Properties</span>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="d-none d-lg-flex align-items-center">
                @auth
                    <div class="dropdown">
                        <div class="d-flex align-items-center gap-2 cursor-pointer"  data-bs-toggle="dropdown" aria-expanded="false">
                            <a href="#" class="d-flex align-items-center text-decoration-none" id="userDropdown">
                                <img src="{{ auth()->user()->avatar ?? asset('images/profile.jpg') }}" 
                                    alt="Profile" width="30" height="30" class="rounded-circle">
                            </a>
                            <p class="m-0 fw-semibold">{{ auth()->user()->name }}</p>
                        </div>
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
                                <a class="dropdown-item fw-medium rounded" href="{{ route('guest.reservations') }}">
                                    My Reservations
                                </a>
                            </li>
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
    <footer id="contact" class="py-5 mt-5" style="background: #111827; color: #f9fafb;">
        <div class="container pt-4">
            @php
                $siteName = $siteSettings && $siteSettings->site_name ? $siteSettings->site_name : 'E-Rent';
                $tagline = $siteSettings && $siteSettings->tagline ? $siteSettings->tagline : 'A simple and reliable platform for listing properties and booking stays with ease.';
            @endphp
            
            <div class="row g-5">
                <div class="col-lg-4">
                    <h4 class="fw-bold mb-3 text-white">{{ $siteName }}</h4>
                    <p class="text-secondary mb-4" style="max-width: 300px; line-height: 1.6;">
                        {{ $tagline }}
                    </p>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-outline-secondary border-0 rounded-circle bg-dark p-2" style="width: 40px; height: 40px;">
                            <i class="fab fa-facebook-f text-white"></i>
                        </a>
                        <a href="#" class="btn btn-outline-secondary border-0 rounded-circle bg-dark p-2" style="width: 40px; height: 40px;">
                            <i class="fab fa-instagram text-white"></i>
                        </a>
                        <a href="#" class="btn btn-outline-secondary border-0 rounded-circle bg-dark p-2" style="width: 40px; height: 40px;">
                            <i class="fab fa-twitter text-white"></i>
                        </a>
                    </div>
                </div>            
    
                <div class="col-6 col-md-3 col-lg-2">
                    <h6 class="fw-bold text-white text-uppercase mb-4" style="font-size: 0.75rem; letter-spacing: 1px;">Explore</h6>
                    <ul class="list-unstyled">
                        <li class="mb-3"><a href="#" class="footer-link">About Us</a></li>
                        <li class="mb-3"><a href="#" class="footer-link">List Property</a></li>
                        <li class="mb-3"><a href="#" class="footer-link">How It Works</a></li>
                        <li><a href="#" class="footer-link">FAQ</a></li>
                    </ul>
                </div>
    
                <div class="col-6 col-md-3 col-lg-2">
                    <h6 class="fw-bold text-white text-uppercase mb-4" style="font-size: 0.75rem; letter-spacing: 1px;">Legal</h6>
                    <ul class="list-unstyled">
                        <li class="mb-3"><a href="#" class="footer-link">Privacy Policy</a></li>
                        <li class="mb-3"><a href="#" class="footer-link">Terms of Service</a></li>
                        <li><a href="#" class="footer-link">Cookie Policy</a></li>
                    </ul>
                </div>
    
                <div class="col-lg-4">
                    <div class="p-4 rounded-4" style="background: rgba(255,255,255,0.05);">
                        <h6 class="fw-bold text-white mb-2">Stay Updated</h6>
                        <p class="text-secondary small mb-3">Join our mailing list for the latest listings.</p>
                        <form class="d-flex position-relative">
                            <input type="email" class="form-control border-0 bg-dark text-white rounded-pill ps-4 py-3 shadow-none" 
                                   placeholder="Your email" style="font-size: 0.9rem;">
                            <button class="btn btn-primary rounded-pill px-4 py-2 position-absolute end-0 me-1 mt-1" 
                                    style="height: calc(100% - 8px); font-weight: 600;">
                                Join
                            </button>
                        </form>
                    </div>
                </div>
            </div>
    
            <hr class="mt-5 mb-4 border-secondary opacity-25">
            
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <span class="small text-secondary">&copy; 2026 {{ $siteName }}. All rights reserved.</span>
                </div>
            </div>
        </div>
    </footer>
    
    <style>
        .footer-link {
            color: #9ca3af;
            text-decoration: none;
            transition: color 0.2s ease;
            font-size: 0.9rem;
        }
        .footer-link:hover {
            color: #ffffff;
        }
        .bg-dark {
            background-color: #1f2937 !important;
        }
    </style>   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
