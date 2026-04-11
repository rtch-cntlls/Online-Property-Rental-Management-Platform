<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class HostReservationController extends Controller
{
    public function index()
    {
        $host = auth()->user();

        $reservations = Reservation::with(['user', 'property'])
            ->whereHas('property', function ($q) use ($host) {
                $q->where('user_id', $host->id);
            })
            ->latest()
            ->get();

        return view('host.pages.reserve.index', compact('reservations'));
    }

    public function updateStatus(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,approved,rejected'
        ]);

        $reservation->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Reservation updated successfully!');
    }
}