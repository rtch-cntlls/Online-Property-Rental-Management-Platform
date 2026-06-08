<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - {{ $siteSettings->site_name ?? 'E-Rent' }}</title>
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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        .fs-7 { font-size: 0.8rem !important; }
        .fs-8 { font-size: 0.72rem !important; }
    </style>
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
    
        <a href="{{ route('admin.dashboard') }}" class="app-sidebar-brand logo" style="margin-bottom: 1.5rem;">
            <img src="{{ $logoPath }}" alt="{{ $siteName }} Logo" width="28" class="rounded me-1">
            <span class="mb-0 text-dark">{{ $normalPart }}<span style="color: var(--panel-brand-accent);">{{ $redPart }}</span></span>
        </a>
        
        <div class="app-sidebar-scroll-body">
            
            <div class="sidebar-group-label">Analytics</div>
            <div class="sidebar-nav-list mb-3 mt-2">
                <a class="sidebar-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-activity"></i> Overview Metrics
                </a>
                <a class="sidebar-nav-link {{ request()->routeIs('admin.host') ? 'active' : '' }}" href="{{ route('admin.host') }}">
                    <i class="bi bi-bar-chart-steps"></i> Hosts Analytics
                </a>
            </div>
    
            <div class="sidebar-group-label">Management</div>
            <div class="sidebar-nav-list mb-3">
                <a class="sidebar-nav-link {{ request()->routeIs('admin.properties.index') ? 'active' : '' }}" href="{{ route('admin.properties.index') }}">
                    <i class="bi bi-building"></i> Properties List
                </a>
                <a class="sidebar-nav-link {{ request()->routeIs('admin.hosts.pending') ? 'active' : '' }}" href="{{ route('admin.hosts.pending') }}">
                    <i class="bi bi-hourglass-split"></i> Pending Approvals
                </a>
                <a class="sidebar-nav-link {{ request()->routeIs('admin.hosts.approved') ? 'active' : '' }}" href="{{ route('admin.hosts.approved') }}">
                    <i class="bi bi-patch-check"></i> Approved Hosts
                </a>
                <a class="sidebar-nav-link {{ request()->routeIs('admin.hosts.rejected') ? 'active' : '' }}" href="{{ route('admin.hosts.rejected') }}">
                    <i class="bi bi-slash-circle"></i> Rejected Hosts
                </a>
            </div>
    
            <div class="sidebar-group-label">Configuration</div>
            <div class="sidebar-nav-list mb-3">
                <a class="sidebar-nav-link {{ request()->routeIs('admin.profile.index') ? 'active' : '' }}" href="{{ route('admin.profile.index') }}">
                    <i class="bi bi-person-circle"></i> Profile Settings
                </a>
                <a class="sidebar-nav-link {{ request()->routeIs('admin.password') ? 'active' : '' }}" href="{{ route('admin.password') }}">
                    <i class="bi bi-key-fill"></i> Change Password
                </a>
                <a class="sidebar-nav-link {{ request()->routeIs('admin.settings.index') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}">
                    <i class="bi bi-sliders2-vertical"></i> Site Settings
                </a>
            </div>
        </div>
    
        <div class="app-sidebar-footer">
            <a href="#" class="sidebar-nav-link text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-right text-danger"></i> Log Out
            </a>
            <form id="logout-form" action="#" method="POST" class="d-none">@csrf</form>
        </div>
    </aside>

    <div class="app-main-container">
        
        <header class="app-topbar d-flex align-items-center justify-content-between">
            <div>
                <span class="topbar-view-heading fs-6">@yield('page_heading', 'Dashboard Workspace')</span>
            </div>
            
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="utility-icon-btn" style="padding: 0.35rem;">
                    <i class="bi bi-bell fs-6"></i>
                    <span class="notification-indicator-dot" style="top: 4px; right: 4px; width: 5px; height: 5px;"></span>
                </button>
                
                <a class="d-flex align-items-center text-decoration-none gap-2 ps-3 border-start" href="{{ route('admin.profile.index') }}" style="border-color: var(--panel-border-color) !important;">
                    <div class="text-end d-none d-sm-block">
                        <span class="d-block text-dark fw-semibold fs-7" style="line-height: 1.1;">{{ Auth::guard('admin')->user()->name ?? 'System Admin' }}</span>
                        <span class="text-muted fs-8">Administrator</span>
                    </div>
                    <img id="profilePreview" src="{{ Auth::guard('admin')->user()->profile_image ? 
                        asset('admins/' . Auth::guard('admin')->user()->profile_image) : asset('images/admin-avatar.png') }}"
                        alt="User Avatar"
                        class="rounded-circle border"
                        width="32" height="32" style="object-fit: cover;">
                </a> 
            </div>
        </header>

        <main class="app-content-body">
            @yield('content')
        </main> 
             
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>