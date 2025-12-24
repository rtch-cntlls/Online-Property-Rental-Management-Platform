<div class="col-md-12 mt-5">
    <h5 class="">Top Property Types Uploaded</h5>
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="position-relative" style="height: 300px;">
                <canvas id="propertyTypesChart"
                        data-labels='@json($propertyTypes)'
                        data-values='@json($propertyTypeCounts)'></canvas>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('script/admin/chart/propertyType.js') }}"></script>
