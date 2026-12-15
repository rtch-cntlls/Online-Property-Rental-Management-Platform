<section id="properties" class="property-section py-5">
    <div class="container px-3 px-lg-5 my-lg-2">
        <div class="d-flex flex-column flex-sm-row align-items-sm-end justify-content-between gap-3 mb-4">
            <div>
                <span class="property-eyebrow text-uppercase fw-bold d-block mb-1">
                    Featured Listings
                </span>
                <h2 class="property-heading fw-bold mb-0">
                    Latest Properties
                </h2>
            </div>

            <a href="{{ route('guest.properties.index') }}"
               class="btn btn-sm property-view-all border-0 rounded-3 px-3 py-2 fw-semibold text-decoration-none d-inline-flex align-items-center gap-2 align-self-start align-self-sm-auto">
                <span>View all listings</span>
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        @if($properties->isEmpty())
            <div class="property-empty-state text-center py-5 px-4 rounded-4 border">
                <img src="{{ asset('images/house.svg') }}"
                     alt="No properties available"
                     width="96"
                     class="mb-3 property-empty-img">
                <h3 class="property-empty-title fw-bold mb-1">No properties available</h3>
                <p class="property-empty-copy mb-0">Check back later or adjust your active filter criteria.</p>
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

                        $title = trim((string) ($property->title ?? 'Untitled Property'));
                        $location = trim((string) ($property->full_address ?? ($property->address ?? 'Cebu City')));
                        $type = ucfirst(trim((string) ($property->type ?? 'Residence')));
                        $bedrooms = max(0, (int) ($property->bedrooms ?? 0));
                        $nightlyRate = (float) ($property->price_per_night ?? 0);
                        $minDays = !empty($property->fixed_days) ? max(1, (int) $property->fixed_days) : null;
                    @endphp

                    <div class="col-12 col-sm-6 col-lg-3">
                        <a href="{{ route('guest.property.show', $property->id) }}"
                           class="property-card-link text-decoration-none d-block h-100">
                            <article class="property-card h-100 d-flex flex-column">
                                <div class="property-media-frame rounded-3 overflow-hidden border mb-3">
                                    @if($imageUrl)
                                        <img src="{{ asset($imageUrl) }}"
                                             alt="{{ $title }}"
                                             class="w-100 h-100 object-fit-cover property-card-img"
                                             loading="lazy">
                                    @else
                                        <div class="property-placeholder w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                                            <i class="bi bi-building mb-1"></i>
                                            <span>No photo</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="property-card-body d-flex flex-column flex-grow-1">
                                    <h3 class="property-title fw-bold text-truncate mb-1" title="{{ $title }}">
                                        {{ $title }}
                                    </h3>

                                    <p class="property-location text-truncate mb-1" title="{{ $location }}">
                                        {{ $location }}
                                    </p>

                                    <p class="property-spec text-truncate mb-2">
                                        {{ $type }}
                                        @if($bedrooms > 0)
                                            &middot; {{ $bedrooms }} {{ \Illuminate\Support\Str::plural('bedroom', $bedrooms) }}
                                        @endif
                                    </p>

                                    <div class="mt-auto pt-1 d-flex align-items-baseline justify-content-between gap-2">
                                        <div>
                                            <span class="property-price fw-bold">
                                                &#8369;{{ number_format($nightlyRate, 0) }}
                                            </span>
                                            <span class="property-price-unit">/ night</span>
                                        </div>

                                        @if($minDays)
                                            <span class="property-stay-tag fw-medium">
                                                {{ $minDays }}d min
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>