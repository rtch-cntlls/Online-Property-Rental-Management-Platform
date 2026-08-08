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
<body class="d-flex align-items-center justify-content-center py-4">

    @php
        $logoPath = $siteSettings && $siteSettings->site_logo 
                    ? asset('settings/' . $siteSettings->site_logo) 
                    : asset('images/NewLogo.png');

        $siteName = $siteSettings && $siteSettings->site_name ? $siteSettings->site_name : 'E-Rent';
        
        $nameLength = strlen($siteName);
        $normalPart = $nameLength > 5 ? substr($siteName, 0, $nameLength - 5) : '';
        $redPart = substr($siteName, -5);
    @endphp

    <div class="container auth-container d-flex align-items-center justify-content-center px-3">
        <div class="row auth-card w-100 m-0">
            
            <div class="col-lg-6 auth-sidebar d-none d-lg-flex flex-column justify-content-between p-5 text-white">
                <div>
                    <div class="d-flex align-items-center gap-3">
                        <img src="{{ $logoPath }}" alt="{{ $siteName }} Logo" width="38" height="38" class="rounded-2 bg-white object-fit-contain p-1 shadow-sm">
                        <span class="fs-5 fw-bold tracking-tight text-white">
                            {{ $normalPart }}<span class="text-orange">{{ $redPart }}</span>
                        </span>
                    </div>
                </div>

                <div class="my-5 position-relative z-1">
                    <span class="badge feature-pill mb-3 px-3 py-2 rounded-pill stats-badge fw-semibold">
                        <i class="bi bi-shield-check text-orange me-1.5"></i> Platform Administration Portal
                    </span>
                    <h1 class="fw-bold tracking-tight text-white mb-3 lh-sm" style="font-size: 2.25rem;">
                        Manage properties, hosts, and rental operations.
                    </h1>
                    <p class="text-white-50 fs-6 lh-base mb-4" style="max-width: 90%;">
                        Oversee independent host listings, review guest bookings, regulate platform transactions, and maintain absolute structural control over the entire rental marketplace ecosystem.
                    </p>

                    <div class="d-flex flex-column gap-2 text-white-50 small">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-orange"></i>
                            <span>Host listing validation & approval oversight</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-orange"></i>
                            <span>Comprehensive user profile and reservation auditing</span>
                        </div>
                    </div>
                </div>

                <div class="text-white-50 small border-top border-white/10 pt-4 d-flex justify-content-between align-items-center">
                    <span>Authorized Personnel Only</span>
                    <span class="font-monospace text-white fw-semibold">v2.4.0-stable</span>
                </div>
            </div>
            <div class="col-lg-6 bg-white p-4 p-sm-5 d-flex flex-column justify-content-center">
                
                <div class="w-100 mx-auto" style="max-width: 400px;">
                    <div class="d-flex d-lg-none align-items-center gap-2 mb-4">
                        <img src="{{ $logoPath }}" alt="{{ $siteName }} Logo" width="32" height="32" class="rounded bg-light p-1 border">
                        <span class="fw-bold fs-5 text-dark">
                            {{ $normalPart }}<span class="text-orange">{{ $redPart }}</span>
                        </span>
                    </div>

                    <div class="mb-4">
                        <h2 class="fw-bold text-dark tracking-tight mb-1" style="font-size: 1.65rem;">Admin Sign In</h2>
                        <p class="text-muted small mb-0">Authenticate with your management credentials.</p>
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
                            <label for="email" class="form-label small fw-bold text-secondary mb-1">Administrator Email</label>
                            <div class="position-relative">
                                <i class="bi bi-envelope input-icon"></i>
                                <input type="email" class="form-control form-control-saas @error('email') is-invalid @enderror"
                                       id="email" name="email" value="{{ old('email') }}" placeholder="admin@marketplace.com" required autocomplete="email" autofocus>
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block small mt-1"><i class="bi bi-x-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="password" class="form-label small fw-bold text-secondary mb-0">Password</label>
                                <a href="#" class="text-decoration-none small fw-semibold text-muted hover-dark transition-all" style="font-size: 0.78rem;">Reset credentials?</a>
                            </div>
                            <div class="position-relative">
                                <i class="bi bi-shield-lock input-icon"></i>
                                <input type="password" class="form-control form-control-saas @error('password') is-invalid @enderror"
                                       id="password" name="password" placeholder="••••••••••••" required autocomplete="current-password">
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block small mt-1"><i class="bi bi-x-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input border-secondary-subtle" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label small text-muted user-select-none" for="remember">
                                    Trust this device for 30 days
                                </label>
                            </div>
                        </div>

                        <div>
                            <button type="submit" class="btn btn-saas-primary w-100 d-flex align-items-center justify-content-center gap-2 shadow-sm" id="loginBtn">
                                <span id="btnText">Access Control Center</span>
                                <span id="btnSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                            </button>                        
                        </div>
                    </form>

                    <div class="mt-4 pt-4 border-top text-center">
                        <p class="text-muted small mb-0" style="font-size: 0.8rem;">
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