@extends('layouts.host')

@section('title', 'Reviews & Ratings')
@section('page_heading', 'Guest Reviews & Ratings')

@section('content')
@include('components.sweetAlert')

@php
    $selectedRating = (string) request('rating', '');
    $ratingOptions = [
        ''  => 'All Star Ratings',
        '5' => '5 Stars',
        '4' => '4 Stars',
        '3' => '3 Stars',
        '2' => '2 Stars',
        '1' => '1 Star',
    ];
    $currentRatingLabel = $ratingOptions[$selectedRating] ?? 'All Star Ratings';
@endphp

<div class="host-reviews-page">
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="host-rev-title fw-bold mb-1">
                Guest Reviews &amp; Ratings
            </h2>
            <p class="host-rev-subtitle mb-0">
                Monitor guest feedback, star ratings, and stay evaluations across your listed properties.
            </p>
        </div>

        <span class="host-rev-count-pill rounded-pill border border-light fw-semibold d-inline-flex align-items-center gap-2 align-self-start align-self-md-center">
            <i class="bi bi-star-fill"></i>
            <span>{{ number_format((float) ($averageRating ?? 0), 1) }} Avg Score</span>
        </span>
    </div>

    <!-- KPI Cards -->
    @include('host.pages.reviews.includes.cards')

    <!-- Dropdown Filter -->
    <form method="GET" action="{{ route('host.reviews') }}" class="d-flex flex-wrap align-items-center gap-2 mb-4">
        <div class="host-rev-dd position-relative">
            <input type="checkbox" id="ratingDdToggle" class="host-rev-dd-state" aria-hidden="true">

            <label for="ratingDdToggle"
                   class="host-rev-dd-trigger rounded-3 border bg-white d-inline-flex align-items-center justify-content-between gap-3">
                <span class="d-inline-flex align-items-center gap-2">
                    <i class="bi bi-funnel host-rev-dd-icon"></i>
                    <span class="host-rev-dd-label fw-semibold">{{ $currentRatingLabel }}</span>
                </span>
                <i class="bi bi-chevron-down host-rev-dd-chevron"></i>
            </label>

            <label for="ratingDdToggle" class="host-rev-dd-backdrop" aria-hidden="true"></label>

            <div class="host-rev-dd-menu rounded-3 border border-light bg-white shadow-sm p-1" role="menu">
                @foreach($ratingOptions as $val => $text)
                    @php
                        $isSelected = $selectedRating === (string) $val;
                    @endphp
                    <button type="submit"
                            name="rating"
                            value="{{ $val }}"
                            role="menuitemradio"
                            aria-checked="{{ $isSelected ? 'true' : 'false' }}"
                            class="host-rev-dd-option rounded-2 w-100 d-flex align-items-center justify-content-between gap-2 text-start {{ $isSelected ? 'is-selected' : '' }}">
                        <span class="d-inline-flex align-items-center gap-2">
                            @if($val !== '')
                                <span class="host-rev-dd-stars d-inline-flex align-items-center gap-1">
                                    @for($s = 1; $s <= (int) $val; $s++)
                                        <i class="bi bi-star-fill"></i>
                                    @endfor
                                </span>
                            @else
                                <i class="bi bi-stars host-rev-dd-all-icon"></i>
                            @endif
                            <span>{{ $text }}</span>
                        </span>
                        @if($isSelected)
                            <i class="bi bi-check2 host-rev-dd-check"></i>
                        @endif
                    </button>
                @endforeach
            </div>
        </div>

        @if($selectedRating !== '')
            <a href="{{ route('host.reviews') }}"
               class="btn btn-sm host-rev-reset-btn rounded-3 px-3 py-2 fw-semibold text-decoration-none d-inline-flex align-items-center gap-1">
                <i class="bi bi-x-circle"></i>
                <span>Reset Filter</span>
            </a>
        @endif
    </form>

    <!-- Reviews Table Card -->
    <div class="host-rev-table-card rounded-3 bg-white border border-light shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table host-rev-table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Guest</th>
                        <th>Property Unit</th>
                        <th>Rating</th>
                        <th class="host-rev-comment-col">Comment / Feedback</th>
                        <th class="pe-4 text-end">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                        @php
                            $guestName = trim((string) ($review->user->name ?? 'Guest User'));
                            $guestEmail = trim((string) ($review->user->email ?? ''));
                            $guestInitial = strtoupper(substr($guestName !== '' ? $guestName : 'G', 0, 1));
                            $propertyTitle = trim((string) ($review->property->title ?? 'Listing Unavailable'));
                            $score = max(0, min(5, (int) ($review->rating ?? 0)));
                            $commentText = trim((string) ($review->comment ?? ''));
                            $createdDate = $review->created_at ? $review->created_at->format('M d, Y') : '-';
                        @endphp
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="host-rev-avatar rounded-3 fw-bold d-inline-flex align-items-center justify-content-center flex-shrink-0">
                                        {{ $guestInitial }}
                                    </span>
                                    <div class="overflow-hidden lh-sm">
                                        <div class="host-rev-guest-name fw-semibold text-truncate">
                                            {{ $guestName }}
                                        </div>
                                        @if($guestEmail !== '')
                                            <div class="host-rev-guest-email text-truncate">
                                                {{ $guestEmail }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="host-rev-prop-title fw-semibold text-truncate d-block" title="{{ $propertyTitle }}">
                                    {{ $propertyTitle }}
                                </span>
                            </td>

                            <td>
                                <div class="d-inline-flex align-items-center gap-1 text-nowrap">
                                    <span class="host-rev-stars d-inline-flex align-items-center gap-1" aria-label="{{ $score }} out of 5 stars">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $score)
                                                <i class="bi bi-star-fill"></i>
                                            @else
                                                <i class="bi bi-star host-rev-star-empty"></i>
                                            @endif
                                        @endfor
                                    </span>
                                    <span class="host-rev-score-num fw-bold font-monospace ms-1">
                                        {{ number_format($score, 1) }}
                                    </span>
                                </div>
                            </td>

                            <td class="host-rev-comment-cell">
                                @if($commentText !== '')
                                    <p class="host-rev-comment mb-0">{{ $commentText }}</p>
                                @else
                                    <span class="host-rev-no-comment fst-italic">No written comment provided.</span>
                                @endif
                            </td>

                            <td class="pe-4 text-end host-rev-date text-nowrap">
                                {{ $createdDate }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="host-rev-empty py-4">
                                    <i class="bi bi-star d-block mb-2"></i>
                                    <h3 class="host-rev-empty-title fw-bold mb-1">No reviews found</h3>
                                    <p class="mb-0">
                                        @if($selectedRating !== '')
                                            No guest reviews match the {{ $selectedRating }}-star filter.
                                        @else
                                            You have not received any guest ratings or feedback yet.
                                        @endif
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($reviews, 'hasPages') && $reviews->hasPages())
            <div class="host-rev-footer px-4 py-3 border-top border-light bg-white">
                {!! $reviews->withQueryString()->links('pagination::bootstrap-5') !!}
            </div>
        @endif
    </div>
</div>
@endsection