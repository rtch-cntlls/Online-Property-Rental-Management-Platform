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

        $statusCode = $statusCode ?? (isset($exception) && method_exists($exception, 'getStatusCode') ? $exception->getStatusCode() : 500);
        $errorTitle = $errorTitle ?? 'Something went wrong';
        $errorMessage = $errorMessage ?? 'We encountered an unexpected issue while processing your request.';
        $errorHint = $errorHint ?? 'You can return to the homepage or browse available residences.';
    @endphp

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $statusCode }} - {{ $errorTitle }} | {{ $siteName }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="shortcut icon" href="{{ asset('images/logo.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('css/guest/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/error.css') }}">
</head>
<body class="layout-body overflow-x-hidden">

    <div class="error-page-wrapper d-flex flex-column justify-content-between min-vh-100">
        <!-- Top Brand Bar -->
        <header class="error-topbar border-bottom bg-white py-3">
            <div class="container px-3 px-lg-5 d-flex align-items-center justify-content-between">
                <a href="{{ url('/') }}" class="text-decoration-none d-flex align-items-center gap-2">
                    <img src="{{ $logoPath }}" alt="{{ $siteName }} Logo" width="34" height="34" class="navbar-brand-logo object-fit-contain">
                    <span class="navbar-brand-title fw-bold text-uppercase">{{ $siteName }}</span>
                </a>

                <a href="{{ route('guest.properties.index') }}" class="btn btn-brand-outline btn-sm rounded-pill px-3 fw-semibold">
                    Browse Properties
                </a>
            </div>
        </header>

        <!-- Main Error Card -->
        <main class="container px-3 px-lg-5 py-5 my-auto">
            <div class="row justify-content-center">
                <div class="col-lg-7 col-xl-6">
                    <div class="error-card rounded-4 bg-white border p-4 p-sm-5 text-center">

                        <div class="error-code-pill d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3">
                            <span class="error-status-dot"></span>
                            <span class="fw-bold text-uppercase error-code-label">Error {{ $statusCode }}</span>
                        </div>

                        <h1 class="error-heading fw-bold text-brand-ink mb-2">
                            {{ $errorTitle }}
                        </h1>

                        <p class="error-message mb-2">
                            {{ $errorMessage }}
                        </p>

                        <p class="error-hint mb-4">
                            {{ $errorHint }}
                        </p>

                        <div class="d-flex flex-wrap align-items-center justify-content-center gap-2 pt-1">
                            <a href="{{ url('/') }}" class="btn btn-brand-primary px-4 py-2 fw-semibold rounded-pill d-inline-flex align-items-center gap-2">
                                <span>Back to Home</span>
                                <span class="error-btn-circle d-inline-flex align-items-center justify-content-center rounded-circle">
                                    <i class="bi bi-arrow-up-right"></i>
                                </span>
                            </a>

                            <button type="button"
                                    onclick="window.history.length > 1 ? window.history.back() : window.location.assign('{{ url('/') }}')"
                                    class="btn btn-brand-outline px-4 py-2 fw-semibold rounded-pill d-inline-flex align-items-center gap-2">
                                <i class="bi bi-arrow-left"></i>
                                <span>Go Back</span>
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        </main>

        <!-- Minimal Footer -->
        <footer class="error-footer py-3 border-top bg-white">
            <div class="container px-3 px-lg-5 d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
                <span class="error-footer-text">&copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.</span>
                <a href="{{ url('/') }}#contact" class="error-footer-link text-decoration-none fw-medium">Contact Support</a>
            </div>
        </footer>
    </div>

</body>
</html>