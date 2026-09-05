<div class="row g-3 mb-2">
    @foreach($cards as $card)
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card border-0 rounded-3 bg-white p-4 h-100 transition-hover">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-dark fw-semibold small text-uppercase tracking-wider" style="font-size: 0.8rem;">
                        {{ $card['title'] }}
                    </span>
                    @if(isset($card['icon']))
                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-dark shadow-sm" style="width: 32px; height: 32px;">
                            <i class="bi {{ $card['icon'] }} fs-5"></i>
                        </div>
                    @endif
                </div>
                
                <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
                    <h5 class="fw-bold text-dark mb-0 tracking-tight">
                        @if($card['is_currency'])
                            <span class="fs-5 fw-normal text-muted me-1">PHP</span>
                        @endif
                        {{ $card['value'] }}
                    </h5>
                    
                    <div class="d-flex align-items-center" style="font-size: 0.8rem;">
                        @if($card['is_positive'])
                            <span class="text-success fw-semibold me-1 d-inline-flex align-items-center">
                                <i class="bi bi-arrow-up-right me-1"></i>+{{ $card['growth'] }}%
                            </span>
                        @else
                            <span class="text-danger fw-semibold me-1 d-inline-flex align-items-center">
                                <i class="bi bi-arrow-down-left me-1"></i>{{ $card['growth'] }}%
                            </span>
                        @endif
                        <span class="text-muted opacity-75 small">vs last month</span>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>