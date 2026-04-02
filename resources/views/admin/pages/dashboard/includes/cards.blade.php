<div class="row g-4 mb-4">
    @foreach($cards as $card)
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 position-relative overflow-hidden transition-all hover-lift">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <div class="rounded-3 d-flex align-items-center justify-content-center bg-{{ $card['color'] ?? 'primary' }} bg-opacity-10" 
                                 style="width: 56px; height: 56px;">
                                <i class="{{ $card['icon'] }} fs-4 text-{{ $card['color'] ?? 'primary' }}"></i>
                            </div>
                        </div>
                        
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-muted small fw-medium text-uppercase mb-1 tracking-wider" style="letter-spacing: 0.5px;">
                                {{ $card['title'] }}
                            </p>
                            <h3 class="fw-bold mb-0 text-dark">
                                {{ $card['value'] }}
                            </h3>
                        </div>
                    </div>

                    <div class="mt-3 pt-3 border-top border-light d-flex align-items-center justify-content-between">
                        <span class="small text-success fw-semibold">
                            <i class="bi bi-arrow-up-short"></i> +12%
                        </span>
                        <span class="small text-muted opacity-75">vs last month</span>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>