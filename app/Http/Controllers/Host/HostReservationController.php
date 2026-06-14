<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HostReservationController extends Controller
{
    public function index(Request $request)
    {
        $host = auth()->user();

        $query = Reservation::with([
            'user:id,name,email',
            'property:id,title,type,fixed_days',
            'property.images'
        ])
        ->whereHas('property', function ($q) use ($host) {
            $q->where('user_id', $host->id);
        });

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function($q) use ($keyword) {
                $q->whereHas('user', function($userQuery) use ($keyword) {
                    $userQuery->where('name', 'like', "%{$keyword}%")
                              ->orWhere('email', 'like', "%{$keyword}%");
                })->orWhereHas('property', function($propQuery) use ($keyword) {
                    $propQuery->where('title', 'like', "%{$keyword}%");
                });
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_range')) {
            switch ($request->date_range) {
                case 'today':
                    $query->whereDate('created_at', Carbon::today());
                    break;
                case 'this_week':
                    $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                    break;
                case 'this_month':
                    $query->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]);
                    break;
                case 'last_30_days':
                    $query->where('created_at', '>=', Carbon::now()->subDays(30));
                    break;
            }
        }

        $reservations = $query->latest()->paginate(10)->withQueryString();

        $baseStatsQuery = Reservation::whereHas('property', function ($q) use ($host) {
            $q->where('user_id', $host->id);
        });

        $startOfCurrentMonth = Carbon::now()->startOfMonth();
        $endOfCurrentMonth   = Carbon::now()->endOfMonth();
        $startOfLastMonth    = Carbon::now()->subMonth()->startOfMonth();
        $endOfLastMonth      = Carbon::now()->subMonth()->endOfMonth();

        $currentMonthQuery = (clone $baseStatsQuery)->whereBetween('created_at', [$startOfCurrentMonth, $endOfCurrentMonth]);
        $confirmedCount   = (clone $currentMonthQuery)->where('status', 'confirmed')->count();
        $needsReviewCount = (clone $currentMonthQuery)->where('status', 'pending')->count();
        $rejectedCount    = (clone $currentMonthQuery)->where('status', 'rejected')->count();

        $lastMonthQuery = (clone $baseStatsQuery)->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth]);
        $lastConfirmedCount = (clone $lastMonthQuery)->where('status', 'confirmed')->count();
        $lastReviewCount    = (clone $lastMonthQuery)->where('status', 'pending')->count();
        $lastRejectedCount  = (clone $lastMonthQuery)->where('status', 'rejected')->count();

        $calculateGrowth = function ($current, $previous) {
            if ($previous == 0) {
                return $current > 0 ? 100.0 : 0.0;
            }
            return (($current - $previous) / $previous) * 100;
        };

        $confirmedGrowth = $calculateGrowth($confirmedCount, $lastConfirmedCount);
        $reviewGrowth    = $calculateGrowth($needsReviewCount, $lastReviewCount);
        $rejectedGrowth  = $calculateGrowth($rejectedCount, $lastRejectedCount);

        $cards = [
            [
                'title'       => 'Confirmed Stays',
                'value'       => number_format($confirmedCount),
                'growth'      => round($confirmedGrowth, 1),
                'is_positive' => $confirmedGrowth >= 0,
                'is_currency' => false
            ],
            [
                'title'       => 'Needs Review',
                'value'       => number_format($needsReviewCount),
                'growth'      => round($reviewGrowth, 1),
                'is_positive' => $reviewGrowth >= 0,
                'is_currency' => false
            ],
            [
                'title'       => 'Declined Bookings',
                'value'       => number_format($rejectedCount),
                'growth'      => round($rejectedGrowth, 1),
                'is_positive' => $rejectedGrowth >= 0,
                'is_currency' => false
            ]
        ];

        return view('host.pages.reserve.index', compact('reservations', 'cards'));
    }

    public function updateStatus(Request $request, $id)
    {
        $reservation = Reservation::with('property')->findOrFail($id);
    
        $request->validate([
            'status' => 'required|in:pending,approved,rejected'
        ]);
    
        $statusValue = $request->status === 'approved' ? 'confirmed' : $request->status;
 
        $reservation->update([
            'status' => $statusValue
        ]);
    
        if ($statusValue === 'confirmed' && $reservation->property) {
            $today = Carbon::today();
            $checkIn = Carbon::parse($reservation->check_in)->startOfDay();
            $checkOut = Carbon::parse($reservation->check_out)->endOfDay();
  
            if ($today->betweenIncluded($checkIn, $checkOut)) {
                $reservation->property->update([
                    'status' => 'occupied'
                ]);
            }
        }
    
        return back()->with('success', 'Reservation status adjusted successfully!');
    }
}