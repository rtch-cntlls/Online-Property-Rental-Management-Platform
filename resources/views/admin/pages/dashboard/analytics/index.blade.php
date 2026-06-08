<div class="row mt-2 g-4">
    <div class="col-12 col-md-6">
        <div class="card border-0" style="border: 1px solid #f1f3f5 !important; border-radius: 8px;">
            <div class="card-body p-4">
                <h6 class="mb-3 fw-semibold text-dark" style="font-size: 0.85rem; letter-spacing: 0.02em;">Total Listers Over Time</h6>
                <div style="position: relative; height: 220px; width: 100%;">
                    <canvas id="listersLineChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="card border-0" style="border: 1px solid #f1f3f5 !important; border-radius: 8px;">
            <div class="card-body p-4">
                <h6 class="mb-3 fw-semibold text-dark" style="font-size: 0.85rem; letter-spacing: 0.02em;">Properties by Type</h6>
                <div style="position: relative; height: 220px; width: 100%;">
                    <canvas id="propertiesBarChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="card border-0" style="border: 1px solid #f1f3f5 !important; border-radius: 8px;">
            <div class="card-body p-4">
                <h6 class="mb-3 fw-semibold text-dark" style="font-size: 0.85rem; letter-spacing: 0.02em;">Active vs Inactive Listings</h6>
                <div style="position: relative; height: 220px; width: 100%;">
                    <canvas id="listingsPieChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="card border-0" style="border: 1px solid #f1f3f5 !important; border-radius: 8px;">
            <div class="card-body p-4">
                <h6 class="mb-3 fw-semibold text-dark" style="font-size: 0.85rem; letter-spacing: 0.02em;">Registered Users Over Time</h6>
                <div style="position: relative; height: 220px; width: 100%;">
                    <canvas id="usersLineChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const gridOptions = {
    scales: {
        x: {
            grid: { display: false },
            ticks: { font: { size: 11 }, color: '#868e96' }
        },
        y: {
            grid: { color: '#f8f9fa', drawTicks: false },
            border: { dash: [5, 5] },
            ticks: { font: { size: 11 }, color: '#868e96', padding: 8 }
        }
    },
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { display: false }
    }
};

const listersCtx = document.getElementById('listersLineChart').getContext('2d');
new Chart(listersCtx, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
            data: [20, 35, 50, 65, 90, 128],
            borderColor: '#4e94d1',
            borderWidth: 2,
            pointBackgroundColor: '#4e94d1',
            pointRadius: 0,
            pointHoverRadius: 4,
            fill: false,
            tension: 0.35
        }]
    },
    options: gridOptions
});

const propertiesCtx = document.getElementById('propertiesBarChart').getContext('2d');
new Chart(propertiesCtx, {
    type: 'bar',
    data: {
        labels: ['Apartments', 'Houses', 'Villas', 'Studios'],
        datasets: [{
            data: [18, 12, 8, 16],
            backgroundColor: '#4e94d1',
            borderRadius: 4,
            barThickness: 24
        }]
    },
    options: gridOptions
});

const listingsCtx = document.getElementById('listingsPieChart').getContext('2d');
new Chart(listingsCtx, {
    type: 'doughnut',
    data: {
        labels: ['Active', 'Inactive'],
        datasets: [{
            data: [42, 12],
            backgroundColor: ['#4e94d1', '#e5e7eb'],
            borderWidth: 0,
            cutout: '75%'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'right',
                labels: { boxWidth: 12, font: { size: 12 }, padding: 16, color: '#212529' }
            }
        }
    }
});

const usersCtx = document.getElementById('usersLineChart').getContext('2d');
new Chart(usersCtx, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
            data: [50, 90, 120, 180, 210, 245],
            borderColor: '#df512e',
            borderWidth: 2,
            pointBackgroundColor: '#df512e',
            pointRadius: 0,
            pointHoverRadius: 4,
            fill: false,
            tension: 0.35
        }]
    },
    options: gridOptions
});
</script>