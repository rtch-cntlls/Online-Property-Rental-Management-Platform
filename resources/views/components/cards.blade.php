@props(['cards' => []])

<div class="row g-2 g-sm-3 g-xl-4">
    @foreach($cards as $card)
        <div class="col-6 col-xl-4 mb-md-5 mb-0">
            <div class="card border mt-md-3 mt-0 rounded-3 p-2 px-md-4 px-3 shadow-sm position-relative overflow-hidden h-100 shadow-sm">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-uppercase text-truncate app-metric-title text-dark">{{ $card['title'] }}</span>
                    <div class="rounded-2 p-1 p-sm-2 text-dark fs-5">
                        <i class="bi {{ $card['icon'] }}"></i>
                    </div>
                </div>
                
                <div class="d-flex flex-wrap align-items-baseline gap-1 gap-sm-2">
                    <h4 class="fw-bold mb-0 text-dark">{{ $card['value'] }}</h4>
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