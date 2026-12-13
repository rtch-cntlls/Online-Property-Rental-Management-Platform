<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardService $service
    ) {}

    public function index(): View|RedirectResponse
    {
        try {
            $data = $this->service->getDashboardData();

            return view('admin.pages.dashboard.index', is_array($data) ? $data : []);
        } catch (QueryException $e) {
            Log::error('Database error loading admin dashboard metrics.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return view('admin.pages.dashboard.index', $this->fallbackDashboardData())
                ->with('error', 'Unable to load live dashboard metrics right now. Showing fallback state.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error loading admin dashboard.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return view('admin.pages.dashboard.index', $this->fallbackDashboardData())
                ->with('error', 'Something went wrong while loading the dashboard workspace.');
        }
    }

    public function hostAnalytics(): View|RedirectResponse
    {
        try {
            $data = $this->service->gethostAnalytics();

            return view('admin.pages.dashboard.host', is_array($data) ? $data : []);
        } catch (QueryException $e) {
            Log::error('Database error loading admin host analytics.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.dashboard')
                ->with('error', 'Unable to load host analytics right now. Please try again shortly.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error loading admin host analytics.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.dashboard')
                ->with('error', 'Something went wrong while loading host analytics.');
        }
    }

    /**
     * Safe default structure so Blade partials do not throw undefined variable errors on DB failure.
     */
    private function fallbackDashboardData(): array
    {
        return [
            'cards' => [],
            'recentHosts' => collect(),
            'recentProperties' => collect(),
            'growthLabels' => [],
            'growthData' => [],
            'propertyDistribution' => [],
            'propertyTypes' => [],
        ];
    }
}