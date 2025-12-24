<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\Booking;

class HostDashboardController extends Controller
{
    public function index()
    {
        $host = auth()->user();

        $propertiesCount = $host->properties()->count();

        $bookingsCount = Booking::whereHas('property', fn ($q) =>
            $q->where('user_id', $host->id)
        )->count();

        $pendingRequests = Booking::whereHas('property', fn ($q) =>
            $q->where('user_id', $host->id)
        )->where('status', 'pending')->count();

        $revenue = Booking::whereHas('property', fn ($q) =>
            $q->where('user_id', $host->id)
        )->where('status', 'approved')->sum('amount');

        $cards = [
            [
                'title' => 'Total Properties',
                'icon'  => 'bi bi-building',
                'value' => $propertiesCount
            ],
            [
                'title' => 'Total Bookings',
                'icon'  => 'bi bi-calendar-check',
                'value' => $bookingsCount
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
