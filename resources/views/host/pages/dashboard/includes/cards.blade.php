<div class="row g-3 mb-2">
    @foreach($cards as $card)
        <div class="col-6">
            <div class="card border-0 rounded-4 bg-white p-4 shadow-sm h-100 d-flex flex-column justify-content-between">
                <div class="d-flex align-items-center justify-content-between mb-2 mb-sm-3">
                    <span class="text-secondary fw-semibold text-uppercase tracking-wider text-truncate me-1" style="font-size: 0.75rem;">
                        {{ $card['title'] }}
                    </span>
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-dark flex-shrink-0" style="width: 32px; height: 32px;">
                        <i class="{{ $card['icon'] }} fs-6"></i>
                    </div>
                </div>
                
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-baseline gap-1 gap-sm-2">
                    <h4 class="fw-bold text-dark mb-0 tracking-tight">
                        {{ $card['value'] }}
                    </h4>
                    
                    <div class="text-nowrap" style="font-size: 0.75rem;">
                        @if($card['is_positive'])
                            <span class="text-success fw-semibold d-inline-flex align-items-center">
                                <i class="bi bi-arrow-up-right me-1"></i>+{{ $card['growth'] }}%
                            </span>
                        @elseif($card['is_neutral'])
                            <span class="text-secondary fw-semibold d-inline-flex align-items-center">
                                {{ $card['growth'] }}%
                            </span>
                        @else
                            <span class="text-danger fw-semibold d-inline-flex align-items-center">
                                <i class="bi bi-arrow-down-left me-1"></i>{{ $card['growth'] }}%
                            </span>
                        @endif
                        <span class="text-muted ms-1 d-none d-lg-inline">vs last month</span>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>