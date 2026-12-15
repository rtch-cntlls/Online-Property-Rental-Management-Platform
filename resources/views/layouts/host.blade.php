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

        $hostUser = Auth::user();
        $hostName = trim((string) ($hostUser->name ?? 'Verified Host'));
        $hostInitial = strtoupper(substr($hostName !== '' ? $hostName : 'H', 0, 1));
        $avatarRaw = $hostUser->avatar ?? null;
        $avatarSrc = $avatarRaw
            ? (\Illuminate\Support\Str::startsWith($avatarRaw, ['http://', 'https://', '/'])
                ? $avatarRaw
                : asset('storage/' . ltrim($avatarRaw, '/')))
            : null;
    @endphp

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Host Workspace') - {{ $siteName }}</title>

    <link rel="icon" href="{{ $faviconPath }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css">

    <link rel="stylesheet" href="{{ asset('css/host/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/host/dashboard/index.css') }}">
    <link rel="stylesheet" href="{{ asset('css/host/dashboard/property-performance.css') }}">
    <link rel="stylesheet" href="{{ asset('css/host/dashboard/revenue-trends.css') }}">
    <link rel="stylesheet" href="{{ asset('css/host/dashboard/booking-status.css') }}">
    <link rel="stylesheet" href="{{ asset('css/host/dashboard/property-occupancy.css') }}">
    <link rel="stylesheet" href="{{ asset('css/host/review/review.css') }}">
    <link rel="stylesheet" href="{{ asset('css/host/calendar/calendar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/host/payment/payout-settings.css') }}">
    <link rel="stylesheet" href="{{ asset('css/host/billing/billing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/host/billing/host-transaction-modal.css') }}">
    <link rel="stylesheet" href="{{ asset('css/host/reservation/reservations.css') }}">
    <link rel="stylesheet" href="{{ asset('css/host/property/properties.css') }}">
    <link rel="stylesheet" href="{{ asset('css/host/property/create.css') }}">
    <link rel="stylesheet" href="{{ asset('css/host/property/show.css') }}">
    <link rel="stylesheet" href="{{ asset('css/host/property/edit.css') }}">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('styles')
