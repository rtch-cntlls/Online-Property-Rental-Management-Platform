<div class="col-12 mt-4">
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-0 text-dark">Monthly User Growth</h5>
                <p class="text-muted small mb-0">Tracking new registrations over time</p>
            </div>
            <div class="text-end">
                <h4 class="fw-bold mb-0 text-primary">{{ array_sum($userCounts) }}</h4>
                <p class="text-muted small mb-0 text-uppercase tracking-tighter" style="font-size: 0.6rem;">Total Users</p>
            </div>
        </div>
        <div class="card-body px-0 pb-0">
            <div style="height: 300px; width: 100%;">
                <canvas id="userGrowthChart" 
                        data-months='@json($months)' 
                        data-counts='@json($userCounts)'></canvas>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('script/admin/chart/growth-chart.js')}}"></script>