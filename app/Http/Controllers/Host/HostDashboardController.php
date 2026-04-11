<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\Reservation;

class HostDashboardController extends Controller
{
    public function index()
    {
        $host = auth()->user();

        $propertiesCount = $host->properties()->count();

        $reservationsQuery = Reservation::whereHas('property', function ($q) use ($host) {
            $q->where('user_id', $host->id);
        });

        $reservationsCount = $reservationsQuery->count();

        $pendingRequests = $reservationsQuery->where('status', 'pending')->count();

        $revenue = Reservation::whereHas('property', function ($q) use ($host) {
            $q->where('user_id', $host->id);
        })
        ->where('status', 'approved')
        ->sum('total_price');

        $cards = [
            [
                'title' => 'Total Properties',
                'icon'  => 'bi bi-building',
                'value' => $propertiesCount
            ],
            [
                'title' => 'Total Reservations',
                'icon'  => 'bi bi-calendar-check',
                'value' => $reservationsCount
            ],
            [
                'title' => 'Pending Requests',
                'icon'  => 'bi bi-hourglass-split',
                'value' => $pendingRequests
            ],
            [
                'title' => 'Total Revenue',
                'icon'  => 'bi bi-cash-stack',
                'value' => '₱' . number_format($revenue, 2)
            ],
        ];

        return view('host.pages.dashboard.index', ['cards' => $cards]);
    }
}