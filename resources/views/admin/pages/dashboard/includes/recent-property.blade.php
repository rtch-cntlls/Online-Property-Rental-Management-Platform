<div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-3">
    <div>
        <h3 class="dash-section-title fw-bold mb-1">
            Recent Properties Added
        </h3>
        <p class="dash-section-desc mb-0">
            Latest listings indexed across the rental catalog
        </p>
    </div>

    <div class="d-flex align-items-center gap-2">
        <span class="dash-live-pill rounded-pill fw-semibold">
            Live Feed
        </span>
        <a href="{{ route('admin.properties.index') }}" class="dash-view-all-link text-decoration-none fw-semibold">
            View all &rarr;
        </a>
    </div>
</div>

<div class="row g-3">
    @forelse($recentProperties ?? [] as $property)
        @php
            $firstImage = optional($property->images)->first();
            $imgPath = $firstImage->image_path ?? $firstImage->path ?? null;
            $imgUrl = $imgPath
                ? (\Illuminate\Support\Str::startsWith($imgPath, ['http://', 'https://', '/'])
                    ? $imgPath
                    : asset($imgPath))
                : null;
            $hostName = $property->user->name ?? 'System';
            $hostInitial = strtoupper(substr($hostName, 0, 1));
            $statusBadge = $property->status ?? 'available';
        @endphp

        <div class="col-md-6 col-xl-4">
            <article class="dash-prop-card rounded-3 bg-white border-0 h-100 overflow-hidden d-flex flex-column">
                <div class="dash-prop-media position-relative overflow-hidden">
                    @if($imgUrl)
                        <img src="{{ $imgUrl }}"
                             alt="{{ $property->title }}"
                             class="w-100 h-100 object-fit-cover dash-prop-img">
                    @else
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center dash-prop-placeholder">
                            <span class="dash-placeholder-label fw-semibold">No Preview Image</span>
                        </div>
                    @endif

                    <span class="dash-prop-type-badge position-absolute top-0 start-0 m-2 rounded-pill fw-semibold">
                        {{ ucfirst($property->type ?? 'Listing') }}
                    </span>

                    <span class="dash-prop-status-badge position-absolute top-0 end-0 m-2 rounded-pill fw-semibold">
                        {{ ucfirst($statusBadge) }}
                    </span>
                </div>

                <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                            <span class="dash-prop-time">
                                Added {{ optional($property->created_at)->diffForHumans() ?? 'recently' }}
                            </span>
                        </div>

                        <h4 class="dash-prop-title fw-bold text-truncate mb-1" title="{{ $property->title }}">
                            {{ $property->title }}
                        </h4>

                        <p class="dash-prop-address text-truncate mb-3">
                            {{ $property->full_address ?? ($property->address ?? 'Address not specified') }}
                        </p>
                    </div>

                    <div>
                        <div class="d-flex align-items-baseline justify-content-between pb-3 mb-3 border-bottom dash-prop-divider">
                            <span class="dash-prop-rate-label text-uppercase fw-semibold">Nightly Rate</span>
                            <div>
                                <span class="dash-prop-price fw-bold">
                                    ₱{{ number_format((float) ($property->price_per_night ?? 0), 0) }}
                                </span>
                                <span class="dash-prop-per">/ night</span>
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <span class="dash-mini-avatar flex-shrink-0">
                                    {{ $hostInitial }}
                                </span>
                                <div class="overflow-hidden lh-sm">
                                    <span class="dash-mini-caption text-uppercase d-block">Host</span>
                                    <span class="dash-mini-name fw-semibold text-truncate d-block">
                                        {{ $hostName }}
                                    </span>
                                </div>
                            </div>

                            @if(!empty($property->max_guests))
                                <span class="dash-guest-cap rounded-pill fw-semibold flex-shrink-0">
                                    Up to {{ $property->max_guests }} guests
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </article>
        </div>
    @empty
        <div class="col-12">
            <div class="dash-empty-box rounded-3 border text-center py-4 px-3">
                <p class="dash-empty-text fw-medium mb-0">No properties have been listed yet.</p>
            </div>
        </div>
    @endforelse
</div>