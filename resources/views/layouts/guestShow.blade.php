<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-rent') - Find Your Perfect Rental Home</title>
    <meta name="description" content="Discover beautiful apartments, houses, and condos for rent. Modern living starts here.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="{{ asset('css/guest/layout.css')}}">
</head>
<body class="bg-light text-dark">
    <nav class="navbar navbar-expand-lg bg-white fixed-top py-3" style="border-bottom: 1px solid rgba(0, 0, 0, 0.06); backdrop-filter: blur(8px); background: rgba(255, 255, 255, 0.95) !important;">
        <div class="container">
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

            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav gap-4 align-items-center">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-secondary modern-link d-flex align-items-center gap-2 px-2 py-1 transition-all" href="{{ url('/') }}">
                            <img src="{{ asset('images/home.png') }}" alt="Home" width="22" height="22">
                            <span>Home</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-secondary modern-link d-flex align-items-center gap-2 px-2 py-1 transition-all" href="{{ route('guest.properties.index') }}">
                            <img src="{{ asset('images/property.png') }}" alt="Properties" width="22" height="22">
                            <span>Properties</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="d-none d-lg-flex align-items-center gap-3">
                @auth
                    <div class="dropdown bg-light pe-2 rounded-pill">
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
                @endauth
                @guest
                    <a href="{{ route('guest.login') }}" class="btn btn-link text-decoration-none text-secondary btn-sm px-3">Login</a>
                    <a href="{{ route('guest.register') }}" class="btn btn-orange btn-sm rounded-0">
                        Sign Up
                    </a>
                @endguest
            </div>            
        </div>
    </nav>
    <main class="pt-5">
        @yield('content')
    </main>  
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
