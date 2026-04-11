<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Host Dashboard') - E-Rent</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/host/layout.css') }}">
</head>
<body>

    <div class="d-flex">
        <nav class="sidebar vh-100 position-fixed d-flex flex-column">
            <div class="profile-card">
                <img src="{{ auth()->user()->avatar ?? asset('images/profile.jpg') }}" alt="Profile">
                <h6>{{ auth()->user()->name }}</h6>
                <small>{{ auth()->user()->email }}</small>
            </div>

            <div class="px-2 mb-3">
                <small class="text-uppercase fw-bold text-muted opacity-50 px-4" style="font-size: 0.7rem; letter-spacing: 1px;">Menu</small>
            </div>

            <ul class="nav flex-column mb-auto">
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-3 @if(request()->routeIs('host.dashboard')) active @endif"
                       href="{{ route('host.dashboard') }}">
                        <i class="bi bi-grid-1x2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-3 @if(request()->routeIs('host.properties')) active @endif"
                       href="{{ route('host.properties') }}">
                        <i class="bi bi-houses"></i> My Properties
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-3 @if(request()->routeIs('host.reservations')) active @endif"
                       href="{{ route('host.reservations') }}">
                        <i class="bi bi-calendar-check"></i> Reservations
                    </a>
                </li>
            </ul>

            <div class="p-3 border-top">
                <a href="#" class="nav-link text-danger d-flex align-items-center gap-3">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </a>
            </div>
        </nav>

        <div class="flex-grow-1 main-content">
            <header class="top-navbar px-4 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">@yield('title')</h5>
                <div class="d-flex gap-3 align-items-center">
                    <a href="{{ url('/') }}" class="btn-website btn-sm text-decoration-none text-dark d-flex align-items-center gap-2">
                        <i class="bi bi-arrow-up-right-circle"></i> View Website
                    </a>
                </div>
            </header>

            <main class="p-4">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>