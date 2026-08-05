<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Host Dashboard') - {{ $siteSettings->site_name ?? 'E-Rent' }}</title>
    @php
        $faviconPath = isset($siteSettings) && $siteSettings->favicon 
            ? asset('settings/' . $siteSettings->favicon) 
            : asset('images/NewLogo.png');
    @endphp
    <link rel="icon" href="{{ $faviconPath }}" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="preload" href="/font/font.ttf" as="font" type="font/ttf" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/admin/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/host/index.css') }}">
    <link rel="stylesheet" href="{{ asset('css/host/calendar.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

    <aside class="app-sidebar">
        @php
            $logoPath = $siteSettings && $siteSettings->site_logo 
                ? asset('settings/' . $siteSettings->site_logo) 
                : asset('images/NewLogo.png');
    
            $siteName = $siteSettings && $siteSettings->site_name ? $siteSettings->site_name : 'E-Rent';
            $nameLength = strlen($siteName);
            $normalPart = $nameLength > 5 ? substr($siteName, 0, $nameLength - 5) : '';
            $redPart = substr($siteName, -5);
        @endphp
    
        <a href="{{ route('host.dashboard') }}" class="app-sidebar-brand logo">
            <img src="{{ $logoPath }}" alt="{{ $siteName }} Logo" width="28" class="rounded me-1">
            <span class="mb-0 text-dark">{{ $normalPart }}<span style="color: var(--panel-brand-accent);">{{ $redPart }}</span></span>
        </a>
        
        <div class="app-sidebar-scroll-body">
            
            <div class="sidebar-group-label">Analytics</div>
            <div class="sidebar-nav-list mb-2">
                <a class="sidebar-nav-link {{ request()->routeIs('host.dashboard') ? 'active' : '' }}" href="{{ route('host.dashboard') }}">
                    <i class="bi bi-grid-1x2"></i> <span>Dashboard Overview</span>
                </a>
            </div>
    
            <div class="sidebar-group-label">Management</div>
            <div class="sidebar-nav-list mb-2">
                <a class="sidebar-nav-link {{ request()->routeIs('host.properties*') ? 'active' : '' }}" href="{{ route('host.properties') }}">
                    <i class="bi bi-building"></i> <span>My Properties</span>
                </a>
                <a class="sidebar-nav-link {{ request()->routeIs('host.reservations*') ? 'active' : '' }}" href="{{ route('host.reservations') }}">
                    <i class="bi bi-calendar-check"></i> <span>Reservations</span>
                </a>
                <a class="sidebar-nav-link {{ request()->routeIs('host.billing.*') ? 'active' : '' }}" href="{{ route('host.billing.index') }}">
                    <i class="bi bi-receipt-cutoff"></i> <span>Billing Transactions</span>
                </a>
                <a class="sidebar-nav-link {{ request()->routeIs('payout.*') ? 'active' : '' }}" href="{{ route('payout.setup') }}">
                    <i class="bi bi-wallet2"></i> <span>Payout Settings</span>
                </a>
            </div>
            <div class="sidebar-group-label">Operations</div>
            <div class="sidebar-nav-list mb-2">
                <a class="sidebar-nav-link {{ request()->routeIs('host.calendar*') ? 'active' : '' }}" href="{{ route('host.calendar') }}">
                    <i class="bi bi-calendar-range"></i> <span>Multi-Calendar</span>
                </a>
                <a class="sidebar-nav-link {{ request()->routeIs('host.messages*') ? 'active' : '' }}" href="#">
                    <i class="bi bi-chat-dots"></i> <span>Guest Inbox</span>
                    <span class="badge bg-danger ms-auto rounded-pill" style="font-size: 9px;">3</span>
                </a>
                <a class="sidebar-nav-link {{ request()->routeIs('host.reviews*') ? 'active' : '' }}" href="#">
                    <i class="bi bi-star"></i> <span>Reviews & Ratings</span>
                </a>
            </div>
            <div class="sidebar-group-label">Business</div>
            <div class="sidebar-nav-list mb-2">
                <a class="sidebar-nav-link {{ request()->routeIs('host.maintenance*') ? 'active' : '' }}" href="#">
                    <i class="bi bi-tools"></i> <span>Maintenance & Tasks</span>
                </a>
            </div>
        </div>
    
        <div class="app-sidebar-footer">
            @auth
            <div class="sidebar-user-card">
                <div class="sidebar-user-avatar">
                    {{ strtoupper(substr(Auth::user()->name ?? 'H', 0, 1)) }}
                </div>
                <div class="overflow-hidden" style="line-height: 1.2;">
                    <span class="d-block text-dark fw-semibold text-truncate" style="font-size: 0.8rem;">{{ Auth::user()->name ?? 'Host' }}</span>
                    <span class="d-block text-secondary text-truncate" style="font-size: 0.7rem;">Verified Host</span>
                </div>
            </div>
            @endauth

            <a href="#" class="sidebar-nav-link text-danger mt-1" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-right text-danger"></i> <span>Log Out</span>
            </a>
            <form id="logout-form" action="/logout" method="POST" class="d-none">@csrf</form>
        </div>
    </aside>

    <div class="app-main-container">
        
        <header class="app-topbar d-flex align-items-center justify-content-between">
            <div>
                <span class="topbar-view-heading fs-6">@yield('page_heading', 'Host Workspace')</span>
            </div>
            
            <div class="d-flex align-items-center gap-3">
                <a href="{{ url('/') }}" class="btn btn-light border btn-sm fs-7 fw-medium d-flex align-items-center gap-1 py-1 px-2">
                    <i class="bi bi-arrow-up-right-circle"></i> View Site
                </a>
            </div>
        </header>

        <main class="app-content-body bg-light">
            @yield('content')
        </main> 
            
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>