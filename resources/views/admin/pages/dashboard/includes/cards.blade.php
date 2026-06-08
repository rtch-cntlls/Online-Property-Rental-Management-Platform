<div class="row g-4 mb-4">
    @foreach($cards as $card)
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card border-0 h-100" style="border: 1px solid #f1f5f9 !important; border-radius: 12px; background: #ffffff; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="overflow-hidden">
                            <span class="text-muted fw-semibold mb-1 text-uppercase" style="letter-spacing: 0.06em; font-family: system-ui, -apple-system, sans-serif; display: block; opacity: 0.85; font-size: 0.68rem;">
                                {{ $card['title'] }}
                            </span>
                            <h3 class="fw-bold mb-0 text-dark" style="font-size: 1.5rem; letter-spacing: -0.03em; font-family: system-ui, -apple-system, sans-serif; margin-top: 4px; font-variant-numeric: tabular-nums;">
                                {{ $card['value'] }}
                            </h3>
                        </div>
                        
                        <div class="flex-shrink-0 ms-3">
                            <div class="rounded-3 d-flex align-items-center justify-content-center" 
                                 style="width: 32px; height: 32px; background-color: #ffffff; border: 1px solid #e2e8f0;">
                                <i class="{{ $card['icon'] }} text-secondary" style="font-size: 0.88rem; color: #64748b !important;"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mt-2 pt-3 d-flex align-items-center gap-2" style="border-top: 1px solid #f1f5f9;">
                        <span class="fw-semibold px-1.5 py-0.5 rounded d-inline-flex align-items-center"
                              style="background-color: {{ $card['trend_is_up'] ? '#f0fdf4' : '#fef2f2' }}; color: {{ $card['trend_is_up'] ? '#16a34a' : '#dc2626' }}; font-family: system-ui, -apple-system, sans-serif; font-size: 0.72rem;">
                            <i class="bi {{ $card['trend_is_up'] ? 'bi-arrow-up-right' : 'bi-arrow-down-left' }} me-1" style="font-size: 0.7rem;"></i>
                            {{ $card['trend'] }}
                        </span>
                        <span class="text-muted" style="color: #64748b !important; font-family: system-ui, -apple-system, sans-serif; font-size: 0.72rem;">
                            {{ $card['subtext'] }}
                        </span>
                    </div>

                </div>
            </div>
        </div>
    @endforeach
</div>