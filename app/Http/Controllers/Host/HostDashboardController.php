<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class HostDashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {
        try {
            $hostId = Auth::id();
            if (!$hostId) {
                return redirect()->route('login');
            }

            $now = Carbon::now();
            $startOfCurrentMonth = $now->copy()->startOfMonth();
            $startOfLastMonth = $now->copy()->subMonth()->startOfMonth();
            $endOfLastMonth = $now->copy()->subMonth()->endOfMonth();

            $propertiesCount = Property::where('user_id', $hostId)->count();
            $lastPropertiesCount = Property::where('user_id', $hostId)
                ->where('created_at', '<=', $endOfLastMonth)
                ->count();
            $propertiesGrowth = $this->calculateGrowth((float) $propertiesCount, (float) $lastPropertiesCount);

            $currentResCount = Reservation::whereHas('property', fn($q) => $q->where('user_id', $hostId))
                ->whereBetween('created_at', [$startOfCurrentMonth, $now])
                ->count();
            $lastResCount = Reservation::whereHas('property', fn($q) => $q->where('user_id', $hostId))
                ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
                ->count();
            $reservationsGrowth = $this->calculateGrowth((float) $currentResCount, (float) $lastResCount);

            $currentPendingCount = Reservation::whereHas('property', fn($q) => $q->where('user_id', $hostId))
                ->where('status', 'pending')
                ->count();
            $lastPendingCount = Reservation::whereHas('property', fn($q) => $q->where('user_id', $hostId))
                ->where('status', 'pending')
                ->where('created_at', '<=', $endOfLastMonth)
                ->count();
            $pendingGrowth = $this->calculateGrowth((float) $currentPendingCount, (float) $lastPendingCount);

            $currentRevenue = (float) Reservation::whereHas('property', fn($q) => $q->where('user_id', $hostId))
                ->where('status', 'approved')
                ->whereBetween('created_at', [$startOfCurrentMonth, $now])
                ->sum('host_earnings');

            $lastRevenue = (float) Reservation::whereHas('property', fn($q) => $q->where('user_id', $hostId))
                ->where('status', 'approved')
                ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
                ->sum('host_earnings');
            $revenueGrowth = $this->calculateGrowth($currentRevenue, $lastRevenue);

            $cards = [
                [
                    'title'       => 'Total Properties',
                    'icon'        => 'bi bi-building',
                    'value'       => $this->formatShortNumber((float) $propertiesCount),
                    'growth'      => round($propertiesGrowth, 1),
                    'is_positive' => $propertiesGrowth > 0,
                    'is_neutral'  => $propertiesGrowth == 0.0,
                ],
                [
                    'title'       => 'Total Reservations',
                    'icon'        => 'bi bi-calendar-check',
                    'value'       => $this->formatShortNumber((float) $currentResCount),
                    'growth'      => round($reservationsGrowth, 1),
                    'is_positive' => $reservationsGrowth > 0,
                    'is_neutral'  => $reservationsGrowth == 0.0,
                ],
                [
                    'title'       => 'Pending Requests',
                    'icon'        => 'bi bi-hourglass-split',
                    'value'       => $this->formatShortNumber((float) $currentPendingCount),
                    'growth'      => round($pendingGrowth, 1),
                    'is_positive' => $pendingGrowth < 0,
                    'is_neutral'  => $pendingGrowth == 0.0,
                ],
                [
                    'title'       => 'Total Earnings',
                    'icon'        => 'bi bi-cash-stack',
                    'value'       => "\u{20B1}" . $this->formatShortNumber($currentRevenue),
                    'growth'      => round($revenueGrowth, 1),
                    'is_positive' => $revenueGrowth > 0,
                    'is_neutral'  => $revenueGrowth == 0.0,
                ],
            ];

            $chartDataPackage = $this->compilePreloadedChartMetrics($hostId);
            $statusDistributionPackage = $this->compileBookingStatusMetrics($hostId);
            $propertyPerformancePackage = $this->compilePropertyPerformanceMetrics($hostId);
            $occupancyRatePackage = $this->compilePropertyOccupancyMetrics($hostId);

            $recentReservations = Reservation::whereHas('property', fn($q) => $q->where('user_id', $hostId))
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
        } catch (QueryException $e) {
            Log::error('Database error loading host dashboard.', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return view('host.pages.dashboard.index', $this->getFallbackDashboardData())
                ->with('error', 'Unable to load dashboard analytics right now due to a database error.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error loading host dashboard.', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return view('host.pages.dashboard.index', $this->getFallbackDashboardData())
                ->with('error', 'Something went wrong while loading your host dashboard.');
        }
    }

    private function calculateGrowth(float $current, float $previous): float
    {
        if ($previous == 0.0) {
            return $current > 0.0 ? 100.0 : 0.0;
        }

        return (($current - $previous) / $previous) * 100.0;
    }

    private function formatShortNumber(float $number): string
    {
        if ($number >= 1000000) {
            return round($number / 1000000, 1) . 'M';
        }

        if ($number >= 1000) {
            return round($number / 1000, 1) . 'K';
        }

        return fmod($number, 1.0) !== 0.0
            ? number_format($number, 2)
            : number_format($number, 0);
    }

    private function compilePreloadedChartMetrics(int|string $hostId): array
    {
        $now = Carbon::now();

        $thirtyDaysStart = $now->copy()->subDays(29)->startOfDay();
        $thirtyDaysEnd = $now->copy()->endOfDay();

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

            $thirtyDaysPack['labels'][] = $day->format('M d');
            $thirtyDaysPack['earnings'][] = (float) $dayRecords->where('status', 'approved')->sum('earnings');
            $thirtyDaysPack['confirmed'][] = (int) $dayRecords->where('status', 'approved')->sum('count');
            $thirtyDaysPack['pending'][] = (int) $dayRecords->where('status', 'pending')->sum('count');
        }

        $thisYearStart = $now->copy()->startOfYear();
        $thisYearEnd = $now->copy()->endOfYear();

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

            $thisYearPack['labels'][] = $month->format('M');
            $thisYearPack['earnings'][] = (float) $monthRecords->where('status', 'approved')->sum('earnings');
            $thisYearPack['confirmed'][] = (int) $monthRecords->where('status', 'approved')->sum('count');
            $thisYearPack['pending'][] = (int) $monthRecords->where('status', 'pending')->sum('count');
        }

        $lastYear = $now->year - 1;
        $lastYearStart = Carbon::create($lastYear, 1, 1)->startOfDay();
        $lastYearEnd = Carbon::create($lastYear, 12, 31)->endOfDay();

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

            $lastYearPack['labels'][] = $month->format('M');
            $lastYearPack['earnings'][] = (float) $monthRecords->where('status', 'approved')->sum('earnings');
            $lastYearPack['confirmed'][] = (int) $monthRecords->where('status', 'approved')->sum('count');
            $lastYearPack['pending'][] = (int) $monthRecords->where('status', 'pending')->sum('count');
        }

        return [
            'thirty_days' => $thirtyDaysPack,
            'this_year'   => $thisYearPack,
            'last_year'   => $lastYearPack,
        ];
    }

    private function compileBookingStatusMetrics(int|string $hostId): array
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
            $pack['confirmed'][] = (int) $monthData->where('status', 'approved')->sum('aggregate');
            $pack['pending'][] = (int) $monthData->where('status', 'pending')->sum('aggregate');
            $pack['cancelled'][] = (int) $monthData->whereIn('status', ['cancelled', 'declined', 'rejected'])->sum('aggregate');
        }

        return $pack;
    }

    private function compilePropertyPerformanceMetrics(int|string $hostId): array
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
            if ((float) $property->revenue > 0) {
                $labels[] = $property->title;
                $datasets[] = (float) $property->revenue;
            }
        }

        if (empty($datasets)) {
            return ['labels' => ['No Revenue Recorded'], 'data' => [1]];
        }

        return ['labels' => $labels, 'data' => $datasets];
    }

    private function compilePropertyOccupancyMetrics(int|string $hostId): array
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
        $emptyCard = static fn(string $title, string $icon): array => [
            'title'       => $title,
            'icon'        => $icon,
            'value'       => 0,
            'growth'      => 0,
            'is_positive' => false,
            'is_neutral'  => true,
        ];

        $emptySeries = ['labels' => [], 'earnings' => [], 'confirmed' => [], 'pending' => []];

        return [
            'cards' => [
                $emptyCard('Total Properties', 'bi bi-building'),
                $emptyCard('Total Reservations', 'bi bi-calendar-check'),
                $emptyCard('Pending Requests', 'bi bi-hourglass-split'),
                $emptyCard('Total Earnings', 'bi bi-cash-stack'),
            ],
            'chartDataPackage' => [
                'thirty_days' => $emptySeries,
                'this_year'   => $emptySeries,
                'last_year'   => $emptySeries,
            ],
            'statusDistributionPackage' => [
                'labels'    => [],
                'confirmed' => [],
                'pending'   => [],
                'cancelled' => [],
            ],
            'propertyPerformancePackage' => [
                'labels' => ['No Data'],
                'data'   => [1],
            ],
            'occupancyRatePackage' => [
                'labels' => [],
                'rates'  => [],
            ],
            'recentReservations' => collect([]),
        ];
    }
}