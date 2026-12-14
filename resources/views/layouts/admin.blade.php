<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @php
        $siteName = isset($siteSettings) && $siteSettings && $siteSettings->site_name
            ? $siteSettings->site_name
            : config('app.name', 'E-Rent');

        $faviconPath = isset($siteSettings) && $siteSettings && $siteSettings->favicon
            ? asset('settings/' . $siteSettings->favicon)
            : asset('images/logo.png');

        $logoPath = isset($siteSettings) && $siteSettings && $siteSettings->site_logo
            ? asset('settings/' . $siteSettings->site_logo)
            : asset('images/logo.png');

        $adminUser = Auth::guard('admin')->user();
        $adminInitial = strtoupper(substr((string) ($adminUser->name ?? 'A'), 0, 1));
        $avatarPath = $adminUser->profile_image ?? null;
        $avatarSrc = $avatarPath
            ? (\Illuminate\Support\Str::startsWith($avatarPath, ['http://', 'https://', '/'])
                ? $avatarPath
                : asset('admins/' . $avatarPath))
            : asset('images/profile.jpg');
    @endphp

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin Panel') - {{ $siteName }}</title>

    <link rel="icon" href="{{ $faviconPath }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/overview/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/overview/property-overview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/host-analytics/activity.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/user/user.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/property-list/property.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/host/host.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/host/show.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/settings/profile.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/settings/site.css') }}">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('styles')
