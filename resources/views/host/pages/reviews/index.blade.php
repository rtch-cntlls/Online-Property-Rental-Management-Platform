@extends('layouts.host')
@section('title', 'Reviews & Ratings')
@section('page_heading', 'Guest Reviews & Ratings')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="font-size: 1.25rem; color: #0f172a; letter-spacing: -0.02em;">Feedback & Reputation</h4>
            <p class="text-muted mb-0" style="font-size: 0.85rem;">Monitor guest feedback, ratings, and experience evaluations for your listing properties.</p>
        </div>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-md-5">
            <div class="card border border-light-subtle shadow-sm rounded-3 p-4 bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-2 bg-warning bg-opacity-10 text-warning p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-star-fill fs-5"></i>
                    </div>
                    <div>
                        <span class="text-muted d-block" style="font-size: 0.78rem;">Average Overall Rating</span>
                        <h3 class="fw-bold text-dark mb-0" style="font-size: 1.4rem;">
                            {{ number_format($averageRating, 1) }} <span class="text-muted fs-6 fw-normal">/ 5.0</span>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card border border-light-subtle shadow-sm rounded-3 p-4 bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-2 bg-secondary-subtle text-secondary p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-chat-square-text-fill fs-5"></i>
                    </div>
                    <div>
                        <span class="text-muted d-block" style="font-size: 0.78rem;">Total Feedback Received</span>
                        <h3 class="fw-bold text-dark mb-0" style="font-size: 1.4rem;">
                            {{ $totalReviewsCount }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="border-0 bg-light rounded-3 mb-4">
        <div class="">
            <form method="GET" action="{{ route('host.reviews') }}" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <select name="rating" class="form-select form-select-sm border-light-subtle shadow-none" style="font-size: 0.8rem;" onchange="this.form.submit()">
                        <option value="">Filter by Star Rating (All)</option>
                        <option value="5" {{ request('rating') == '5' ? 'selected' : '' }}>5 Stars</option>
                        <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>4 Stars</option>
                        <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>3 Stars</option>
                        <option value="2" {{ request('rating') == '2' ? 'selected' : '' }}>2 Stars</option>
                        <option value="1" {{ request('rating') == '1' ? 'selected' : '' }}>1 Star</option>
                    </select>
                </div>
                @if(request('rating'))
                    <div class="col-md-2">
                        <a href="{{ route('host.reviews') }}" class="btn btn-sm btn-light border border-light-subtle text-secondary w-100" style="font-size: 0.78rem;">Reset Filter</a>
                    </div>
                @endif
            </form>
        </div>
    </div>
    <div class="card border border-light-subtle rounded-3 overflow-hidden bg-white shadow-sm mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.84rem;">
                    <thead class="bg-light text-uppercase text-secondary fw-bold border-bottom border-light-subtle" style="font-size: 0.7rem; letter-spacing: 0.06em;">
                        <tr>
                            <th class="ps-4 py-3 text-muted">Guest</th>
                            <th class="py-3 text-muted">Property Unit</th>
                            <th class="py-3 text-muted">Rating</th>
                            <th class="py-3 text-muted" style="width: 35%;">Comment / Feedback</th>
                            <th class="pe-4 py-3 text-end text-muted">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reviews as $review)
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-circle d-flex justify-content-center align-items-center fw-bold shadow-sm border border-light-subtle text-uppercase flex-shrink-0"
                                             style="width: 34px; height: 34px; background: #f8fafc; color: #2563eb; font-size: 0.75rem;">
                                            {{ substr($review->user->name ?? 'G', 0, 1) }}
                                        </div>
                                        <div class="d-flex flex-column">
                                            <span class="fw-semibold text-dark lh-sm mb-1" style="font-size: 0.85rem;">
                                                {{ $review->user->name ?? 'Guest User' }}
                                            </span>
                                            <span class="text-muted" style="font-size: 0.72rem;">
                                                {{ $review->user->email ?? '' }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                
                                <td class="py-3">
                                    <span class="fw-semibold text-dark text-truncate d-block" style="max-width: 220px;" title="{{ $review->property->title ?? '' }}">
                                        {{ $review->property->title ?? 'N/A' }}
                                    </span>
                                </td>

                                <td class="py-3">
                                    <div class="text-warning" style="font-size: 0.85rem;">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $review->rating)
                                                <i class="bi bi-star-fill"></i>
                                            @else
                                                <i class="bi bi-star text-secondary opacity-50"></i>
                                            @endif
                                        @endfor
                                        <span class="ms-1 fw-bold text-dark">({{ $review->rating }}.0)</span>
                                    </div>
                                </td>

                                <td class="py-3 text-secondary text-wrap" style="font-size: 0.82rem; max-width: 300px;">
                                    {{ $review->comment ?: 'No written comment provided.' }}
                                </td>

                                <td class="pe-4 py-3 text-end text-muted" style="font-size: 0.78rem;">
                                    {{ $review->created_at->format('M d, Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 bg-white">
                                    <div class="py-4">
                                        <div class="mb-3 text-secondary opacity-50">
                                            <i class="bi bi-star display-6"></i>
                                        </div>
                                        <h6 class="text-dark fw-bold mb-1" style="font-size: 0.95rem;">No reviews found</h6>
                                        <p class="text-muted mb-0" style="font-size: 0.8rem;">You haven't received any guest ratings or feedback yet.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($reviews->hasPages())
            <div class="card-footer">
                {!! $reviews->withQueryString()->links('pagination::bootstrap-5') !!}
            </div>
        @endif
    </div>
</div>
@endsection