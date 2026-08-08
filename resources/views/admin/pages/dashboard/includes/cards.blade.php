<div class="row g-3">
    @foreach($cards as $card)
        <div class="col-12">
            <div class="p-4 rounded-3 h-100 transition-all" 
                 style="background-color: #f8fafc; border: 1px solid #f1f5f9; transition: transform 0.2s ease, box-shadow 0.2s ease;">
                
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-uppercase fw-bold" style="font-size: 0.7rem; color: #64748b; letter-spacing: 0.05em; font-family: Inter, system-ui, sans-serif;">
                        {{ $card['title'] }}
                    </span>
                    <div class="d-flex align-items-center justify-content-center rounded-2" 
                         style="width: 32px; height: 32px; background-color: rgba(223, 81, 46, 0.1); color: #df512e;">
                        <i class="{{ $card['icon'] }}" style="font-size: 0.9rem;"></i>
                    </div>
                </div>
                <div class="d-flex align-items-baseline justify-content-between gap-2">
                    <h3 class="fw-bold text-dark mb-0" style="font-size: 1.4rem; letter-spacing: -0.02em; font-variant-numeric: tabular-nums;">
                        {{ $card['value'] }}
                    </h3>

                    <div class="d-flex align-items-center gap-1" style="font-size: 0.75rem; font-family: Inter, system-ui, sans-serif;">
                        @if($card['trend_is_up'])
                            <span class="badge rounded-pill fw-semibold d-inline-flex align-items-center gap-1" 
                                  style="background-color: rgba(197, 118, 34, 0.1); color: #dc2626; font-size: 0.7rem; padding: 3px 8px;">
                                <i class="bi bi-arrow-up-right"></i>{{ $card['trend'] }}
                            </span>
                        @else
                            <span class="badge rounded-pill fw-semibold d-inline-flex align-items-center gap-1" 
                                  style="background-color: rgba(239, 68, 68, 0.1); color: #dc2626; font-size: 0.7rem; padding: 3px 8px;">
                                <i class="bi bi-arrow-down-left"></i>{{ $card['trend'] }}
                            </span>
                        @endif
                        <span class="text-muted" style="font-size: 0.7rem;">{{ $card['subtext'] }}</span>
                    </div>
                </div>

            </div>
        </div>
    @endforeach
</div>