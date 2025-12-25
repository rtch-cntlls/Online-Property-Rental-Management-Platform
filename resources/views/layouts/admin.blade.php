<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - {{ $siteSettings->site_name ?? 'E-Rent' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/admin/layout.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg p-5 sticky-top bg-white">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <a class="navbar-brand d-flex align-items-center logo" href="{{ route('admin.dashboard') }}">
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
            <ul class="navbar-nav mx-auto d-flex flex-row">
                <li class="nav-item dropdown">
                    <a class="text-dark nav-link d-flex align-items-center" href="#" id="dashboardDropdown" role="button"
                       data-bs-toggle="dropdown" aria-expanded="false">
                        Dashboard
                        <i class="ms-1 fas fa-chevron-down fa-xs"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-wide" aria-labelledby="dashboardDropdown">
                        <li>
                            <a class="dropdown-item d-flex align-items-center p-3" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-pie-chart me-3"></i> Overview
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center p-3" href="{{ route('admin.host') }}">
                                <i class="bi bi-person-badge me-3"></i> Hosts Analytics
                            </a>
                        </li>                        
                    </ul>                    
                </li>
                <li class="nav-item dropdown">
                    <a class="text-dark nav-link d-flex align-items-center" href="#" id="hostsDropdown" role="button"
                       data-bs-toggle="dropdown" aria-expanded="false">
                        Hosts
                        <i class="ms-1 fas fa-chevron-down fa-xs"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-wide" aria-labelledby="hostsDropdown">
                        <li>
                            <a class="dropdown-item d-flex align-items-center p-3" href="{{ route('admin.hosts.pending') }}">
                                <i class="bi bi-hourglass-split me-3"></i> Pending
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center p-3" href="{{ route('admin.hosts.approved') }}">
                                <i class="bi bi-check-circle me-3"></i> Approved
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center p-3" href="{{ route('admin.hosts.rejected') }}">
                                <i class="bi bi-x-circle me-3"></i> Rejected
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.properties.index') }}">Properties</a>
                </li>
                <li class="nav-item dropdown">
                   <a class="text-dark nav-link d-flex align-items-center" href="#" id="dashboardDropdown" role="button"
                       data-bs-toggle="dropdown" aria-expanded="false">
                        Settings
                        <i class="ms-1 fas fa-chevron-down fa-xs"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-wide" aria-labelledby="settingsDropdown">
                        <li>
                            <a class="dropdown-item d-flex align-items-center p-3" href="{{ route('admin.profile.index') }}">
                                <i class="fas fa-user-cog me-3"></i> Profile Settings
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center p-3" href="{{ route('admin.password') }}">
                                <i class="fas fa-key me-3"></i> Change Password
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center p-3" href="#">
                                <i class="fas fa-bell me-3"></i> Notifications
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center p-3" href="{{ route('admin.settings.index') }}">
                                <i class="fas fa-cogs me-3"></i> Site Settings
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center p-3" href="#">
                                <i class="fas fa-sign-out-alt me-3"></i> Logout
                            </a>
                        </li>
                    </ul>                    
            </ul>
            <div class="d-flex align-items-center">
                <div class="notification">
                    <i class="fas fa-bell fa-lg"></i>
                </div>
                <a class="d-flex align-items-center text-decoration-none" href="{{ route('admin.profile.index') }}">
                    <img id="profilePreview" src="{{ Auth::guard('admin')->user()->profile_image ? 
                    asset('admins/' . Auth::guard('admin')->user()->profile_image) : asset('images/admin-avatar.png') }}"
                    alt="Profile Image"
                    class="rounded-circle"
                    width="30" height="30">
                </a> 
            </div>
        </div>
    </nav>
    <main class="bg-light min-vh-100">
        @yield('content')
    </main>      
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
