<div class="row g-3">
    @foreach($cards as $card)
        <div class="col-md-12">
            <div class="p-4 border-0 rounded-4 h-100 shadow-sm position-relative overflow-hidden">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <h6 class="text-dark text-uppercase fw-bold">
                        {{ $card['title'] }}
                    </h6>
                    <div class="d-flex align-items-center justify-content-center rounded-2">
                        <i class="{{ $card['icon'] }} text-dark" style="font-size: 1.50rem;"></i>
                    </div>
                </div>
                <div class="d-flex align-items-end gap-2">
                    <h5 class="fw-bold text-dark mb-0" style="">
                        {{ $card['value'] }}
                    </h5>
                    <span>
                        @if($card['trend_is_up'])
                            <span class="badge rounded-pill fw-semibold d-inline-flex align-items-center gap-1" 
                                style="background-color: rgba(34, 197, 105, 0.1); color: #008b53; font-size: 0.7rem; padding: 3px 8px;">
                                <i class="bi bi-arrow-up-right"></i>{{ $card['trend'] }}
                            </span>
                        @else
                            <span class="badge rounded-pill fw-semibold d-inline-flex align-items-center gap-1" 
                                style="background-color: rgba(68, 173, 239, 0.1); color: #38bdf8; font-size: 0.7rem; padding: 3px 8px;">
                                <i class="bi bi-arrow-down-left"></i>{{ $card['trend'] }}
                            </span>
                        @endif
                    </span>
                </div>
                <span class="text-muted" style="font-size: 0.7rem;">{{ $card['subtext'] }}</span>
            </div>
        </div>
    @endforeach
</div>