@props(['cards' => []])

@if(!empty($cards))
        <div class="row g-3 mb-4">
            @foreach($cards as $card)
                @php
                    $isPositive = (bool) ($card['trend_is_up'] ?? true);
                    $badgeTone = $isPositive ? 'is-up' : 'is-down';
                    $prefix = $isPositive ? 'Up ' : 'Down ';
                @endphp

                <div class="col-6 col-md-3 d-flex">
                    <article class="dash-kpi-card rounded-3 bg-white border border-light shadow-sm px-4 py-3 w-100 d-flex flex-column justify-content-between">
                        <div class="d-flex align-items-center justify-content-between gap-2 pb-2 dash-kpi-top">
                            <span class="dash-kpi-label text-uppercase fw-bold">
                                {{ $card['title'] }}
                            </span>
                            <span class="dash-kpi-dot {{ $badgeTone }}" aria-hidden="true"></span>
                        </div>

                        <div>
                            <div class="fs-3 fw-bold">
                                {{ $card['value'] }}
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-between gap-2 pt-2 dash-kpi-bottom">
                            @if(!empty($card['subtext']))
                                <span class="dash-kpi-subtext">
                                    {{ $card['subtext'] }}
                                </span>
                            @endif

                            @if(!empty($card['trend']))
                                <span class="dash-kpi-trend rounded-pill fw-semibold {{ $badgeTone }}">
                                    {{ $prefix }}{{ $card['trend'] }}
                                </span>
                            @endif
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    @endif