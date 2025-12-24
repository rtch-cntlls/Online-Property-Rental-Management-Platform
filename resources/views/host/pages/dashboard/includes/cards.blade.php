<div class="row g-4">
    @foreach($cards as $card)
        <div class="col-lg-3 col-md-6">
            <div class="card stat-card h-100">
                <div class="card-body d-flex justify-content-between align-items-center p-4">
                    <div>
                        <p class="mb-1">{{ $card['title'] }}</p>
                        <h5 class="fw-semibold mb-0">{{ $card['value'] }}</h5>
                    </div>
                    <div class="icon-wrapper">
                        <i class="{{ $card['icon'] }} fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
