<div class="row mt-4 g-4">
    <div class="col-12 col-lg-7">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="fw-bold mb-0 text-dark">Recent Registered Hosts</h5>
            <button class="btn btn-sm btn-light text-primary fw-semibold rounded-pill px-3">View All</button>
        </div>
        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    @if(!empty($recenthosts) && $recenthosts->count())
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-uppercase">
                                <tr>
                                    <th class="ps-4 py-3 text-muted small fw-bold">Host Details</th>
                                    <th class="py-3 text-muted small fw-bold">Joined Date</th>
                                    <th class="py-3 text-muted small fw-bold">Status</th>
                                    <th class="pe-4 py-3"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recenthosts as $host)
                                <tr class="transition-all">
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-3 bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px; font-size: 0.8rem;">
                                                {{ strtoupper(substr($host->name, 0, 2)) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark mb-0">{{ $host->hostProfile->full_name ?? $host->name }}</div>
                                                <div class="text-muted small">{{ $host->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 text-secondary small">
                                        {{ $host->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="py-3">
                                        @if($host->is_verified)
                                            <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3">
                                                <i class="bi bi-check-circle-fill me-1"></i> Verified
                                            </span>
                                        @else
                                            <span class="badge rounded-pill bg-warning bg-opacity-10 text-warning px-3">
                                                <i class="bi bi-clock-history me-1"></i> Pending
                                            </span>
                                        @endif
                                    </td>
                                    <td class="pe-4 py-3 text-end">
                                        <a href="{{ route('admin.hosts.show', $host->id) }}" class="btn btn-sm btn-outline-light border text-dark rounded-circle">
                                            <i class="bi bi-chevron-right"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-people fs-1 opacity-25"></i>
                            <p class="mt-2 mb-0">No recent hosts found.</p>
                        </div>
                    @endif
                </div>                
            </div>
        </div>        
    </div>

    <div class="col-12 col-lg-5">
        <h5 class="fw-bold mb-3 text-dark">Property Distribution</h5>
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
                @if(!empty($commonProperties) && $commonProperties->count())
                    @php 
                        $maxCount = $commonProperties->max('count'); 
                    @endphp
                    <div class="d-flex flex-column gap-4">
                        @foreach($commonProperties as $property)
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-semibold text-dark small">{{ ucfirst($property->type) }}</span>
                                <span class="fw-bold text-primary small">{{ $property->count }} <span class="text-muted fw-normal">listings</span></span>
                            </div>
                            <div class="progress rounded-pill" style="height: 8px;">
                                <div class="progress-bar bg-primary rounded-pill" 
                                     role="progressbar" 
                                     style="width: {{ ($property->count / $maxCount) * 100 }}%"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-muted py-5">
                        <p class="mb-0">No properties found.</p>
                    </div>
                @endif
            </div>            
        </div>
    </div>
</div>

<style>
    .transition-all { transition: background-color 0.2s ease; }
    .table-hover tbody tr:hover { background-color: #f8f9fa; }
    .progress-bar { transition: width 1s ease-in-out; }
</style>