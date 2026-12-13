<div class="d-flex flex-column gap-3 w-100">
    @foreach($cards ?? [] as $card)
        @php
            $isUp = (bool) ($card['trend_is_up'] ?? true);
            $trendClass = $isUp ? 'is-up' : 'is-down';
            $directionPrefix = $isUp ? 'Up ' : 'Down ';
        @endphp

        <article class="dash-kpi-card rounded-4 bg-white border-0 shadow-sm px-4 py-3 flex-fill d-flex flex-column justify-content-between">
            <div class="d-flex align-items-center justify-content-between gap-2 pb-2 border-bottom dash-kpi-top">
                <span class="dash-kpi-label text-uppercase fw-bold">
                    {{ $card['title'] }}
                </span>
                <span class="dash-kpi-dot {{ $trendClass }}" aria-hidden="true"></span>
            </div>

            <div class="my-1">
                <div class="dash-kpi-value fw-bold">
                    {{ $card['value'] }}
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-between gap-2 pt-2 border-top dash-kpi-bottom">
                @if(!empty($card['subtext']))
                    <span class="dash-kpi-subtext">
                        {{ $card['subtext'] }}
                    </span>
                @endif

                @if(!empty($card['trend']))
                    <span class="dash-kpi-trend rounded-pill fw-semibold {{ $trendClass }}">
                        {{ $directionPrefix }}{{ $card['trend'] }}
                    </span>
                @endif
            </div>
        </article>
    @endforeach
</div>