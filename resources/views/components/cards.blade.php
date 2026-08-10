@props(['cards' => []])

<div class="row g-4">
    @foreach($cards as $card)
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card border-0 rounded-3 p-3 px-4 shadow-sm position-relative overflow-hidden app-card-bg">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-uppercase fw-bold app-metric-title">{{ $card['title'] }}</span>
                    <div class="rounded-2 p-2 app-icon-wrap {{ $card['icon_class'] }}">
                        <i class="bi {{ $card['icon'] }}"></i>
                    </div>
                </div>
                <div class="d-flex align-items-baseline gap-2">
                    <h4 class="fw-bold mb-0 text-dark">{{ $card['value'] }}</h4>
                    <span class="badge rounded-pill fw-semibold app-growth-badge {{ $card['growth_class'] }}">
                        <i class="bi {{ $card['growth_icon'] }}"></i>
                        {{ $card['growth'] }}%
                    </span>
                </div>
                <div class="mt-2 text-muted app-metric-subtext">
                    vs last month
                </div>
            </div>
        </div>
    @endforeach
</div>