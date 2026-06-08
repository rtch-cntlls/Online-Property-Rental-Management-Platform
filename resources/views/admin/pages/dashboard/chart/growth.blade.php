<div class="card border-0 w-100" style="border: 1px solid #e5e7eb !important; border-radius: 12px; background-color: #ffffff;">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-1 d-flex justify-content-between align-items-baseline">
        <div>
            <h6 class="fw-bold text-dark mb-1" style="font-size: 0.95rem; letter-spacing: -0.01em; font-family: sans-serif;">
                Monthly User Growth
            </h6>
            <p class="text-muted small mb-0" style="font-family: sans-serif; font-size: 0.8rem;">
                Tracking new account registrations over time
            </p>
        </div>
        <div class="text-end" style="font-family: sans-serif;">
            <h4 class="fw-bold mb-0 text-dark" style="font-size: 1.4rem; letter-spacing: -0.02em;">
                {{ number_format(array_sum($userCounts)) }}
            </h4>
            <span class="text-muted d-block uppercase fw-semibold tracking-wider" style="font-size: 0.62rem; opacity: 0.8; letter-spacing: 0.05em;">
                Total Users
            </span>
        </div>
    </div>
    
    <div class="card-body p-0">
        <div class="position-relative" style="height: 250px; width: 100%;">
            <canvas id="userGrowthChart" 
                    data-months='@json($months)' 
                    data-counts='@json($userCounts)'></canvas>
        </div>
    </div>
</div>

<script src="{{ asset('script/admin/chart/growth-chart.js') }}"></script>