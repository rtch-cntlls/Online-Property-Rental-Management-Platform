<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Property;
use Carbon\Carbon;
use Illuminate\Support\Str;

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
    
        $request->validate([
            'booking_range' => 'required',
            'guests' => 'required|integer|min:1|max:' . $property->max_guests,
            'message' => 'nullable|string|max:500',
        ]);
   
        $dates = explode(' to ', $request->booking_range);
        
        if (count($dates) !== 2) {
            return back()->with('error', 'Please select a valid check-in and check-out date.');
        }
    
        $checkIn = Carbon::parse($dates[0])->startOfDay();
        $checkOut = Carbon::parse($dates[1])->startOfDay();
        $nights = $checkIn->diffInDays($checkOut);
    
        if ($property->fixed_days && $nights < $property->fixed_days) {
            return back()->with('error', "This property requires a minimum stay of {$property->fixed_days} nights.");
        }

        $exists = Reservation::where('property_id', $propertyId)
            ->where('status', 'confirmed')
            ->where(function ($query) use ($checkIn, $checkOut) {
                $query->where(function ($q) use ($checkIn, $checkOut) {
 
                    $q->where('check_in', '<=', $checkIn)
                      ->where('check_out', '>', $checkIn);
                })
                ->orWhere(function ($q) use ($checkIn, $checkOut) {

                    $q->where('check_in', '<', $checkOut)
                      ->where('check_out', '>=', $checkOut);
                })
                ->orWhere(function ($q) use ($checkIn, $checkOut) {
           
                    $q->where('check_in', '>=', $checkIn)
                      ->where('check_out', '<=', $checkOut);
                });
            })->exists();
    
        if ($exists) {
            return back()->with('error', 'The selected dates are no longer available because they conflict with an existing confirmed booking.');
        }

        $baseTotal = $property->price_per_night * $nights;
        $total = $baseTotal + ($property->cleaning_fee ?? 0) + ($property->service_fee ?? 0);
        $hostEarnings = $total * 0.97;
    
        Reservation::create([
            'user_id' => auth()->id(),
            'property_id' => $property->id,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'guests' => $request->guests,
            'message' => $request->message,
            'total_price' => $total,
            'host_earnings' => $hostEarnings,
            'status' => 'pending',
        ]);
    
        return back()->with('success', 'Your booking request has been sent to the host for approval!');
    }

    public function processPayment(Request $request, $id)
    {
        $reservation = Reservation::where('id', $id)
            ->where('user_id', auth()->id())
            ->where('status', 'confirmed')
            ->firstOrFail();
    
        $request->validate([
            'payment_method' => 'required|string|in:GCash,Maya,Credit Card',
            'transaction_reference' => 'required|string|min:8|max:20',
        ]);
    
        $reservation->update([
            'payment_method' => $request->payment_method,
            'transaction_reference' => $request->transaction_reference, 
            'paid_at' => now(),
        ]);
    
        return redirect()->route('guest.reservations')
            ->with('success', 'Payment successful! Your stay is now officially secured.');
    }
}