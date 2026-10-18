<!DOCTYPE html>
<html lang="en" class="h-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $siteSettings->site_name ?? 'E-Rent' }} — Admin Authentication</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../css/auth/adminLogin.css">
</head>
<body class="d-flex align-items-center justify-content-center">

    @php
        $logoPath = $siteSettings && $siteSettings->site_logo 
                    ? asset('settings/' . $siteSettings->site_logo) 
                    : asset('images/NewLogo.png');

        $siteName = $siteSettings && $siteSettings->site_name ? $siteSettings->site_name : 'E-Rent';
        
        $nameLength = strlen($siteName);
        $normalPart = $nameLength > 5 ? substr($siteName, 0, $nameLength - 5) : '';
        $redPart = substr($siteName, -5);
    @endphp

    <div class="container-fluid auth-wrapper p-0">
        <div class="row g-0 min-vh-100">
            
            <div class="col-lg-7 auth-sidebar d-none d-lg-flex flex-column justify-content-between p-5 text-white">
                <div class="sidebar-overlay"></div>
                <div class="position-relative z-1">
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-flex flex-column lh-1">
                            <span class="text-brand">{{ $normalPart }}<span class="text-brand">{{ $redPart }}</span></span>
                            <small class="mt-1 fw-normal font-monospace text-uppercase brand-subtitle">Property Rental Marketplace</small>
                        </div>
                    </div>
                </div>

                <div class="my-5 position-relative z-1" style="max-width: 600px;">
                    <h1 class="fw-bold text-white mb-3 lh-sm" style="font-size: 2.75rem;">
                        Manage properties, hosts, and rental operations.
                    </h1>
                    <p class="text-white-50 fs-6 lh-base mb-4">
                        Oversee independent host listings, review guest bookings, regulate platform transactions, and maintain absolute structural control over the entire rental marketplace ecosystem.
                    </p>
                </div>
            </div>

            <div class="col-lg-5 bg-white p-4 p-lg-5 d-flex flex-column justify-content-center">
                <div class="w-100 mx-auto" style="max-width: 420px;">
                    <div class="d-flex d-lg-none align-items-center gap-2 mb-4">
                         <div class="d-flex flex-column lh-1">
                            <span class="text-brand-mobile">{{ $normalPart }}<span class="text-brand-mobile">{{ $redPart }}</span></span>
                            <small class="mt-1 fw-normal font-monospace text-uppercase brand-subtitle">Property Rental Marketplace</small>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h2 class="text-dark mb-1 login-title fs-3">Admin Sign In</h2>
                        <p class="text-muted small mb-0 login-description">Authenticate with your management credentials.</p>
                    </div>

                    @if (session('error'))
                        <div class="alert alert-danger border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mb-4 py-3 bg-danger-subtle text-danger" role="alert">
                            <i class="bi bi-exclamation-circle-fill flex-shrink-0"></i>
                            <div class="small fw-medium">{{ session('error') }}</div>
                        </div>
                    @endif

                    <form action="" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="email" class="form-label small fw-semibold text-secondary mb-2">Email</label>
                            <div class="position-relative">
                                <span class="input-icon"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control form-control-sm ps-5 py-2 @error('email') is-invalid @enderror"
                                       id="email" name="email" value="{{ old('email') }}" placeholder="admin@marketplace.com" required autocomplete="email" autofocus>
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block small mt-1"><i class="bi bi-x-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-5">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="password" class="form-label small fw-semibold text-secondary mb-1">Password</label>
                            </div>
                            <div class="position-relative">
                                <span class="input-icon"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control form-control-sm ps-5 py-2 @error('password') is-invalid @enderror"
                                       id="password" name="password" placeholder="••••••••••••" required autocomplete="current-password">
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block small mt-1"><i class="bi bi-x-circle"></i> {{ $message }}</div>
                            @enderror
                        </div><hr>

                        <div>
                            <button type="submit" class="btn btn-sm btn-dark w-100 rounded-3 py-2 fw-semibold shadow-sm" id="loginBtn">
                                <span id="btnText">Access Admin Dashboard</span> 
                                <span id="btnSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                            </button>                        
                        </div>
                    </form>

                    <div class="mt-4 pt-4 border-top text-center">
                        <p class="text-muted small mb-0" style="font-size: 0.75rem;">
                            Protected by multi-factor security protocols. Unauthorized login attempts are tracked and logged.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('script/authloader.js')}}"></script>
</body>
</html>