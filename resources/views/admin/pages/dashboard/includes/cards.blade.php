<div class="row g-4 mb-4">
    @foreach($cards as $card)
        <div class="col-12">
            <div class="card border-0 rounded-0 bg-white p-4 h-100" style="border: 1px solid #e5e7eb !important; background-color: #ffffff;">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-secondary fw-semibold small text-uppercase tracking-wider" style="font-size: 10px; letter-spacing: 0.05em;">
                        <i class="{{ $card['icon'] }} text-secondary me-2 fs-7"></i>
                        {{ $card['title'] }}
                    </span>
                </div>
                
                <div class="d-flex justify-content-between align-items-center gap-4">
                    <h5 class="fw-bold text-dark mb-0 tracking-tight">
                        {{ $card['value'] }}
                    </h5>
                    
                    <div style="font-size: 0.8rem;">
                        @if($card['trend_is_up'])
                            <span class="text-success fw-semibold me-1.5 d-inline-flex align-items-center">
                                <i class="bi bi-arrow-up-right me-1"></i>{{ $card['trend'] }}
                            </span>
                        @else
                            <span class="text-danger fw-semibold me-1 d-inline-flex align-items-center">
                                <i class="bi bi-arrow-down-left me-1"></i>{{ $card['trend'] }}
                            </span>
                        @endif
                        <span class="text-muted ms-1">{{ $card['subtext'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>