<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @php
        $siteName = isset($siteSettings) && $siteSettings && $siteSettings->site_name
            ? $siteSettings->site_name
            : config('app.name', 'E-Rent');

        $logoPath = isset($siteSettings) && $siteSettings && $siteSettings->site_logo
            ? asset('settings/' . $siteSettings->site_logo)
            : asset('images/logo.png');
    @endphp

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $siteName }} - Admin Console</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="shortcut icon" href="{{ asset('images/logo.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('css/admin/adminLogin.css') }}">
</head>
<body class="admin-auth-body d-flex flex-column justify-content-between min-vh-100">

    <!-- Top Console Bar -->
    <header class="admin-auth-topbar py-3 px-3 px-lg-5">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="{{ url('/') }}" class="text-decoration-none d-inline-flex align-items-center gap-2">
                <img src="{{ $logoPath }}" alt="{{ $siteName }} Logo" width="32" height="32" class="admin-auth-logo object-fit-contain">
                <div class="d-flex flex-column lh-1">
                    <span class="admin-auth-brand fw-bold text-uppercase">{{ $siteName }}</span>
                    <span class="admin-auth-subbrand">Operations Console</span>
                </div>
            </a>

            <div class="admin-auth-env-pill d-inline-flex align-items-center gap-2 rounded-pill px-3 py-1">
                <span class="admin-auth-status-dot"></span>
                <span class="fw-semibold">Admin Access</span>
            </div>
        </div>
    </header>

    <!-- Centered Console Card -->
    <main class="container px-3 py-4 my-auto">
        <div class="admin-auth-shell mx-auto">

            <div class="admin-auth-card rounded-4 bg-white border overflow-hidden">
                <!-- Card Header -->
                <div class="admin-auth-card-header px-4 pt-4 pb-3 px-sm-5 pt-sm-5">
                    <span class="admin-auth-eyebrow text-uppercase fw-semibold d-block mb-1">
                        Restricted Portal
                    </span>
                    <h1 class="admin-auth-title fw-bold mb-1">
                        Sign in to Admin Console
                    </h1>
                    <p class="admin-auth-desc mb-0">
                        Manage listings, host verifications, and platform operations.
                    </p>
                </div>

                <!-- Card Body -->
                <div class="px-4 pb-4 pt-3 px-sm-5 pb-sm-5">
                    @if (session('error'))
                        <div class="admin-auth-alert rounded-3 mb-4" role="alert">
                            <i class="bi bi-exclamation-circle-fill admin-auth-alert-icon" aria-hidden="true"></i>
                            <div class="admin-auth-alert-text">{{ session('error') }}</div>
                        </div>
                    @endif

                    <form id="adminLoginForm" action="{{ url()->current() }}" method="POST" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label admin-auth-label fw-semibold mb-1">
                                Administrator Email
                            </label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   class="form-control admin-auth-input rounded-3 py-2 px-3 @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}"
                                   placeholder="admin@erent.com"
                                   required
                                   autocomplete="email"
                                   autofocus>
                            @error('email')
                                <div class="admin-auth-error mt-1">
                                    <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-5">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="password" class="form-label admin-auth-label fw-semibold mb-0">
                                    Password
                                </label>
                                <button type="button"
                                        class="btn btn-link p-0 text-decoration-none admin-auth-toggle-btn fw-semibold"
                                        data-toggle-password="#password"
                                        aria-label="Show password">
                                    Show
                                </button>
                            </div>

                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="form-control admin-auth-input rounded-3 py-2 px-3 @error('password') is-invalid @enderror"
                                   placeholder="Enter your password"
                                   required
                                   autocomplete="current-password">
                            @error('password')
                                <div class="admin-auth-error mt-1">
                                    <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <button type="submit"
                                id="loginBtn"
                                class="btn admin-auth-submit w-100 rounded-3 py-2 fw-semibold d-inline-flex align-items-center justify-content-center gap-2">
                            <span id="btnSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                            <span id="btnText">Continue to Console</span>
                            <i class="bi bi-arrow-right admin-auth-btn-arrow" id="btnArrow" aria-hidden="true"></i>
                        </button>
                    </form>
                </div>

                <!-- Card Footer Strip -->
                <div class="admin-auth-card-footer mt-4 px-4 py-3 px-sm-5 border-top d-flex align-items-center justify-content-between gap-2">
                    <span class="admin-auth-security-note d-inline-flex align-items-center gap-1">
                        <span>Session &amp; IP activity audited</span>
                    </span>
                    <a href="{{ url('/') }}" class="admin-auth-return-link text-decoration-none fw-semibold">
                        Marketplace &rarr;
                    </a>
                </div>
            </div>

        </div>
    </main>

    <!-- Bottom Footer -->
    <footer class="admin-auth-footer py-3 px-3 px-lg-5">
        <div class="container d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
            <span>&copy; {{ date('Y') }} {{ $siteName }}. Internal Administration.</span>
            <span>Authorized personnel only.</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('script/authloader.js') }}"></script>
</body>
</html>