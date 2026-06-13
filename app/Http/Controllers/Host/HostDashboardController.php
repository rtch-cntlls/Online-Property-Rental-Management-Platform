<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class HostDashboardController extends Controller
{
    public function index()
    {
        $host = auth()->user();

        $startOfCurrentMonth = Carbon::now()->startOfMonth();
        $endOfCurrentMonth   = Carbon::now()->endOfMonth();
        $startOfLastMonth    = Carbon::now()->subMonth()->startOfMonth();
        $endOfLastMonth      = Carbon::now()->subMonth()->endOfMonth();

        $calculateGrowth = function ($current, $previous) {
            if ($previous == 0) {
                return $current > 0 ? 100.0 : 0.0;
            }
            return (($current - $previous) / $previous) * 100;
        };

        $formatShortNumber = function ($number) {
            if ($number >= 1000000) {
                return round($number / 1000000, 1) . 'M';
            }
            if ($number >= 1000) {
                return round($number / 1000, 1) . 'K';
            }
            return number_format($number);
        };

        $propertiesCount = $host->properties()->count();
        $lastPropertiesCount = $host->properties()->where('created_at', '<', $startOfCurrentMonth)->count();
        $propertiesGrowth = $calculateGrowth($propertiesCount, $lastPropertiesCount);

        $baseResQuery = Reservation::whereHas('property', function ($q) use ($host) {
            $q->where('user_id', $host->id);
        });

        $currentMonthRes = (clone $baseResQuery)->whereBetween('created_at', [$startOfCurrentMonth, $endOfCurrentMonth]);
        $lastMonthRes = (clone $baseResQuery)->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth]);

        $currentResCount = (clone $currentMonthRes)->count();
        $lastResCount = (clone $lastMonthRes)->count();
        $reservationsGrowth = $calculateGrowth($currentResCount, $lastResCount);

        $currentPendingCount = (clone $currentMonthRes)->where('status', 'pending')->count();
        $lastPendingCount = (clone $lastMonthRes)->where('status', 'pending')->count();
        $pendingGrowth = $calculateGrowth($currentPendingCount, $lastPendingCount);

        $currentRevenue = (clone $currentMonthRes)->whereIn('status', ['approved', 'confirmed'])->sum('total_price');
        $lastRevenue = (clone $lastMonthRes)->whereIn('status', ['approved', 'confirmed'])->sum('total_price');
        $revenueGrowth = $calculateGrowth($currentRevenue, $lastRevenue);

        $cards = [
            [
                'title'       => 'Total Properties',
                'icon'        => 'bi bi-building',
                'value'       => $formatShortNumber($propertiesCount),
                'growth'      => round($propertiesGrowth, 1),
                'is_positive' => $propertiesGrowth >= 0,
            ],
            [
                'title'       => 'Total Reservations',
                'icon'        => 'bi bi-calendar-check',
                'value'       => $formatShortNumber($currentResCount),
                'growth'      => round($reservationsGrowth, 1),
                'is_positive' => $reservationsGrowth >= 0,
            ],
            [
                'title'       => 'Pending Requests',
                'icon'        => 'bi bi-hourglass-split',
                'value'       => $formatShortNumber($currentPendingCount),
                'growth'      => round($pendingGrowth, 1),
                'is_positive' => $pendingGrowth >= 0,
            ],
            [
                'title'       => 'Total Revenue',
                'icon'        => 'bi bi-cash-stack',
                'value'       => $formatShortNumber($currentRevenue),
                'growth'      => round($revenueGrowth, 1),
                'is_positive' => $revenueGrowth >= 0,
            ],
        ];

        $chartDataPackage = $this->compilePreloadedChartMetrics($baseResQuery);
        $statusDistributionPackage = $this->compileBookingStatusMetrics($baseResQuery);
        $propertyPerformancePackage = $this->compilePropertyPerformanceMetrics($host);
        $occupancyRatePackage = $this->compilePropertyOccupancyMetrics($host);

        $recentReservations = (clone $baseResQuery)
            ->with(['property', 'user'])
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        return view('host.pages.dashboard.index', compact(
            'cards', 
            'chartDataPackage', 
            'statusDistributionPackage', 
            'propertyPerformancePackage',
            'occupancyRatePackage',
            'recentReservations'
        ));
    }

    private function compilePreloadedChartMetrics($baseResQuery)
    {
        $revenueQuery = (clone $baseResQuery)->whereIn('status', ['approved', 'confirmed']);
        
        $currentYear = Carbon::now()->year;
        $lastYear = Carbon::now()->subYear()->year;
        $thirtyDaysAgo = Carbon::now()->subDays(29)->startOfDay();

        $thisYearData = (clone $revenueQuery)->whereYear('created_at', $currentYear)
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('SUM(total_price) as total'))
            ->groupBy('month')->pluck('total', 'month')->toArray();

        $lastYearData = (clone $revenueQuery)->whereYear('created_at', $lastYear)
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('SUM(total_price) as total'))
            ->groupBy('month')->pluck('total', 'month')->toArray();

        $thirtyDaysData = (clone $revenueQuery)->whereBetween('created_at', [$thirtyDaysAgo, Carbon::now()->endOfDay()])
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_price) as total'))
            ->groupBy('date')->pluck('total', 'date')->toArray();

        $thisYearCounts = (clone $baseResQuery)->whereYear('created_at', $currentYear)
            ->select(DB::raw('MONTH(created_at) as month'), 'status', DB::raw('count(*) as count'))
            ->groupBy('month', 'status')->get();

        $lastYearCounts = (clone $baseResQuery)->whereYear('created_at', $lastYear)
            ->select(DB::raw('MONTH(created_at) as month'), 'status', DB::raw('count(*) as count'))
            ->groupBy('month', 'status')->get();

        $thirtyDaysCounts = (clone $baseResQuery)->whereBetween('created_at', [$thirtyDaysAgo, Carbon::now()->endOfDay()])
            ->select(DB::raw('DATE(created_at) as date'), 'status', DB::raw('count(*) as count'))
            ->groupBy('date', 'status')->get();

        $pack = [
            'this_year' => ['labels' => [], 'earnings' => [], 'confirmed' => [], 'pending' => []],
            'last_year' => ['labels' => [], 'earnings' => [], 'confirmed' => [], 'pending' => []],
            'thirty_days' => ['labels' => [], 'earnings' => [], 'confirmed' => [], 'pending' => []],
        ];

        for ($m = 1; $m <= 12; $m++) {
            $monthLabel = Carbon::create()->month($m)->format('M');
            $pack['this_year']['labels'][] = $monthLabel;
            $pack['this_year']['earnings'][] = $thisYearData[$m] ?? 0;
            $pack['this_year']['confirmed'][] = $thisYearCounts->where('month', $m)->whereIn('status', ['confirmed', 'approved'])->sum('count');
            $pack['this_year']['pending'][] = $thisYearCounts->where('month', $m)->where('status', 'pending')->sum('count');

            $pack['last_year']['labels'][] = $monthLabel;
            $pack['last_year']['earnings'][] = $lastYearData[$m] ?? 0;
            $pack['last_year']['confirmed'][] = $lastYearCounts->where('month', $m)->whereIn('status', ['confirmed', 'approved'])->sum('count');
            $pack['last_year']['pending'][] = $lastYearCounts->where('month', $m)->where('status', 'pending')->sum('count');
        }

        for ($i = 29; $i >= 0; $i--) {
            $dayObject = Carbon::now()->subDays($i);
            $dateStr = $dayObject->format('Y-m-d');
            $pack['thirty_days']['labels'][] = $dayObject->format('M d');
            $pack['thirty_days']['earnings'][] = $thirtyDaysData[$dateStr] ?? 0;
            $pack['thirty_days']['confirmed'][] = $thirtyDaysCounts->where('date', $dateStr)->whereIn('status', ['confirmed', 'approved'])->sum('count');
            $pack['thirty_days']['pending'][] = $thirtyDaysCounts->where('date', $dateStr)->where('status', 'pending')->sum('count');
        }

        return $pack;
    }

    private function compileBookingStatusMetrics($baseResQuery)
    {
        $monthsToTrack = 6;
        $pack = [
            'labels'    => [],
            'confirmed' => [],
            'pending'   => [],
            'cancelled' => []
        ];

        for ($i = $monthsToTrack - 1; $i >= 0; $i--) {
            $targetMonth = Carbon::now()->subMonths($i);
            $start = (clone $targetMonth)->startOfMonth();
            $end = (clone $targetMonth)->endOfMonth();

            $pack['labels'][] = $targetMonth->format('M Y');

            $monthlyCounts = (clone $baseResQuery)->whereBetween('created_at', [$start, $end])
                ->select('status', DB::raw('count(*) as aggregate'))
                ->groupBy('status')
                ->pluck('aggregate', 'status')
                ->toArray();

            $confirmedCount = ($monthlyCounts['confirmed'] ?? 0) + ($monthlyCounts['approved'] ?? 0);
            $pendingCount   = $monthlyCounts['pending'] ?? 0;
            $cancelledCount = ($monthlyCounts['cancelled'] ?? 0) + ($monthlyCounts['declined'] ?? 0) + ($monthlyCounts['rejected'] ?? 0);

            $pack['confirmed'][] = $confirmedCount;
            $pack['pending'][]   = $pendingCount;
            $pack['cancelled'][] = $cancelledCount;
        }

        return $pack;
    }

    private function compilePropertyPerformanceMetrics($host)
    {
        $performanceData = Property::where('user_id', $host->id)
            ->withSum(['reservations as revenue' => function ($query) {
                $query->whereIn('status', ['approved', 'confirmed']);
            }], 'total_price')
            ->orderByDesc('revenue')
            ->get();

        $labels = [];
        $datasets = [];

        foreach ($performanceData as $property) {
            $labels[] = $property->title;
            $datasets[] = (float)($property->revenue ?? 0);
        }

        if (empty($datasets) || array_sum($datasets) == 0) {
            return [
                'labels' => ['No Revenue Recorded'],
                'data' => [1]
            ];
        }

        return [
            'labels' => $labels,
            'data' => $datasets
        ];
    }

    private function compilePropertyOccupancyMetrics($host)
    {
        $startOf30DaysAgo = Carbon::now()->subDays(29)->startOfDay();
        $endOfToday = Carbon::now()->endOfDay();
        $totalTrackingDays = 30;

        $properties = Property::where('user_id', $host->id)
            ->with(['reservations' => function ($query) use ($startOf30DaysAgo, $endOfToday) {
                $query->whereIn('status', ['approved', 'confirmed'])
                      ->where(function ($q) use ($startOf30DaysAgo, $endOfToday) {
                          $q->whereBetween('check_in', [$startOf30DaysAgo, $endOfToday])
                            ->orWhereBetween('check_out', [$startOf30DaysAgo, $endOfToday])
                            ->orWhere(function ($sub) use ($startOf30DaysAgo, $endOfToday) {
                                $sub->where('check_in', '<=', $startOf30DaysAgo)
                                    ->where('check_out', '>=', $endOfToday);
                            });
                      });
            }])->get();

        $labels = [];
        $rates = [];

        foreach ($properties as $property) {
            $occupiedDays = 0;

            foreach ($property->reservations as $res) {
                $checkIn = Carbon::parse($res->check_in);
                $checkOut = Carbon::parse($res->check_out);

                $overlapStart = $checkIn->max($startOf30DaysAgo);
                $overlapEnd = $checkOut->min($endOfToday);

                if ($overlapStart->lessThanOrEqualTo($overlapEnd)) {
                    $occupiedDays += $overlapStart->diffInDays($overlapEnd) + 1;
                }
            }

            if ($occupiedDays > $totalTrackingDays) {
                $occupiedDays = $totalTrackingDays;
            }

            $occupancyRate = ($occupiedDays / $totalTrackingDays) * 100;

            $labels[] = $property->title;
            $rates[] = round($occupancyRate, 1);
        }

        return [
            'labels' => $labels,
            'rates' => $rates
        ];
    }
}