</head>
<body class="admin-panel-body bg-white">

    <div class="admin-backdrop d-lg-none" id="hostSidebarBackdrop"></div>

    <!-- Left Sidebar -->
    <aside class="admin-sidebar" id="hostSidebar" aria-label="Host Navigation">
        <div class="admin-sidebar-header d-flex align-items-center justify-content-between">
            <a href="{{ route('host.dashboard') }}" class="admin-brand-link text-decoration-none d-flex align-items-center gap-2 overflow-hidden">
                <img src="{{ $logoPath }}"
                     alt="{{ $siteName }} Logo"
                     width="30"
                     height="30"
                     class="admin-brand-logo object-fit-contain flex-shrink-0">
                <div class="d-flex flex-column lh-1 overflow-hidden">
                    <span class="admin-brand-name fw-bold text-uppercase text-truncate">{{ $siteName }}</span>
                    <span class="admin-brand-tag text-truncate">Host Workspace</span>
                </div>
            </a>

            <button type="button"
                    class="btn-close shadow-none d-lg-none flex-shrink-0"
                    id="hostSidebarCloseBtn"
                    aria-label="Close sidebar"></button>
        </div>

        <div class="admin-sidebar-nav">
            <div class="admin-nav-group">Analytics</div>
            <div class="admin-nav-list">
                <a href="{{ route('host.dashboard') }}"
                   class="admin-nav-link {{ request()->routeIs('host.dashboard') ? 'is-active' : '' }}">
                    <i class="bi bi-grid-1x2"></i>
                    <span>Dashboard Overview</span>
                </a>
            </div>

            <div class="admin-nav-group">Management</div>
            <div class="admin-nav-list">
                <a href="{{ route('host.properties') }}"
                   class="admin-nav-link {{ request()->routeIs('host.properties*') ? 'is-active' : '' }}">
                    <i class="bi bi-building"></i>
                    <span>My Properties</span>
                </a>
                <a href="{{ route('host.reservations') }}"
                   class="admin-nav-link {{ request()->routeIs('host.reservations*') ? 'is-active' : '' }}">
                    <i class="bi bi-calendar-check"></i>
                    <span>Reservations</span>
                </a>
                <a href="{{ route('host.billing.index') }}"
                   class="admin-nav-link {{ request()->routeIs('host.billing.*') ? 'is-active' : '' }}">
                    <i class="bi bi-receipt-cutoff"></i>
                    <span>Billing Transactions</span>
                </a>
                <a href="{{ route('payout.setup') }}"
                   class="admin-nav-link {{ request()->routeIs('payout.*') ? 'is-active' : '' }}">
                    <i class="bi bi-wallet2"></i>
                    <span>Payout Settings</span>
                </a>
            </div>

            <div class="admin-nav-group">Operations</div>
            <div class="admin-nav-list">
                <a href="{{ route('host.calendar') }}"
                   class="admin-nav-link {{ request()->routeIs('host.calendar*') ? 'is-active' : '' }}">
                    <i class="bi bi-calendar-range"></i>
                    <span>Multi-Calendar</span>
                </a>
                <a href="{{ route('host.reviews') }}"
                   class="admin-nav-link {{ request()->routeIs('host.reviews*') ? 'is-active' : '' }}">
                    <i class="bi bi-star"></i>
                    <span>Reviews &amp; Ratings</span>
                </a>
            </div>
        </div>

        <div class="admin-sidebar-footer">
            @auth
                <div class="admin-user-card d-flex align-items-center gap-2">
                    <div class="admin-user-avatar flex-shrink-0">
                        {{ $hostInitial }}
                    </div>
                    <div class="overflow-hidden lh-sm">
                        <span class="admin-user-name fw-semibold text-truncate d-block">
                            {{ $hostName }}
                        </span>
                        <span class="admin-user-role text-truncate d-block">
                            Verified Host
                        </span>
                    </div>
                </div>
            @endauth

            @if(\Illuminate\Support\Facades\Route::has('logout'))
                <button type="button"
                        class="admin-logout-btn w-100 d-flex align-items-center gap-2"
                        onclick="event.preventDefault(); document.getElementById('hostLogoutForm').submit();">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Log Out</span>
                </button>
                <form id="hostLogoutForm" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            @endif
        </div>
    </aside>

    <!-- Main Workspace -->
    <div class="admin-main-shell">

        <!-- Mobile Topbar -->
        <header class="admin-mobile-topbar d-flex d-lg-none align-items-center justify-content-between px-3 py-2 sticky-top">
            <div class="d-flex align-items-center gap-2 overflow-hidden">
                <button type="button"
                        class="btn admin-mobile-menu-btn border-0 flex-shrink-0"
                        id="hostSidebarToggleBtn"
                        aria-label="Open menu">
                    <i class="bi bi-list"></i>
                </button>
                <span class="admin-mobile-heading fw-bold text-truncate">
                    @yield('page_heading', 'Host Workspace')
                </span>
            </div>

            <a href="{{ url('/') }}"
               class="btn admin-mobile-site-btn d-inline-flex align-items-center gap-1 flex-shrink-0"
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
                    @yield('page_heading', 'Host Workspace')
                </h1>
            </div>

            <div class="d-flex align-items-center gap-3">
                <a href="{{ url('/') }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="admin-site-link text-decoration-none d-inline-flex align-items-center gap-2">
                    <span>View Live Site</span>
                    <i class="bi bi-box-arrow-up-right"></i>
                </a>

                @auth
                    <div class="admin-topbar-divider"></div>

                    <div class="admin-profile-pill d-flex align-items-center gap-2">
                        <div class="text-end lh-sm">
                            <span class="admin-profile-name fw-semibold d-block">
                                {{ $hostName }}
                            </span>
                            <span class="admin-profile-email d-block">
                                {{ $hostUser->email ?? 'Verified Host' }}
                            </span>
                        </div>
                        @if($avatarSrc)
                            <img src="{{ $avatarSrc }}"
                                 alt="{{ $hostName }}"
                                 width="34"
                                 height="34"
                                 class="admin-profile-avatar rounded-circle object-fit-cover">
                        @else
                            <span class="admin-user-avatar rounded-circle flex-shrink-0">
                                {{ $hostInitial }}
                            </span>
                        @endif
                    </div>
                @endauth
            </div>
        </header>

        <!-- Page Content -->
        <main class="admin-content-area bg-white p-md-4 p-3 flex-grow-1">
            @yield('content')
        </main>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('hostSidebar');
            const toggleBtn = document.getElementById('hostSidebarToggleBtn');
            const closeBtn = document.getElementById('hostSidebarCloseBtn');
            const backdrop = document.getElementById('hostSidebarBackdrop');

            if (!sidebar) {
                return;
            }

            function openSidebar() {
                sidebar.classList.add('is-open');
                if (backdrop) {
                    backdrop.classList.add('is-open');
                }
                document.body.classList.add('host-drawer-open');
            }

            function closeSidebar() {
                sidebar.classList.remove('is-open');
                if (backdrop) {
                    backdrop.classList.remove('is-open');
                }
                document.body.classList.remove('host-drawer-open');
            }

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    openSidebar();
                });
            }

            if (closeBtn) {
                closeBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    closeSidebar();
                });
            }

            if (backdrop) {
                backdrop.addEventListener('click', closeSidebar);
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && sidebar.classList.contains('is-open')) {
                    closeSidebar();
                }
            });

            sidebar.querySelectorAll('.admin-nav-link').forEach(function (link) {
                link.addEventListener('click', function () {
                    if (window.innerWidth < 992) {
                        closeSidebar();
                    }
                });
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth >= 992) {
                    closeSidebar();
                }
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    @stack('scripts')
</body>
</html>