<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Property;
use Carbon\Carbon;

class ReservationController extends Controller
{
    public function myReservations()
    {
        $reservations = Reservation::with('property')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('guest.pages.reservations.index', compact('reservations'));
    }

    public function store(Request $request, $propertyId)
    {
        $property = Property::findOrFail($propertyId);

        $days = $property->fixed_days ?? 1;

        $checkIn = Carbon::today();
        $checkOut = Carbon::today()->addDays($days);

        $total = $property->price_per_night
            + ($property->cleaning_fee ?? 0)
            + ($property->service_fee ?? 0);

        Reservation::create([
            'user_id' => auth()->id(),
            'property_id' => $property->id,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'guests' => 1,
            'total_price' => $total,
        ]);

        return back()->with('success', 'Reservation successful!');
    }
}