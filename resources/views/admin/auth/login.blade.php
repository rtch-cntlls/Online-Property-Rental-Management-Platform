<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="{{ asset('css/auth/adminLogin.css') }}">
    <title>{{ $siteSettings->site_name ?? 'E-Rent' }} Admin Login</title>
</head>
<body style="background: #ffffff; font-family: system-ui, -apple-system, sans-serif; overflow-x: hidden;">
    @php
        $logoPath = $siteSettings && $siteSettings->site_logo 
                    ? asset('settings/' . $siteSettings->site_logo) 
                    : asset('images/NewLogo.png');

        $siteName = $siteSettings && $siteSettings->site_name ? $siteSettings->site_name : 'E-Rent';

        $nameLength = strlen($siteName);
        $normalPart = $nameLength > 5 ? substr($siteName, 0, $nameLength - 5) : '';
        $redPart = substr($siteName, -5);
    @endphp

    <div class="d-flex w-100 vh-100 align-items-stretch">
        
        <div class="w-50 d-none d-md-flex flex-column justify-content-between p-5 text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #e5c3bc 0%, #d7c1b0 100%);">
            
            <div class="position-absolute top-0 start-0 w-100 h-100" style="pointer-events: none; z-index: 1;">
                
                <div class="position-absolute rounded-3 shadow-lg border border-white/10" 
                     style="top: 2%; left: 2%; width: 30%; height: 25%; 
                            background: url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=500&q=80') center/cover; 
                            transform: rotate(-3deg); opacity: 0.65;"></div>
                
                <div class="position-absolute rounded-3 shadow-lg border border-white/10" 
                     style="top: -5%; left: 35%; width: 25%; height: 20%; 
                            background: url('https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=500&q=80') center/cover; 
                            transform: rotate(2deg); opacity: 0.55;"></div>

                <div class="position-absolute rounded-3 shadow-lg border border-white/10" 
                     style="top: 8%; right: -5%; width: 35%; height: 30%; 
                            background: url('https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=500&q=80') center/cover; 
                            transform: rotate(4deg); opacity: 0.7;"></div>

                <div class="position-absolute rounded-3 shadow-lg border border-white/10" 
                     style="top: 30%; left: -8%; width: 40%; height: 35%; 
                            background: url('https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=500&q=80') center/cover; 
                            transform: rotate(-5deg); opacity: 0.6;"></div>

                <div class="position-absolute rounded-3 shadow-lg border border-white/10" 
                     style="top: 35%; left: 38%; width: 28%; height: 25%; 
                            background: url('https://images.unsplash.com/photo-1600566752355-35792abe3a31?auto=format&fit=crop&w=500&q=80') center/cover; 
                            transform: rotate(1deg); opacity: 0.75; z-index: 2;"></div>

                <div class="position-absolute rounded-3 shadow-lg border border-white/10" 
                     style="top: 45%; right: 5%; width: 22%; height: 18%; 
                            background: url('https://images.unsplash.com/photo-1600585154526-7901e99dc597?auto=format&fit=crop&w=500&q=80') center/cover; 
                            transform: rotate(6deg); opacity: 0.5;"></div>

                <div class="position-absolute rounded-3 shadow-lg border border-white/10" 
                     style="bottom: 5%; left: 5%; width: 28%; height: 22%; 
                            background: url('https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?auto=format&fit=crop&w=500&q=80') center/cover; 
                            transform: rotate(-2deg); opacity: 0.6;"></div>

                <div class="position-absolute rounded-3 shadow-lg border border-white/10" 
                     style="bottom: -8%; left: 35%; width: 32%; height: 28%; 
                            background: url('https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=500&q=80') center/cover; 
                            transform: rotate(3deg); opacity: 0.55;"></div>

                <div class="position-absolute rounded-3 shadow-lg border border-white/10" 
                     style="bottom: 15%; right: -10%; width: 45%; height: 35%; 
                            background: url('https://images.unsplash.com/photo-1600573472591-ee6b68d14c68?auto=format&fit=crop&w=500&q=80') center/cover; 
                            transform: rotate(-4deg); opacity: 0.65;"></div>
            </div>

            <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(140deg, rgba(16, 24, 42, 0.88) 40%, rgba(23, 27, 45, 0.65) 100%); z-index: 3;"></div>
            
            <div class="d-flex align-items-center gap-2.5 position-relative" style="z-index: 4;">
                <img src="{{ $logoPath }}" alt="{{ $siteName }} Logo" width="40" class="rounded-3 bg-white p-1 shadow-sm">
                <h5 class=" logo">
                    <span class="text-white">  {{ $normalPart }}</span><span class="text-orange">{{ $redPart }}</span>
                </h5>
            </div>

            <div class="my-auto position-relative pt-5" style="z-index: 4;">
                <span class="badge text-white border border-white/20 mb-3 px-3 py-2 rounded-pill small backdrop-blur" 
                      style="background: rgba(255,255,255,0.08); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);">
                    <i class="bi bi-shield-lock me-1.5"></i> Admin Portal
                </span>
                <h2 class="fw-bold tracking-tight text-white lh-base mb-3" style="max-width: 90%; font-size: 2.25rem;">
                    Manage Properties With Ease
                </h2>
                <p class="text-white-50 opacity-90 small mb-0" style="max-width: 85%; font-size: 0.95rem; line-height: 1.6;">
                    Streamline your rental workflows, verify property listings, manage finances, and keep your tenant communications clear and simple.
                </p>
            </div>

        </div>

        <form action="" method="POST" class="w-100 min-vh-100 p-4 p-sm-5 d-flex flex-column justify-content-center bg-white m-0 style-form-wrapper">
            @csrf
            
            <div class="w-100 mx-auto" style="max-width: 380px;">
                <div class="mb-4 pb-2">

                    <div class="text-center d-block d-md-none mb-4 animate-fade-in">
                        <img src="{{ $logoPath }}" alt="{{ $siteName }} Logo" width="56" class="mb-2 p-1 border rounded-3 bg-light shadow-sm">
                        <h4 class="fw-bold m-0 text-dark">
                            <span>{{ $normalPart }}</span><span style="color: #f97316;">{{ $redPart }}</span>
                        </h4>
                    </div>                                    
                    
                    <div>
                        <h2 class="fw-bold text-dark mb-2 tracking-tight-custom" style="font-size: 1.85rem;">Welcome back</h2>
                        <p class="text-muted small mb-0">Please enter your details below to access the admin dashboard.</p>
                    </div>
                </div>

                @if (session('error'))
                    <div class="alert alert-danger border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mb-4 py-3 animate-fade-in" role="alert">
                        <i class="bi bi-exclamation-circle-fill flex-shrink-0 text-danger"></i>
                        <div class="small fw-medium">{{ session('error') }}</div>
                    </div>
                @endif

                <div class="mb-3">
                    <label for="email" class="form-label small">Email Address</label>
                    <div class="input-group border rounded-3 bg-light align-items-center custom-input-group focus-within-input transition-all">
                        <span class="text-muted border-0 bg-transparent ps-3 pe-2"><i class="bi bi-envelope small"></i></span>
                        <input type="text" class="form-control bg-transparent border-0 py-2.5 pe-3 shadow-none text-dark fw-medium"
                               placeholder="admin@company.com" id="email" name="email" value="{{ old('email') }}" style="font-size: 0.9rem;">
                    </div>
                    @error('email')
                        <div class="text-danger small mt-1.5 d-flex align-items-center gap-1 animate-fade-in" style="font-size: 0.75rem;"><i class="bi bi-x-circle-fill"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1.5">
                        <label for="password" class="form-label small">Password</label>
                        <a href="#" class="text-decoration-none small fw-semibold text-orange-hover transition-all" style="font-size: 0.75rem; color: #64748b;">Forgot password?</a>
                    </div>
                    <div class="input-group border rounded-3 bg-light align-items-center custom-input-group focus-within-input transition-all">
                        <span class="text-muted border-0 bg-transparent ps-3 pe-2"><i class="bi bi-lock small"></i></span>
                        <input type="password" class="form-control bg-transparent border-0 py-2.5 pe-3 shadow-none text-dark fw-medium"
                               placeholder="••••••••••••" id="password" name="password" style="font-size: 0.9rem;">
                    </div>
                    @error('password')
                        <div class="text-danger small mt-1.5 d-flex align-items-center gap-1 animate-fade-in" style="font-size: 0.75rem;"><i class="bi bi-x-circle-fill"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="pt-1">
                    <button type="submit" name="log-in" class="btn btn-orange w-100 py-2.5 rounded-3 fw-semibold d-flex align-items-center justify-content-center gap-2 shadow-sm transition-all" id="loginBtn">
                        <span id="btnText">Sign In to Dashboard</span>
                        <span id="btnSpinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
                    </button>                        
                </div>
            </div>
        </form>
    </div>
</body>
<script src="{{ asset('script/authloader.js')}}"></script>

</html>