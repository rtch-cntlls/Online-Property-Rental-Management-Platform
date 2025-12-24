<h5 class="mt-4">Monthly User Growth</h5>
<div class="card shadow-sm border-0">
    <div class="card-body">
        <canvas id="userGrowthChart" height="100"></canvas>
    </div>
</div>
<script>
    window.userGrowthData = {
        months: {!! json_encode($months) !!},
        counts: {!! json_encode($userCounts) !!}
    };
</script>
<script src="{{ asset('script/admin/chart/growth-chart.js')}}"></script>