<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class HostDashboardController extends Controller
{
    public function index()
    {
        try {
            $host = auth()->user();

            $now = Carbon::now();
            $startOfCurrentMonth = $now->copy()->startOfMonth();
            $startOfLastMonth    = $now->copy()->subMonth()->startOfMonth();
            $endOfLastMonth      = $now->copy()->subMonth()->endOfMonth();

            $propertiesCount = Property::where('user_id', $host->id)->count();
            $lastPropertiesCount = Property::where('user_id', $host->id)
                ->where('created_at', '<=', $endOfLastMonth)
                ->count();
            $propertiesGrowth = $this->calculateGrowth($propertiesCount, $lastPropertiesCount);

            $currentResCount = Reservation::whereHas('property', fn($q) => $q->where('user_id', $host->id))
                ->whereBetween('created_at', [$startOfCurrentMonth, $now])
                ->count();
            $lastResCount = Reservation::whereHas('property', fn($q) => $q->where('user_id', $host->id))
                ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
                ->count();
            $reservationsGrowth = $this->calculateGrowth($currentResCount, $lastResCount);

            $currentPendingCount = Reservation::whereHas('property', fn($q) => $q->where('user_id', $host->id))
                ->where('status', 'pending')
                ->count();
            $lastPendingCount = Reservation::whereHas('property', fn($q) => $q->where('user_id', $host->id))
                ->where('status', 'pending')
                ->where('created_at', '<=', $endOfLastMonth)
                ->count();
            $pendingGrowth = $this->calculateGrowth($currentPendingCount, $lastPendingCount);

            $currentRevenue = Reservation::whereHas('property', fn($q) => $q->where('user_id', $host->id))
                ->where('status', 'approved')
                ->whereBetween('created_at', [$startOfCurrentMonth, $now])
                ->sum('host_earnings');
                
            $lastRevenue = Reservation::whereHas('property', fn($q) => $q->where('user_id', $host->id))
                ->where('status', 'approved')
                ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
                ->sum('host_earnings');
            $revenueGrowth = $this->calculateGrowth($currentRevenue, $lastRevenue);

            $cards = [
                [
                    'title'       => 'Total Properties',
                    'icon'        => 'bi bi-building',
                    'value'       => $this->formatShortNumber($propertiesCount),
                    'growth'      => round($propertiesGrowth, 1),
                    'is_positive' => $propertiesGrowth > 0,
                    'is_neutral'  => $propertiesGrowth == 0,
                ],
                [
                    'title'       => 'Total Reservations',
                    'icon'        => 'bi bi-calendar-check',
                    'value'       => $this->formatShortNumber($currentResCount),
                    'growth'      => round($reservationsGrowth, 1),
                    'is_positive' => $reservationsGrowth > 0,
                    'is_neutral'  => $reservationsGrowth == 0,
                ],
                [
                    'title'       => 'Pending Requests',
                    'icon'        => 'bi bi-hourglass-split',
                    'value'       => $this->formatShortNumber($currentPendingCount),
                    'growth'      => round($pendingGrowth, 1),
                    'is_positive' => $pendingGrowth < 0,
                    'is_neutral'  => $pendingGrowth == 0,
                ],
                [
                    'title'       => 'Total Earnings',
                    'icon'        => 'bi bi-cash-stack',
                    'value'       => '₱' . $this->formatShortNumber($currentRevenue),
                    'growth'      => round($revenueGrowth, 1),
                    'is_positive' => $revenueGrowth > 0,
                    'is_neutral'  => $revenueGrowth == 0,
                ],
            ];

            $chartDataPackage = $this->compilePreloadedChartMetrics($host->id);
            $statusDistributionPackage = $this->compileBookingStatusMetrics($host->id);
            $propertyPerformancePackage = $this->compilePropertyPerformanceMetrics($host->id);
            $occupancyRatePackage = $this->compilePropertyOccupancyMetrics($host->id);

            $recentReservations = Reservation::whereHas('property', fn($q) => $q->where('user_id', $host->id))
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

        } catch (\Exception $e) {
            Log::error('Host Dashboard Generation Failed: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'trace' => $e->getTraceAsString()
            ]);

            return view('host.pages.dashboard.index', $this->getFallbackDashboardData())
                ->with('error', 'We encountered an issue loading your analytics. Some data may be temporarily unavailable.');
        }
    }

    private function calculateGrowth($current, $previous): float
    {
        if ($previous == 0) {
            return $current > 0 ? 100.0 : 0.0;
        }
        return (($current - $previous) / $previous) * 100;
    }

    private function formatShortNumber($number): string
    {
        if ($number >= 1000000) return round($number / 1000000, 1) . 'M';
        if ($number >= 1000) return round($number / 1000, 1) . 'K';
        return number_format((float)$number, strpos($number, '.') !== false ? 2 : 0);
    }

    private function compilePreloadedChartMetrics($hostId)
    {
        $now = Carbon::now();

        $thirtyDaysStart = $now->copy()->subDays(29)->startOfDay();
        $thirtyDaysEnd   = $now->copy()->endOfDay();

        $thirtyDaysReservations = Reservation::whereHas('property', fn($q) => $q->where('user_id', $hostId))
            ->whereBetween('created_at', [$thirtyDaysStart, $thirtyDaysEnd])
            ->select(
                DB::raw('DATE(created_at) as date_key'),
                'status',
                DB::raw('SUM(host_earnings) as earnings'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('date_key', 'status')
            ->get();

        $thirtyDaysPack = ['labels' => [], 'earnings' => [], 'confirmed' => [], 'pending' => []];

        for ($i = 29; $i >= 0; $i--) {
            $day = $now->copy()->subDays($i);
            $dateStr = $day->format('Y-m-d');

            $dayRecords = $thirtyDaysReservations->where('date_key', $dateStr);

            $thirtyDaysPack['labels'][]    = $day->format('M d');
            $thirtyDaysPack['earnings'][]  = (float) $dayRecords->where('status', 'approved')->sum('earnings');
            $thirtyDaysPack['confirmed'][] = (int) $dayRecords->where('status', 'approved')->sum('count');
            $thirtyDaysPack['pending'][]   = (int) $dayRecords->where('status', 'pending')->sum('count');
        }

        $thisYearStart = $now->copy()->startOfYear();
        $thisYearEnd   = $now->copy()->endOfYear();

        $thisYearReservations = Reservation::whereHas('property', fn($q) => $q->where('user_id', $hostId))
            ->whereBetween('created_at', [$thisYearStart, $thisYearEnd])
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month_key"),
                'status',
                DB::raw('SUM(host_earnings) as earnings'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('month_key', 'status')
            ->get();

        $thisYearPack = ['labels' => [], 'earnings' => [], 'confirmed' => [], 'pending' => []];

        for ($m = 1; $m <= 12; $m++) {
            $month = Carbon::create($now->year, $m, 1);
            $monthKey = $month->format('Y-m');

            $monthRecords = $thisYearReservations->where('month_key', $monthKey);

            $thisYearPack['labels'][]    = $month->format('M');
            $thisYearPack['earnings'][]  = (float) $monthRecords->where('status', 'approved')->sum('earnings');
            $thisYearPack['confirmed'][] = (int) $monthRecords->where('status', 'approved')->sum('count');
            $thisYearPack['pending'][]   = (int) $monthRecords->where('status', 'pending')->sum('count');
        }

        $lastYear      = $now->year - 1;
        $lastYearStart = Carbon::create($lastYear, 1, 1)->startOfDay();
        $lastYearEnd   = Carbon::create($lastYear, 12, 31)->endOfDay();

        $lastYearReservations = Reservation::whereHas('property', fn($q) => $q->where('user_id', $hostId))
            ->whereBetween('created_at', [$lastYearStart, $lastYearEnd])
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month_key"),
                'status',
                DB::raw('SUM(host_earnings) as earnings'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('month_key', 'status')
            ->get();

        $lastYearPack = ['labels' => [], 'earnings' => [], 'confirmed' => [], 'pending' => []];

        for ($m = 1; $m <= 12; $m++) {
            $month = Carbon::create($lastYear, $m, 1);
            $monthKey = $month->format('Y-m');

            $monthRecords = $lastYearReservations->where('month_key', $monthKey);

            $lastYearPack['labels'][]    = $month->format('M');
            $lastYearPack['earnings'][]  = (float) $monthRecords->where('status', 'approved')->sum('earnings');
            $lastYearPack['confirmed'][] = (int) $monthRecords->where('status', 'approved')->sum('count');
            $lastYearPack['pending'][]   = (int) $monthRecords->where('status', 'pending')->sum('count');
        }

        return [
            'thirty_days' => $thirtyDaysPack,
            'this_year'   => $thisYearPack,
            'last_year'   => $lastYearPack,
        ];
    }

    private function compileBookingStatusMetrics($hostId)
    {
        $sixMonthsAgo = Carbon::now()->subMonths(5)->startOfMonth();

        $monthlyCounts = Reservation::whereHas('property', fn($q) => $q->where('user_id', $hostId))
            ->where('created_at', '>=', $sixMonthsAgo)
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month_year"),
                'status',
                DB::raw('count(*) as aggregate')
            )
            ->groupBy('month_year', 'status')
            ->get()
            ->groupBy('month_year');

        $pack = ['labels' => [], 'confirmed' => [], 'pending' => [], 'cancelled' => []];

        for ($i = 5; $i >= 0; $i--) {
            $targetMonth = Carbon::now()->subMonths($i);
            $monthKey = $targetMonth->format('Y-m');

            $pack['labels'][] = $targetMonth->format('M Y');
            
            $monthData = $monthlyCounts->get($monthKey, collect([]));
            $pack['confirmed'][] = $monthData->where('status', 'approved')->sum('aggregate');
            $pack['pending'][]   = $monthData->where('status', 'pending')->sum('aggregate');
            
            $pack['cancelled'][] = $monthData->whereIn('status', ['cancelled', 'declined', 'rejected'])->sum('aggregate');
        }

        return $pack;
    }

    private function compilePropertyPerformanceMetrics($hostId)
    {
        $performanceData = Property::where('user_id', $hostId)
            ->withSum(['reservations as revenue' => function ($query) {
                $query->where('status', 'approved');
            }], 'host_earnings')
            ->orderByDesc('revenue')
            ->take(5)
            ->get();

        $labels = [];
        $datasets = [];

        foreach ($performanceData as $property) {
            if ($property->revenue > 0) {
                $labels[] = $property->title;
                $datasets[] = (float)$property->revenue;
            }
        }

        if (empty($datasets)) {
            return ['labels' => ['No Revenue Recorded'], 'data' => [1]];
        }

        return ['labels' => $labels, 'data' => $datasets];
    }

    private function compilePropertyOccupancyMetrics($hostId)
    {
        $startOf30DaysAgo = Carbon::now()->subDays(29)->startOfDay();
        $endOfToday = Carbon::now()->endOfDay();
        $totalTrackingDays = 30;

        $properties = Property::where('user_id', $hostId)
            ->with(['reservations' => function ($query) use ($startOf30DaysAgo, $endOfToday) {
                $query->where('status', 'approved')
                      ->where('check_in', '<=', $endOfToday)
                      ->where('check_out', '>=', $startOf30DaysAgo);
            }])
            ->get();

        $labels = [];
        $rates = [];

        foreach ($properties as $property) {
            $occupiedDays = 0;

            foreach ($property->reservations as $res) {
                $checkIn = Carbon::parse($res->check_in)->max($startOf30DaysAgo);
                $checkOut = Carbon::parse($res->check_out)->min($endOfToday);

                if ($checkIn->lessThanOrEqualTo($checkOut)) {
                    $occupiedDays += $checkIn->diffInDays($checkOut) + 1;
                }
            }

            $occupiedDays = min($occupiedDays, $totalTrackingDays);
            
            $labels[] = $property->title;
            $rates[] = round(($occupiedDays / $totalTrackingDays) * 100, 1);
        }

        return ['labels' => $labels, 'rates' => $rates];
    }

    private function getFallbackDashboardData(): array
    {
        $emptyCard = fn($title, $icon) => [
            'title' => $title, 'icon' => $icon, 'value' => 0, 'growth' => 0, 'is_positive' => false, 'is_neutral' => true
        ];

        return [
            'cards' => [
                $emptyCard('Total Properties', 'bi bi-building'),
                $emptyCard('Total Reservations', 'bi bi-calendar-check'),
                $emptyCard('Pending Requests', 'bi bi-hourglass-split'),
                $emptyCard('Total Earnings', 'bi bi-cash-stack'),
            ],
            'chartDataPackage' => ['thirty_days' => ['labels' => [], 'earnings' => [], 'confirmed' => [], 'pending' => []]],
            'statusDistributionPackage' => ['labels' => [], 'confirmed' => [], 'pending' => [], 'cancelled' => []],
            'propertyPerformancePackage' => ['labels' => ['No Data'], 'data' => [1]],
            'occupancyRatePackage' => ['labels' => [], 'rates' => []],
            'recentReservations' => collect([])
        ];
    }
}