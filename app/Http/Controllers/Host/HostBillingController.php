<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

class HostBillingController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();

        $query = Reservation::with(['property', 'user'])
            ->whereHas('property', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->whereIn('status', ['approved', 'confirmed']);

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

        $transactions = $query->latest()->paginate(10);

        $earningsQuery = Reservation::whereHas('property', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->where('status', 'approved');

        $currentMonthReceivables = (clone $earningsQuery)
            ->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->sum('total_price');

        $lastMonthReceivables = (clone $earningsQuery)
            ->whereBetween('created_at', [Carbon::now()->subMonth()->startOfMonth(), Carbon::now()->subMonth()->endOfMonth()])
            ->sum('total_price');

        $currentMonthEarnings = (clone $earningsQuery)
            ->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->sum('host_earnings');

        $lastMonthEarnings = (clone $earningsQuery)
            ->whereBetween('created_at', [Carbon::now()->subMonth()->startOfMonth(), Carbon::now()->subMonth()->endOfMonth()])
            ->sum('host_earnings');

        $receivablesGrowth = $lastMonthReceivables > 0 
            ? (($currentMonthReceivables - $lastMonthReceivables) / $lastMonthReceivables) * 100 
            : ($currentMonthReceivables > 0 ? 100 : 0);

        $earningsGrowth = $lastMonthEarnings > 0 
            ? (($currentMonthEarnings - $lastMonthEarnings) / $lastMonthEarnings) * 100 
            : ($currentMonthEarnings > 0 ? 100 : 0);

        $totalReceivables = (clone $earningsQuery)->sum('total_price');
        $totalNetEarnings = (clone $earningsQuery)->sum('host_earnings');

        $formatNumber = function ($number) {
            if ($number >= 1000000) {
                return number_format($number / 1000000, 1) . 'M';
            } elseif ($number >= 1000) {
                return number_format($number / 1000, 1) . 'K';
            }
            return number_format($number, 2);
        };

       $cards = [
            [
                'title' => 'Total Receivables',
                'value' => $formatNumber($totalReceivables),
                'growth' => round($receivablesGrowth, 1),
                'is_positive' => $receivablesGrowth >= 0,
                'icon' => 'bi-wallet2',
            ],
            [
                'title' => 'Net Host Earnings',
                'value' => $formatNumber($totalNetEarnings),
                'growth' => round($earningsGrowth, 1),
                'is_positive' => $earningsGrowth >= 0,
                'icon' => 'bi-cash-stack',
            ]
        ];

        return view('host.pages.billing.index', compact('transactions', 'cards'));
    }

    public function cancelReservation($id)
    {
        $reservation = Reservation::where('id', $id)
            ->whereHas('property', function ($q) {
                $q->where('user_id', auth()->id());
            })->firstOrFail();

        $reservation->update([
            'status' => 'cancelled'
        ]);

        return back()->with('success', 'Reservation has been marked as Cancelled.');
    }

    public function completeCashPayment($id)
    {
        $reservation = Reservation::with('property')->where('id', $id)
            ->whereHas('property', function ($q) {
                $q->where('user_id', auth()->id());
            })->firstOrFail();

        $reservation->update([
            'status' => 'approved',
            'payment_method' => 'Cash',
            'transaction_reference' => 'CASH-' . strtoupper(Str::random(10)),
            'paid_at' => now()
        ]);

        if ($reservation->property) {
            $today = Carbon::today();
            $checkIn = Carbon::parse($reservation->check_in)->startOfDay();
            $checkOut = Carbon::parse($reservation->check_out)->endOfDay();

            if ($today->betweenIncluded($checkIn, $checkOut)) {
                $reservation->property->update([
                    'status' => 'occupied'
                ]);
            }
        }

        return back()->with('success', 'Cash transaction settled and reservation confirmed!');
    }
}