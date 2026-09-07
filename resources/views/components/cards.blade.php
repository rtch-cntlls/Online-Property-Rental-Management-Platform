@props(['cards' => []])

<div class="row g-2 g-sm-3 g-xl-4">
    @foreach($cards as $card)
        <div class="col-6 col-xl-4">
            <div class="card border-0 rounded-2 p-2 p-sm-3 px-sm-4 shadow-sm position-relative overflow-hidden h-100 app-card-bg">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-uppercase fw-bold text-truncate app-metric-title text-dark">{{ $card['title'] }}</span>
                    <div class="rounded-2 p-1 p-sm-2 app-icon-wrap {{ $card['icon_class'] }}">
                        <i class="bi {{ $card['icon'] }}"></i>
                    </div>
                </div>
                
                <div class="d-flex flex-wrap align-items-baseline gap-1 gap-sm-2">
                    <h5 class="fw-bold mb-0 text-dark fs-5 ">{{ $card['value'] }}</h5>
                    <span class="badge rounded-pill fw-semibold app-growth-badge {{ $card['growth_class'] }}">
                        <i class="bi {{ $card['growth_icon'] }}"></i>
                        {{ $card['growth'] }}%
                    </span>
                     <div class="mt-1 mt-sm-2 text-muted app-metric-subtext small">
                        vs last month
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>