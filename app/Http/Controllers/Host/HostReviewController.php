<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class HostReviewController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        try {
            $hostId = Auth::id();
            if (!$hostId) {
                return redirect()->route('login');
            }

            $ratingFilter = null;
            if ($request->filled('rating') && in_array((string) $request->input('rating'), ['1', '2', '3', '4', '5'], true)) {
                $ratingFilter = (int) $request->input('rating');
            }

            $query = Review::with(['property', 'user', 'reservation'])
                ->whereHas('property', function ($q) use ($hostId) {
                    $q->where('user_id', $hostId);
                });

            if (!is_null($ratingFilter)) {
                $query->where('rating', $ratingFilter);
            }

            $reviews = $query->latest()->paginate(10);

            $allHostReviews = Review::whereHas('property', function ($q) use ($hostId) {
                $q->where('user_id', $hostId);
            });

            $totalReviewsCount = (clone $allHostReviews)->count();
            $averageRating = (float) ((clone $allHostReviews)->average('rating') ?? 0);

            $now = Carbon::now();
            $lastMonth = $now->copy()->subMonth();

            $currentMonthCount = (clone $allHostReviews)
                ->whereYear('created_at', $now->year)
                ->whereMonth('created_at', $now->month)
                ->count();

            $lastMonthCount = (clone $allHostReviews)
                ->whereYear('created_at', $lastMonth->year)
                ->whereMonth('created_at', $lastMonth->month)
                ->count();

            $reviewGrowth = $lastMonthCount > 0
                ? (($currentMonthCount - $lastMonthCount) / $lastMonthCount) * 100.0
                : ($currentMonthCount > 0 ? 100.0 : 0.0);

            $cards = [
                [
                    'title'       => 'Average Rating',
                    'value'       => number_format($averageRating, 1) . ' / 5.0',
                    'growth'      => 0.0,
                    'is_positive' => true,
                    'is_neutral'  => true,
                    'is_currency' => false,
                    'show_trend'  => false,
                    'icon'        => 'bi-star-fill',
                ],
                [
                    'title'       => 'Total Feedback Received',
                    'value'       => number_format($totalReviewsCount),
                    'growth'      => round($reviewGrowth, 1),
                    'is_positive' => $reviewGrowth > 0.0,
                    'is_neutral'  => $reviewGrowth == 0.0,
                    'is_currency' => false,
                    'show_trend'  => true,
                    'icon'        => 'bi-chat-square-text-fill',
                ],
            ];

            return view('host.pages.reviews.index', compact(
                'reviews',
                'totalReviewsCount',
                'averageRating',
                'cards'
            ));
        } catch (QueryException $e) {
            Log::error('Database error loading host reviews.', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return view('host.pages.reviews.index', $this->getFallbackReviewData())
                ->with('error', 'Unable to load guest reviews right now due to a database error.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error loading host reviews.', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return view('host.pages.reviews.index', $this->getFallbackReviewData())
                ->with('error', 'Something went wrong while loading your reviews.');
        }
    }

    private function getFallbackReviewData(): array
    {
        $emptyPaginator = new LengthAwarePaginator([], 0, 10, 1);

        return [
            'reviews'           => $emptyPaginator,
            'totalReviewsCount' => 0,
            'averageRating'     => 0.0,
            'cards'             => [
                [
                    'title'       => 'Average Rating',
                    'value'       => '0.0 / 5.0',
                    'growth'      => 0.0,
                    'is_positive' => true,
                    'is_neutral'  => true,
                    'is_currency' => false,
                    'show_trend'  => false,
                    'icon'        => 'bi-star-fill',
                ],
                [
                    'title'       => 'Total Feedback Received',
                    'value'       => '0',
                    'growth'      => 0.0,
                    'is_positive' => false,
                    'is_neutral'  => true,
                    'is_currency' => false,
                    'show_trend'  => true,
                    'icon'        => 'bi-chat-square-text-fill',
                ],
            ],
        ];
    }
}