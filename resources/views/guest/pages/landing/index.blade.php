@extends('layouts.guest')
@section('title', 'Home - Premium Rental Marketplace')
@section('content')
@include('components.sweetAlert')

@php
    $selectedType = request('type');
    $heroSlides = [
        [
            'src' => asset('images/landing/hero.avif'),
            'alt' => 'Featured Luxury Residence Main View',
        ],
        [
            'src' => asset('images/landing/gallery-1.avif'),
            'alt' => 'Living Space & Interior View',
        ],
        [
            'src' => asset('images/landing/gallery-2.avif'),
            'alt' => 'Modern Kitchen & Dining Area',
        ],
        [
            'src' => asset('images/landing/gallery-3.avif'),
            'alt' => 'Primary Bedroom Suite',
        ],
        [
            'src' => asset('images/landing/gallery-4.avif'),
            'alt' => 'Private Balcony & Lounge',
        ],
        [
            'src' => asset('images/landing/gallery-5.avif'),
            'alt' => 'Outdoor Pool & Property Grounds',
        ],
    ];
@endphp

<section class="hero-section bg-brand-surface border-bottom py-5">
    <div class="container px-3 px-lg-5 my-lg-3">

        <div class="row align-items-center g-5 mb-md-5 mb-2">
            <!-- Left Content -->
            <div class="col-lg-6 text-start">
                <h1 class="hero-title fw-bold text-brand-ink mb-3">
                    Where your next stay feels like home.<br>
                    <span class="text-brand-primary">Or your property becomes an asset.</span>
                </h1>

                <p class="hero-subtitle text-brand-muted mb-4">
                    Search apartments, condos, houses, and rooms with simple online booking. Whether you are looking for a place to stay or renting out your space, we make it easy.
                </p>

                <div class="d-flex flex-wrap align-items-center gap-3">
                    <a href="{{ route('guest.properties.index') }}" class="btn btn-brand-primary px-3 py-2 fw-semibold rounded-pill d-inline-flex align-items-center gap-2">
                        <span>Explore Properties</span>
                        <span class="btn-arrow-circle d-inline-flex align-items-center justify-content-center rounded-circle">
                            <i class="bi bi-arrow-up-right"></i>
                        </span>
                    </a>

                    @if(auth()->check() && auth()->user()->role !== 'host')
                        <a href="{{ route('guest.upgrade.form') }}" class="btn btn-brand-outline px-4 py-2 fw-semibold rounded-3 d-inline-flex align-items-center gap-2">
                            Become a Host <i class="bi bi-house-add"></i>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Right Framed Showcase Container (Main Image + 5 Right Thumbnails) -->
            <div class="col-lg-6">
                <div class="hero-gallery-container rounded-4 border-0 bg-transparent" data-hero-gallery>
                    <div class="hero-gallery-main rounded-3 overflow-hidden">
                        <img id="heroMainImage"
                            src="{{ $heroSlides[0]['src'] }}"
                            alt="{{ $heroSlides[0]['alt'] }}"
                            class="w-100 h-100 object-fit-cover hero-main-img">
                    </div>

                    <div class="hero-gallery-thumbs" role="group" aria-label="Property preview angles">
                        @foreach($heroSlides as $index => $slide)
                            <button type="button"
                                    class="hero-thumb-btn rounded-3 overflow-hidden border p-0 {{ $index === 0 ? 'is-active' : '' }}"
                                    data-slide-index="{{ $index }}"
                                    data-src="{{ $slide['src'] }}"
                                    data-alt="{{ $slide['alt'] }}"
                                    aria-label="Show {{ $slide['alt'] }}">
                                <img src="{{ $slide['src'] }}"
                                    alt="{{ $slide['alt'] }}"
                                    class="w-100 h-100 object-fit-cover">
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Pill Search Bar -->
        <div class="row justify-content-center pt-3">
            <div class="col-xl-10">
                <form action="{{ route('guest.properties.search') }}" method="GET" class="hero-search-bar shadow-sm bg-white border">
                    <div class="row g-0 align-items-center">

                        <!-- Location -->
                        <div class="col-lg-4 col-md-12 hero-search-segment">
                            <label for="searchLocation" class="hero-search-label d-block fw-bold text-brand-ink">Where</label>
                            <input id="searchLocation"
                                   type="text"
                                   name="search"
                                   value="{{ request('search') }}"
                                   class="form-control border-0 p-0 bg-transparent shadow-none hero-search-input"
                                   placeholder="City, neighborhood...">
                        </div>

                        <!-- Property Type (Custom Dropdown) -->
                        <div class="col-lg-4 col-md-6 hero-search-segment hero-search-divider position-relative" data-hero-dropdown>
                            <label for="searchTypeButton" class="hero-search-label d-block fw-bold text-brand-ink">Property Type</label>
                            <input type="hidden" name="type" id="searchTypeInput" value="{{ $selectedType }}">

                            <button type="button"
                                    id="searchTypeButton"
                                    class="hero-dropdown-trigger w-100 d-flex align-items-center justify-content-between border-0 p-0 bg-transparent shadow-none hero-search-input text-start"
                                    aria-expanded="false"
                                    aria-haspopup="listbox">
                                <span class="hero-dropdown-value text-truncate {{ $selectedType ? '' : 'is-placeholder' }}" data-dropdown-label>
                                    {{ $selectedType ?: 'All residences' }}
                                </span>
                                <i class="bi bi-chevron-down hero-dropdown-chevron text-brand-primary ms-2" aria-hidden="true"></i>
                            </button>

                            <ul class="hero-dropdown-menu list-unstyled mb-0 bg-white border shadow-sm" role="listbox">
                                <li>
                                    <button type="button"
                                            class="hero-dropdown-option w-100 text-start {{ $selectedType === null || $selectedType === '' ? 'is-selected' : '' }}"
                                            data-value=""
                                            data-label="All residences">
                                        All residences
                                    </button>
                                </li>
                                @foreach($allTypes as $type)
                                    <li>
                                        <button type="button"
                                                class="hero-dropdown-option w-100 text-start {{ (string) $selectedType === (string) $type ? 'is-selected' : '' }}"
                                                data-value="{{ $type }}"
                                                data-label="{{ $type }}">
                                            {{ $type }}
                                        </button>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <!-- Max Price + Submit Button -->
                        <div class="col-lg-4 col-md-6 hero-search-segment hero-search-divider d-flex align-items-center justify-content-between pe-2">
                            <div class="w-100 me-2">
                                <label for="searchPrice" class="hero-search-label d-block fw-bold text-brand-ink">Max Budget</label>
                                <div class="d-flex align-items-center">
                                    <span class="text-brand-primary me-1 small fw-bold">₱</span>
                                    <input id="searchPrice"
                                           type="number"
                                           name="max_price"
                                           value="{{ request('max_price') }}"
                                           class="form-control border-0 p-0 bg-transparent shadow-none hero-search-input"
                                           placeholder="Any price">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-brand-primary rounded-pill px-4 py-2 fw-semibold d-inline-flex align-items-center gap-2 flex-shrink-0">
                                <i class="bi bi-search"></i>
                                <span>Search</span>
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>

    </div>
