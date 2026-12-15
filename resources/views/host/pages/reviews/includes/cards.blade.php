<div class="row g-3 mb-4">
        @foreach($cards as $card)
            @php
                $growthVal = (float) ($card['growth'] ?? 0);
                $isPositive = !empty($card['is_positive']);
                $isNeutral = !empty($card['is_neutral']) || $growthVal == 0.0;
                $showTrend = array_key_exists('show_trend', $card) ? (bool) $card['show_trend'] : true;
            @endphp

            <div class="col-6 col-md-3">
                <div class="host-rev-kpi rounded-3 bg-white border border-light shadow-sm p-4 h-100 d-flex flex-column justify-content-between">
                    <div class="mb-3">
                        <span class="host-rev-kpi-label text-uppercase fw-bold">
                            {{ $card['title'] ?? 'Metric' }}
                        </span>
                    </div>

                    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-baseline justify-content-between gap-2">
                        <div class="host-rev-kpi-value fw-bold mb-0">
                            @if(!empty($card['is_currency']))
                                <span class="host-rev-currency fw-semibold me-1">PHP</span>
                            @endif
                            <span>{{ $card['value'] ?? 0 }}</span>
                        </div>

                        @if($showTrend)
                            <div class="host-rev-delta text-nowrap">
                                @if($isNeutral)
                                    <span class="host-delta-flat fw-semibold">0%</span>
                                @elseif($isPositive)
                                    <span class="host-delta-up fw-semibold d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-arrow-up-right"></i>
                                        <span>+{{ $growthVal }}%</span>
                                    </span>
                                @else
                                    <span class="host-delta-down fw-semibold d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-arrow-down-left"></i>
                                        <span>{{ $growthVal }}%</span>
                                    </span>
                                @endif
                                <span class="host-delta-label ms-1">vs last month</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>