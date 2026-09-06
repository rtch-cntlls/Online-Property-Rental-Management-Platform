<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class HostReviewController extends Controller
{
    public function index(Request $request)
    {
        $hostId = Auth::id();

        $query = Review::with(['property', 'user', 'reservation'])
            ->whereHas('property', function ($q) use ($hostId) {
                $q->where('user_id', $hostId);
            });

        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        $reviews = $query->latest()->paginate(10);

        $allHostReviews = Review::whereHas('property', function ($q) use ($hostId) {
            $q->where('user_id', $hostId);
        });

        $totalReviewsCount = (clone $allHostReviews)->count();
        $averageRating = (clone $allHostReviews)->average('rating') ?? 0;

        $currentMonthCount = (clone $allHostReviews)
            ->whereYear('created_at', Carbon::now()->year)
            ->whereMonth('created_at', Carbon::now()->month)
            ->count();

        $lastMonthCount = (clone $allHostReviews)
            ->whereYear('created_at', Carbon::now()->subMonth()->year)
            ->whereMonth('created_at', Carbon::now()->subMonth()->month)
            ->count();

        $reviewGrowth = $lastMonthCount > 0 
            ? (($currentMonthCount - $lastMonthCount) / $lastMonthCount) * 100 
            : ($currentMonthCount > 0 ? 100 : 0);

        $cards = [
            [
                'title' => 'Average Rating',
                'value' => number_format($averageRating, 1) . ' / 5.0',
                'growth' => 0.0,
                'is_positive' => true,
                'is_currency' => false,
                'icon' => 'bi-star-fill',
            ],
            [
                'title' => 'Total Feedback Received',
                'value' => number_format($totalReviewsCount),
                'growth' => round($reviewGrowth, 1),
                'is_positive' => $reviewGrowth >= 0,
                'is_currency' => false,
                'icon' => 'bi-chat-square-text-fill',
            ],
        ];

        return view('host.pages.reviews.index', compact(
            'reviews',
            'totalReviewsCount',
            'averageRating',
            'cards'
        ));
    }
}