</section>

<div class="bg-white">
    @include('guest.pages.landing.property')
</div>

<div class="bg-brand-surface">
    @include('guest.pages.landing.upgrade')
</div>

<div class="bg-white">
    @include('guest.pages.landing.about')
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Hero Showcase Gallery Auto-Rotate (Every 4 Seconds)
    const gallery = document.querySelector('[data-hero-gallery]');
    if (gallery) {
        const mainImg = gallery.querySelector('#heroMainImage');
        const thumbs = Array.from(gallery.querySelectorAll('.hero-thumb-btn'));
        let currentIndex = 0;
        let timerId = null;

        function setSlide(index) {
            if (!thumbs.length || !mainImg) return;
            currentIndex = (index + thumbs.length) % thumbs.length;
            const activeThumb = thumbs[currentIndex];
            const nextSrc = activeThumb.getAttribute('data-src');
            const nextAlt = activeThumb.getAttribute('data-alt') || 'Property showcase';

            mainImg.classList.add('is-fading');
            setTimeout(function () {
                mainImg.src = nextSrc;
                mainImg.alt = nextAlt;
                mainImg.classList.remove('is-fading');
            }, 140);

            thumbs.forEach(function (btn, idx) {
                btn.classList.toggle('is-active', idx === currentIndex);
            });
        }

        function startAutoPlay() {
            stopAutoPlay();
            timerId = setInterval(function () {
                setSlide(currentIndex + 1);
            }, 4000);
        }

        function stopAutoPlay() {
            if (timerId) {
                clearInterval(timerId);
                timerId = null;
            }
        }

        thumbs.forEach(function (btn, idx) {
            btn.addEventListener('click', function () {
                setSlide(idx);
                startAutoPlay();
            });
        });

        gallery.addEventListener('mouseenter', stopAutoPlay);
        gallery.addEventListener('mouseleave', startAutoPlay);

        startAutoPlay();
    }

    // 2. Custom Pill Dropdown
    document.querySelectorAll('[data-hero-dropdown]').forEach(function (dropdown) {
        const trigger = dropdown.querySelector('.hero-dropdown-trigger');
        const hiddenInput = dropdown.querySelector('input[type="hidden"]');
        const labelEl = dropdown.querySelector('[data-dropdown-label]');
        const options = dropdown.querySelectorAll('.hero-dropdown-option');

        function closeDropdown() {
            dropdown.classList.remove('is-open');
            trigger.setAttribute('aria-expanded', 'false');
        }

        trigger.addEventListener('click', function (e) {
            e.stopPropagation();
            const isOpen = dropdown.classList.contains('is-open');

            document.querySelectorAll('[data-hero-dropdown].is-open').forEach(function (other) {
                if (other !== dropdown) {
                    other.classList.remove('is-open');
                    const otherTrigger = other.querySelector('.hero-dropdown-trigger');
                    if (otherTrigger) {
                        otherTrigger.setAttribute('aria-expanded', 'false');
                    }
                }
            });

            dropdown.classList.toggle('is-open', !isOpen);
            trigger.setAttribute('aria-expanded', String(!isOpen));
        });

        options.forEach(function (opt) {
            opt.addEventListener('click', function () {
                const val = opt.getAttribute('data-value') ?? '';
                const text = opt.getAttribute('data-label') ?? '';

                hiddenInput.value = val;
                labelEl.textContent = text;
                labelEl.classList.toggle('is-placeholder', val === '');

                options.forEach(function (item) {
                    item.classList.toggle('is-selected', item === opt);
                });

                closeDropdown();
            });
        });

        document.addEventListener('click', function (e) {
            if (!dropdown.contains(e.target)) {
                closeDropdown();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeDropdown();
            }
        });
    });
});
</script>
@endsection