<div class="row g-4">
    @foreach($cards as $card)
        @php
            $themeColor = $card['color'] ?? 'primary'; 
        @endphp
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 stat-card h-100 transition-all hover-lift">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div class="icon-wrapper rounded-4 d-flex align-items-center justify-content-center bg-{{ $themeColor }} bg-opacity-10 text-{{ $themeColor }}" 
                             style="width: 52px; height: 52px; transition: transform 0.3s ease;">
                            <i class="{{ $card['icon'] }} fs-4"></i>
                        </div>
                        
                        @if(isset($card['trend']))
                            <span class="badge {{ $card['trend'] >= 0 ? 'bg-success' : 'bg-danger' }} bg-opacity-10 {{ $card['trend'] >= 0 ? 'text-success' : 'text-danger' }} border-0 rounded-pill px-2 py-1" style="font-size: 0.75rem; font-weight: 600;">
                                <i class="bi {{ $card['trend'] >= 0 ? 'bi-graph-up-arrow' : 'bi-graph-down-arrow' }} me-1"></i>
                                {{ abs($card['trend']) }}%
                            </span>
                        @endif
                    </div>
                    
                    <div>
                        <p class="text-muted mb-1 fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05rem;">
                            {{ $card['title'] }}
                        </p>
                        <h3 class="fw-bold mb-0 text-dark tracking-tight">
                            {{ is_numeric($card['value']) ? number_format($card['value']) : $card['value'] }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>