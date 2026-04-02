<div class="row g-4">
    @foreach($cards as $card)
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 stat-card h-100 transition-all hover-lift">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="icon-wrapper rounded-3 d-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary" 
                             style="width: 48px; height: 48px;">
                            <i class="{{ $card['icon'] }} fs-4"></i>
                        </div>
                        
                        @if(isset($card['trend']))
                        <span class="badge {{ $card['trend'] >= 0 ? 'bg-success' : 'bg-danger' }} bg-opacity-10 {{ $card['trend'] >= 0 ? 'text-success' : 'text-danger' }} border-0 rounded-pill px-2">
                            <i class="bi {{ $card['trend'] >= 0 ? 'bi-arrow-up-short' : 'bi-arrow-down-short' }}"></i>
                            {{ abs($card['trend']) }}%
                        </span>
                        @endif
                    </div>
                    <div>
                        <p class="text-muted mb-1 small fw-bold text-uppercase tracking-wider" style="font-size: 0.7rem;">
                            {{ $card['title'] }}
                        </p>
                        <h3 class="fw-bold mb-0 text-dark">
                            {{ is_numeric($card['value']) ? number_format($card['value']) : $card['value'] }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>