<div class="row mt-4 g-4">
    <div class="col-12 col-lg-6">
        <h5 class="mb-3">Recent Registered Host</h5>
        <div class="card shadow-sm border-0 ">
            <div class="card-body">
                <div class="table-responsive">
                    @if(!empty($recenthosts) && $recenthosts->count())
                        <table class="table align-middle mb-0">
                            <thead class="table-light text-uppercase text-muted small">
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Registered Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recenthosts as $host)
                                <tr class="align-middle hover-shadow">
                                    <td class="fw-medium">{{ $host->hostProfile->full_name ?? $host->name }}</td>
                                    <td>{{ $host->email }}</td>
                                    <td>{{ $host->created_at->format('M d, Y') }}</td>
                                    <td>
                                        @if($host->is_verified)
                                            <span class="badge rounded-pill text-bg-primary">Verified</span>
                                        @else
                                            <span class="badge rounded-pill text-bg-warning text-dark">Pending</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="text-center text-muted py-3">
                            No recent host found.
                        </div>
                    @endif
                </div>                
            </div>
        </div>        
    </div>
    <div class="col-12 col-lg-6">
        <h5 class="mb-3">Most Common Properties Listed</h5>
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="table-responsive">
                    @if(!empty($commonProperties) && $commonProperties->count())
                        <table class="table align-middle mb-0">
                            <thead class="table-light text-uppercase text-muted small">
                                <tr>
                                    <th>Property Type</th>
                                    <th class="text-center">Number of Listings</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($commonProperties as $property)
                                <tr class="align-middle hover-shadow">
                                    <td class="fw-medium">{{ $property->type }}</td>
                                    <td class="text-center">{{ $property->count }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="text-center text-muted py-3">
                            No properties found.
                        </div>
                    @endif
                </div>
            </div>            
        </div>
    </div>
</div>
