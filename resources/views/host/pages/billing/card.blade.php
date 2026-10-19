<div class="row g-3 mb-2">
    @foreach($cards as $card)
         <div class="col-12 col-sm-6 col-xl-4">
            <div class="card border-0 rounded-4 bg-white p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-dark fw-semibold small text-uppercase tracking-wider" style="font-size: 0.8rem;">
                        {{ $card['title'] }}
                    </span>
                    <div class="rounded-2 bg-light text-dark d-flex align-items-center justify-content-center p-2" style="width: 32px; height: 32px;">
                        <i class="bi {{ $card['icon'] }} fs-5"></i>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between align-items-center gap-4">
                    <h6 class="fw-bold text-dark mb-0 tracking-tight">
                        <span class="fs-6 fw-normal text-muted me-1">PHP</span>{{ $card['value'] }}
                    </h6>
                    
                    <div class="fs-8" style="font-size: 0.8rem;">
                        @if($card['is_positive'])
                            <span class="text-success fw-semibold me-1 d-inline-flex align-items-center">
                                <i class="bi bi-arrow-up-right me-1"></i>+{{ $card['growth'] }}%
                            </span>
                        @else
                            <span class="text-danger fw-semibold me-1 d-inline-flex align-items-center">
                                <i class="bi bi-arrow-down-left me-1"></i>-{{ abs($card['growth']) }}%
                            </span>
                        @endif
                        <span class="text-muted">vs last month</span>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>