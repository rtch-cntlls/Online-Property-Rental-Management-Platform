<div class="row g-3">
    @foreach($cards as $card)
        @php
            $growthVal = (float) ($card['growth'] ?? 0);
            $isPositive = !empty($card['is_positive']);
            $isNeutral = !empty($card['is_neutral']);
        @endphp

        <div class="col-6">
            <div class="host-kpi-card shadow-sm rounded-3 bg-white border border-light p-3 p-sm-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                    <span class="host-kpi-title text-uppercase fw-bold text-truncate">
                        {{ $card['title'] ?? 'Metric' }}
                    </span>
                    <span class="host-kpi-icon rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0">
                        <i class="{{ $card['icon'] ?? 'bi bi-bar-chart' }}"></i>
                    </span>
                </div>

                <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-baseline justify-content-between gap-2">
                    <div class="host-kpi-value fw-bold mb-0">
                        {{ $card['value'] ?? 0 }}
                    </div>

                    <div class="host-kpi-delta text-nowrap">
                        @if($isPositive)
                            <span class="host-delta-up fw-semibold d-inline-flex align-items-center gap-1">
                                <i class="bi bi-arrow-up-right"></i>
                                <span>{{ $growthVal > 0 ? '+' . $growthVal : $growthVal }}%</span>
                            </span>
                        @elseif($isNeutral)
                            <span class="host-delta-flat fw-semibold d-inline-flex align-items-center">
                                {{ $growthVal }}%
                            </span>
                        @else
                            <span class="host-delta-down fw-semibold d-inline-flex align-items-center gap-1">
                                <i class="bi bi-arrow-down-left"></i>
                                <span>{{ $growthVal }}%</span>
                            </span>
                        @endif
                        <span class="host-delta-label ms-1 d-none d-xl-inline">vs last month</span>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>