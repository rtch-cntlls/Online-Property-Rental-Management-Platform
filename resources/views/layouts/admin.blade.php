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
    <link rel="stylesheet" href="{{ asset('css/admin/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/mobile.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/host-details.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="offcanvas-backdrop fade d-lg-none" id="sidebarBackdrop" style="display:none; z-index: 1055;"></div>

    <aside class="app-sidebar" id="appSidebar">
        @php
            $logoPath = $siteSettings && $siteSettings->site_logo 
                ? asset('settings/' . $siteSettings->site_logo) 
                : asset('images/NewLogo.png');
    
            $siteName = $siteSettings && $siteSettings->site_name ? $siteSettings->site_name : 'E-Rent';
            $nameLength = strlen($siteName);
            $normalPart = $nameLength > 5 ? substr($siteName, 0, $nameLength - 5) : '';
            $redPart = substr($siteName, -5);
            $adminUser = Auth::guard('admin')->user();
        @endphp
    
        <div class="d-flex align-items-center justify-content-center">
            <a href="{{ route('admin.dashboard') }}" class="app-sidebar-brand logo text-decoration-none flex-grow-1">
                <img src="{{ $logoPath }}" alt="{{ $siteName }} Logo" width="40" class="rounded me-1">
                <span class="mb-0 brand-text">{{ $normalPart }}<span style="color: var(--sidebar-active-accent);">{{ $redPart }}</span></span>
            </a>
            <button type="button" class="btn-close d-lg-none shadow-none mb-3" id="sidebarCloseBtn" aria-label="Close"></button>
        </div>
        
        <div class="app-sidebar-scroll-body">
            
            <div class="sidebar-group-label">Analytics</div>
            <div class="sidebar-nav-list mb-2">
                <a class="sidebar-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-activity"></i> <span>Overview Metrics</span>
                </a>
                <a class="sidebar-nav-link {{ request()->routeIs('admin.host') ? 'active' : '' }}" href="{{ route('admin.host') }}">
                    <i class="bi bi-bar-chart-steps"></i> <span>Hosts Analytics</span>
                </a>
            </div>
    
            <div class="sidebar-group-label">Management</div>
            <div class="sidebar-nav-list mb-2">
                <a class="sidebar-nav-link {{ request()->routeIs('admin.users.index') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                    <i class="bi bi-people-fill"></i> <span>Users Directory</span>
                </a>
                <a class="sidebar-nav-link {{ request()->routeIs('admin.properties.index') ? 'active' : '' }}" href="{{ route('admin.properties.index') }}">
                    <i class="bi bi-building"></i> <span>Properties List</span>
                </a>
                <a class="sidebar-nav-link {{ request()->routeIs('admin.hosts.index') ? 'active' : '' }}" href="{{ route('admin.hosts.index') }}">
                    <i class="bi bi-people"></i> <span>Hosts List</span>
                </a>
            </div>
    
            <div class="sidebar-group-label">Configuration</div>
            <div class="sidebar-nav-list mb-2">
                <a class="sidebar-nav-link {{ request()->routeIs('admin.profile.index') ? 'active' : '' }}" href="{{ route('admin.profile.index') }}">
                    <i class="bi bi-person-circle"></i> <span>Profile Settings</span>
                </a>
                <a class="sidebar-nav-link {{ request()->routeIs('admin.settings.index') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}">
                    <i class="bi bi-sliders2-vertical"></i> <span>Site Settings</span>
                </a>
            </div>
        </div>
    
        <div class="app-sidebar-footer">
            <div class="sidebar-user-card">
                <div class="sidebar-user-avatar">
                    {{ strtoupper(substr($adminUser->name ?? 'A', 0, 1)) }}
                </div>
                <div class="overflow-hidden" style="line-height: 1.2;">
                    <span class="d-block text-dark fw-semibold text-truncate" style="font-size: 0.8rem;">{{ $adminUser->name ?? 'System Admin' }}</span>
                    <span class="d-block text-secondary text-truncate" style="font-size: 0.7rem;">Administrator</span>
                </div>
            </div>

            <a href="#" class="sidebar-nav-link text-danger mt-1" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-right text-danger"></i> <span>Log Out</span>
            </a>
            <form id="logout-form" action="#" method="POST" class="d-none">@csrf</form>
        </div>
    </aside>

    <div class="app-main-container">
        
        <header class="mobile-top-bar bg-white border-bottom px-3 py-2 d-flex align-items-center justify-content-between sticky-top shadow-sm">
            <button class="btn btn-light border btn-sm px-2 py-1 shadow-none" id="sidebarToggleBtn" type="button">
                <i class="bi bi-list fs-5"></i>
            </button>
            <span class="fw-bold text-dark fs-6">@yield('page_heading', 'Admin Dashboard Workspace')</span>
            <a href="{{ url('/') }}" class="btn btn-light border btn-sm px-2 py-1 text-secondary">
                <i class="bi bi-arrow-up-right-circle"></i>
            </a>
        </header>

        <header class="app-topbar d-none d-lg-flex align-items-center justify-content-between">
            <div>
                <span class="topbar-view-heading fs-6">@yield('page_heading', 'Admin Dashboard Workspace')</span>
            </div>
            
            <div class="d-flex align-items-center gap-3"> 
                <a class="d-flex align-items-center text-decoration-none gap-2 ps-3 border-start" href="{{ route('admin.profile.index') }}" style="border-color: var(--sidebar-border) !important;">
                    <div class="text-end d-none d-sm-block">
                        <span class="d-block text-dark fw-semibold fs-7" style="line-height: 1.1;">{{ $adminUser->name ?? 'System Admin' }}</span>
                        <span class="text-muted fs-8">Administrator</span>
                    </div>
                    <img id="profilePreview" src="{{ isset($adminUser->profile_image) ? asset('admins/' . $adminUser->profile_image) : asset('images/profile.jpg') }}"
                        alt="User Avatar"
                        class="rounded-circle border"
                        width="32" height="32" style="object-fit: cover;">
                </a> 
            </div>
        </header>
 
        <main class="app-content-body bg-light">
            @yield('content')
        </main> 
             
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('appSidebar');
            const toggleBtn = document.getElementById('sidebarToggleBtn');
            const closeBtn = document.getElementById('sidebarCloseBtn');
            const backdrop = document.getElementById('sidebarBackdrop');

            function openSidebar() {
                sidebar.classList.add('show');
                backdrop.style.display = 'block';
                setTimeout(() => backdrop.classList.add('show'), 10);
            }

            function closeSidebar() {
                sidebar.classList.remove('show');
                backdrop.classList.remove('show');
                setTimeout(() => backdrop.style.display = 'none', 300);
            }

            if (toggleBtn) toggleBtn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if (backdrop) backdrop.addEventListener('click', closeSidebar);
            
            sidebar.querySelectorAll('.sidebar-nav-link').forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth < 992) {
                        closeSidebar();
                    }
                });
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>