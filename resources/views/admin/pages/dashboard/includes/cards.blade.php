<div class="row g-4">
    @foreach($cards as $card)
        <div class="col-lg-4 col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center p-4">
                    <div class="me-4">
                        <i class="{{ $card['icon'] }} fa-2x"></i>
                    </div>
                    <div>
                        <h5 class=" mb-2">
                            {{ $card['title'] }}
                        </h5>
                        <h5 class="mb-0 fw-bold">
                            {{ $card['value'] }}
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