</head>
<body class="admin-panel-body bg-white">

    <div class="admin-backdrop d-lg-none" id="adminSidebarBackdrop"></div>

    <!-- Left Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar" aria-label="Admin Navigation">
        <div class="admin-sidebar-header d-flex align-items-center justify-content-between">
            <a href="{{ route('admin.dashboard') }}" class="admin-brand-link text-decoration-none d-flex align-items-center gap-2">
                <img src="{{ $logoPath }}" alt="{{ $siteName }} Logo" width="30" height="30" class="admin-brand-logo object-fit-contain">
                <div class="d-flex flex-column lh-1">
                    <span class="admin-brand-name fw-bold text-uppercase">{{ $siteName }}</span>
                    <span class="admin-brand-tag">Admin Console</span>
                </div>
            </a>

            <button type="button" class="btn-close shadow-none d-lg-none" id="adminSidebarCloseBtn" aria-label="Close sidebar"></button>
        </div>

        <div class="admin-sidebar-nav">
            <div class="admin-nav-group">Analytics</div>
            <div class="admin-nav-list">
                <a href="{{ route('admin.dashboard') }}"
                   class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Overview Metrics</span>
                </a>
                <a href="{{ route('admin.host') }}"
                   class="admin-nav-link {{ request()->routeIs('admin.host') ? 'is-active' : '' }}">
                    <i class="bi bi-graph-up-arrow"></i>
                    <span>Hosts Analytics</span>
                </a>
            </div>

            <div class="admin-nav-group">Management</div>
            <div class="admin-nav-list">
                <a href="{{ route('admin.users.index') }}"
                   class="admin-nav-link {{ request()->routeIs('admin.users.index') ? 'is-active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>Users Directory</span>
                </a>
                <a href="{{ route('admin.properties.index') }}"
                   class="admin-nav-link {{ request()->routeIs('admin.properties.index') ? 'is-active' : '' }}">
                    <i class="bi bi-buildings"></i>
                    <span>Properties List</span>
                </a>
                <a href="{{ route('admin.hosts.index') }}"
                   class="admin-nav-link {{ request()->routeIs('admin.hosts.index') ? 'is-active' : '' }}">
                    <i class="bi bi-person-badge"></i>
                    <span>Hosts List</span>
                </a>
            </div>

            <div class="admin-nav-group">Configuration</div>
            <div class="admin-nav-list">
                <a href="{{ route('admin.profile.index') }}"
                   class="admin-nav-link {{ request()->routeIs('admin.profile.index') ? 'is-active' : '' }}">
                    <i class="bi bi-person-gear"></i>
                    <span>Profile Settings</span>
                </a>
                <a href="{{ route('admin.settings.index') }}"
                   class="admin-nav-link {{ request()->routeIs('admin.settings.index') ? 'is-active' : '' }}">
                    <i class="bi bi-sliders"></i>
                    <span>Site Settings</span>
                </a>
            </div>
        </div>

        <div class="admin-sidebar-footer">
            <div class="admin-user-card d-flex align-items-center gap-2">
                <div class="admin-user-avatar flex-shrink-0">
                    {{ $adminInitial }}
                </div>
                <div class="overflow-hidden lh-sm">
                    <span class="admin-user-name fw-semibold text-truncate d-block">
                        {{ $adminUser->name ?? 'System Admin' }}
                    </span>
                    <span class="admin-user-role text-truncate d-block">
                        Administrator
                    </span>
                </div>
            </div>

            <button type="button"
                    class="admin-logout-btn w-100 d-flex align-items-center gap-2"
                    onclick="event.preventDefault(); document.getElementById('adminLogoutForm').submit();">
                <i class="bi bi-box-arrow-right"></i>
                <span>Log Out</span>
            </button>
            <form id="adminLogoutForm" action="{{ route('admin.logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>
    </aside>

    <!-- Main Workspace -->
    <div class="admin-main-shell">

        <!-- Mobile Topbar -->
        <header class="admin-mobile-topbar d-flex d-lg-none align-items-center justify-content-between px-3 py-2 sticky-top">
            <div class="d-flex align-items-center gap-2">
                <button type="button"
                        class="btn admin-mobile-menu-btn border-0"
                        id="adminSidebarToggleBtn"
                        aria-label="Open menu">
                    <i class="bi bi-list"></i>
                </button>
                <span class="admin-mobile-heading fw-bold text-truncate">
                    @yield('page_heading', 'Admin Workspace')
                </span>
            </div>

            <a href="{{ url('/') }}"
               class="btn admin-mobile-site-btn d-inline-flex align-items-center gap-1"
               title="View Marketplace">
                <span>Site</span>
                <i class="bi bi-arrow-up-right"></i>
            </a>
        </header>

        <!-- Desktop Topbar -->
        <header class="admin-topbar d-none d-lg-flex align-items-center justify-content-between px-4 px-xl-5">
            <div class="d-flex align-items-center gap-2">
                <span class="admin-topbar-dot"></span>
                <h1 class="admin-topbar-title fw-bold mb-0">
                    @yield('page_heading', 'Admin Dashboard Workspace')
                </h1>
            </div>

            <div class="d-flex align-items-center gap-3">
                <a href="{{ url('/') }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="admin-site-link text-decoration-none d-inline-flex align-items-center gap-1">
                    <span>View Live Site</span>
                    <i class="bi bi-box-arrow-up-right"></i>
                </a>

                <div class="admin-topbar-divider"></div>

                <a href="{{ route('admin.profile.index') }}"
                   class="admin-profile-pill text-decoration-none d-flex align-items-center gap-2">
                    <div class="text-end lh-sm">
                        <span class="admin-profile-name fw-semibold d-block">
                            {{ $adminUser->name ?? 'System Admin' }}
                        </span>
                        <span class="admin-profile-email d-block">
                            {{ $adminUser->email ?? 'Admin Account' }}
                        </span>
                    </div>
                    <img id="profilePreview"
                         src="{{ $avatarSrc }}"
                         alt="{{ $adminUser->name ?? 'Admin' }}"
                         width="34"
                         height="34"
                         class="admin-profile-avatar rounded-circle object-fit-cover">
                </a>
            </div>
        </header>

        <!-- Page Content -->
        <main class="admin-content-area flex-grow-1">
            @yield('content')
        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('script/admin/admin-layout.js') }}"></script>
    @stack('scripts')
</body>
</html>