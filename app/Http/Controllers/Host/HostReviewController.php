<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        return view('host.pages.reviews.index', compact('reviews', 'totalReviewsCount', 'averageRating'));
    }
}