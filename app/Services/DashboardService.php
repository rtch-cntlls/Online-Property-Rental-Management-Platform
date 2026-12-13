<?php

namespace App\Services;

use App\Models\Property;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class DashboardService
{
    public function getDashboardData(): array
    {
        try {
            $now = Carbon::now();
            $currentMonth = $now->copy()->startOfMonth();
            $previousMonthStart = $now->copy()->subMonth()->startOfMonth();
            $previousMonthEnd = $now->copy()->subMonth()->endOfMonth();

            $totalHostsCount = User::where('role', 'host')->count();
            $totalPropertiesCount = Property::count();
            $totalUsersCount = User::where('role', 'user')->count();

            $hostsGrowth = $this->calculateGrowthMetrics(
                User::where('role', 'host')->where('created_at', '>=', $currentMonth)->count(),
                User::where('role', 'host')->whereBetween('created_at', [$previousMonthStart, $previousMonthEnd])->count()
            );

            $propertiesGrowth = $this->calculateGrowthMetrics(
                Property::where('created_at', '>=', $currentMonth)->count(),
                Property::whereBetween('created_at', [$previousMonthStart, $previousMonthEnd])->count()
            );

            $usersGrowth = $this->calculateGrowthMetrics(
                User::where('role', 'user')->where('created_at', '>=', $currentMonth)->count(),
                User::where('role', 'user')->whereBetween('created_at', [$previousMonthStart, $previousMonthEnd])->count()
            );

            $cards = [
                [
                    'title'       => 'Total Hosts',
                    'value'       => number_format($totalHostsCount),
                    'trend'       => $hostsGrowth['string'],
                    'trend_is_up' => $hostsGrowth['is_up'],
                    'subtext'     => 'vs previous month',
                ],
                [
                    'title'       => 'Properties',
                    'value'       => number_format($totalPropertiesCount),
                    'trend'       => $propertiesGrowth['string'],
                    'trend_is_up' => $propertiesGrowth['is_up'],
                    'subtext'     => 'vs previous month',
                ],
                [
                    'title'       => 'Active Users',
                    'value'       => number_format($totalUsersCount),
                    'trend'       => $usersGrowth['string'],
                    'trend_is_up' => $usersGrowth['is_up'],
                    'subtext'     => 'vs previous month',
                ],
            ];

            $recentProperties = Property::with('user')->latest()->take(3)->get();
            $recenthosts = User::where('role', 'host')->latest()->take(5)->get();
            $commonProperties = Property::select('type', DB::raw('COUNT(*) as count'))
                ->groupBy('type')
                ->orderByDesc('count')
                ->take(5)
                ->get();

            $verifiedhosts = User::where('role', 'host')
                ->whereHas('hostProfile', function ($q) {
                    $q->where('status', 'approved');
                })
                ->count();

            $unverifiedhosts = User::where('role', 'host')
                ->whereHas('hostProfile', function ($q) {
                    $q->where('status', 'pending');
                })
                ->count();

            $monthlyUsers = User::select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as count'))
                ->where('role', 'user')
                ->whereYear('created_at', $now->year)
                ->groupBy('month')
                ->orderBy('month')
                ->get()
                ->keyBy('month');

            $months = [];
            $userCounts = [];
            for ($i = 1; $i <= 12; $i++) {
                $months[] = Carbon::create()->month($i)->format('M');
                $userCounts[] = (int) ($monthlyUsers[$i]->count ?? 0);
            }

            $propertyTypeData = Property::select('type', DB::raw('COUNT(*) as count'))
                ->groupBy('type')
                ->orderByDesc('count')
                ->get();

            return [
                'cards'              => $cards,
                'recenthosts'        => $recenthosts,
                'recentProperties'   => $recentProperties,
                'commonProperties'   => $commonProperties,
                'verifiedhosts'      => $verifiedhosts,
                'unverifiedhosts'    => $unverifiedhosts,
                'months'             => $months,
                'userCounts'         => $userCounts,
                'propertyTypes'      => $propertyTypeData->pluck('type'),
                'propertyTypeCounts' => $propertyTypeData->pluck('count'),
            ];
        } catch (QueryException $e) {
            Log::error('Database error building dashboard metrics in DashboardService.', [
                'error' => $e->getMessage(),
            ]);

            throw $e;
        } catch (Throwable $e) {
            Log::critical('Unexpected error building dashboard metrics in DashboardService.', [
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    private function calculateGrowthMetrics(int|float $currentCount, int|float $previousCount): array
    {
        if ($previousCount == 0) {
            return [
                'string' => $currentCount > 0 ? '+100%' : '0%',
                'is_up'  => $currentCount >= 0,
            ];
        }

        $percentageChange = (($currentCount - $previousCount) / $previousCount) * 100;
        $isUp = $percentageChange >= 0;

        return [
            'string' => ($isUp ? '+' : '') . round($percentageChange, 1) . '%',
            'is_up'  => $isUp,
        ];
    }

    public function gethostAnalytics(): array
    {
        try {
            $year = Carbon::now()->year;

            $verified = User::where('role', 'host')
                ->whereHas('hostProfile', function ($q) {
                    $q->where('status', 'approved');
                })
                ->count();

            $unverified = User::where('role', 'host')
                ->whereHas('hostProfile', function ($q) {
                    $q->where('status', 'pending');
                })
                ->count();

            $monthlyVerification = User::select(
                    DB::raw('MONTH(users.created_at) as month'),
                    DB::raw("SUM(CASE WHEN host_profiles.status = 'approved' THEN 1 ELSE 0 END) as verified_count"),
                    DB::raw("SUM(CASE WHEN host_profiles.status = 'pending' THEN 1 ELSE 0 END) as unverified_count")
                )
                ->join('host_profiles', 'users.id', '=', 'host_profiles.user_id')
                ->where('users.role', 'host')
                ->whereYear('users.created_at', $year)
                ->groupBy('month')
                ->orderBy('month')
                ->get()
                ->keyBy('month');

            $months = [];
            $verifiedTrend = [];
            $unverifiedTrend = [];

            for ($i = 1; $i <= 12; $i++) {
                $months[] = Carbon::create()->month($i)->format('M');
                $row = $monthlyVerification[$i] ?? null;
                $verifiedTrend[] = (int) ($row->verified_count ?? 0);
                $unverifiedTrend[] = (int) ($row->unverified_count ?? 0);
            }

            $activityData = User::select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as count'))
                ->where('role', 'host')
                ->whereYear('created_at', $year)
                ->groupBy('month')
                ->orderBy('month')
                ->get()
                ->keyBy('month');

            $joinedTrend = [];
            for ($i = 1; $i <= 12; $i++) {
                $joinedTrend[] = (int) ($activityData[$i]->count ?? 0);
            }

            $tophosts = User::where('users.role', 'host')
                ->leftJoin('properties', 'users.id', '=', 'properties.user_id')
                ->select('users.id', 'users.name', DB::raw('COUNT(properties.id) as total_properties'))
                ->groupBy('users.id', 'users.name')
                ->orderByDesc('total_properties')
                ->take(5)
                ->get();

            return [
                'verified'        => $verified,
                'unverified'      => $unverified,
                'months'          => $months,
                'verifiedTrend'   => $verifiedTrend,
                'unverifiedTrend' => $unverifiedTrend,
                'joinedTrend'     => $joinedTrend,
                'tophostNames'    => $tophosts->pluck('name'),
                'tophostCounts'   => $tophosts->pluck('total_properties'),
            ];
        } catch (QueryException $e) {
            Log::error('Database error building host analytics in DashboardService.', [
                'error' => $e->getMessage(),
            ]);

            throw $e;
        } catch (Throwable $e) {
            Log::critical('Unexpected error building host analytics in DashboardService.', [
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}