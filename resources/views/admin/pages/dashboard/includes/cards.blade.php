<div class="row g-3">
    @foreach($cards as $card)
        <div class="col-md-12">
            <div class="p-4 rounded-3 h-100 shadow-sm position-relative overflow-hidden"
                 style="background: linear-gradient(135deg, rgba(255, 255, 255, 0.92) 0%, rgba(255, 255, 255, 0.85) 100%), url('{{ asset('images/card.jpg') }}') center/cover no-repeat;">
                
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-uppercase fw-bold" style="font-size: 12px">
                        {{ $card['title'] }}
                    </span>
                    <div class="d-flex align-items-center justify-content-center rounded-2" 
                         style="width: 40px; height: 40px; background-color: rgba(59, 130, 246, 0.12); color: #0048ac; border: 1px solid rgba(59, 130, 246, 0.2);">
                        <i class="{{ $card['icon'] }}" style="font-size: 1.50rem;"></i>
                    </div>
                </div>
                <div class="d-flex align-items-end gap-2">
                    <h3 class="fw-bold text-dark mb-0" style="">
                        {{ $card['value'] }}
                    </h3>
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