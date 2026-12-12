<section id="properties" class="property-section py-5">
    <div class="container px-3 px-lg-5 my-lg-2">

        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="property-eyebrow text-brand-primary fw-semibold text-uppercase d-block mb-1">
                    Featured Listings
                </span>
                <h2 class="property-heading fw-bold text-brand-ink mb-0">
                    Latest Properties
                </h2>
            </div>

            <a href="{{ route('guest.properties.index') }}" class="btn btn-brand-outline btn-sm rounded-pill px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-1 property-view-all">
                <span>View all</span>
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        @if($properties->isEmpty())
            <div class="property-empty-state text-center py-5 px-3 rounded-4 border border-dashed bg-brand-surface">
                <img src="{{ asset('images/house.svg') }}" alt="No properties available" width="128" class="mb-3 property-empty-img">
                <h3 class="property-empty-title fw-semibold text-brand-ink mb-1">No properties available</h3>
                <p class="property-empty-copy text-brand-muted mb-0">Check back later or adjust your active filtering options.</p>
            </div>
        @else
            <div class="row g-4">
                @foreach($properties->take(8) as $property)
                    @php
                        $firstImage = $property->images->first();
                        $rawPath = $firstImage->image_path ?? $firstImage->path ?? null;
                        $imageUrl = $rawPath
                            ? (\Illuminate\Support\Str::startsWith($rawPath, ['http://', 'https://', '/'])
                                ? ltrim($rawPath, '/')
                                : $rawPath)
                            : null;
                    @endphp

                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ route('guest.property.show', $property->id) }}" class="text-decoration-none property-card-link d-block h-100">
                            <article class="property-card h-100 d-flex flex-column">

                                <div class="property-media-box position-relative overflow-hidden rounded-3 border mb-2.5">
                                    @if($imageUrl)
                                        <img src="{{ asset($imageUrl) }}"
                                             class="w-100 h-100 object-fit-cover property-card-img"
                                             alt="{{ $property->title ?? 'Rental property' }}">
                                    @else
                                        <div class="property-placeholder w-100 h-100 d-flex flex-column align-items-center justify-content-center text-brand-muted">
                                            <i class="bi bi-house-door fs-3 mb-1 property-placeholder-icon"></i>
                                            <span class="property-placeholder-text">No Preview</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="property-card-body pt-0.5">
                                    <h3 class="property-location fw-bold text-brand-ink text-truncate mb-1"
                                        title="{{ $property->full_address ?? ($property->address ?? 'Cebu City') }}">
                                        {{ $property->full_address ?? ($property->address ?? 'Cebu City') }}
                                    </h3>

                                    <p class="property-meta text-brand-muted text-truncate mb-1.5">
                                        {{ ucfirst($property->type ?? 'Residence') }} · {{ $property->bedrooms ?? 1 }} {{ \Illuminate\Support\Str::plural('bed', (int) ($property->bedrooms ?? 1)) }}
                                    </p>

                                    <div class="d-flex align-items-baseline flex-wrap gap-1">
                                        <span class="property-price fw-bold text-brand-ink">
                                            ₱{{ number_format((float) ($property->price_per_night ?? 0)) }}
                                        </span>
                                        <span class="property-price-unit text-brand-muted">/ night</span>
                                    </div>

                                    @if(!empty($property->fixed_days))
                                        <div class="mt-2">
                                            <span class="property-min-stay rounded-pill d-inline-flex align-items-center gap-1">
                                                <i class="bi bi-calendar3"></i>
                                                <span>Min stay: {{ $property->fixed_days }} {{ \Illuminate\Support\Str::plural('day', (int) $property->fixed_days) }}</span>
                                            </span>
                                        </div>
                                    @endif
                                </div>

                            </article>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</section>