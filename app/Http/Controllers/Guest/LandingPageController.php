<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\Reservation;

class LandingPageController extends Controller
{
    private function getPropertyTypes()
    {
        $jsonPath = public_path('json/properties.json');
        $jsonData = file_get_contents($jsonPath);
        $propertyTypes = json_decode($jsonData, true)['property_types'] ?? [];
        $allTypes = [];
        foreach ($propertyTypes as $category => $types) {
            $allTypes = array_merge($allTypes, $types);
        }
        return $allTypes;
    }

    public function index()
    {
        $allTypes = $this->getPropertyTypes();

        $properties = Property::with('images')
            ->whereIn('status', ['available', 'occupied'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('guest.pages.landing.index', compact('allTypes', 'properties'));
    }

    public function search(Request $request)
    {
        $allTypes = $this->getPropertyTypes();
        $query = Property::with('images')->whereIn('status', ['available', 'occupied']);

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('address', 'like', '%' . $request->search . '%')
                  ->orWhere('title', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('max_price')) {
            $query->where('price_per_night', '<=', $request->max_price);
        }

        $properties = $query->orderBy('created_at', 'desc')->paginate(12);

        return view('guest.pages.properties.search', compact('allTypes', 'properties'));
    }

    public function show($id)
    {
        $property = Property::with(['images', 'user', 'reviews.user'])
            ->whereIn('status', ['available', 'occupied'])
            ->findOrFail($id);
    
        $existingReservation = null;
        if (auth()->check()) {
            $existingReservation = Reservation::where('property_id', $id)
                ->where('user_id', auth()->id())
                ->where('status', 'pending')
                ->first();
        }
    
        $bookedDates = Reservation::where('property_id', $id)
            ->where('status', 'confirmed')
            ->get(['check_in', 'check_out'])
            ->map(function($reservation) {
                return [
                    'start' => $reservation->check_in->format('Y-m-d'),
                    'end' => $reservation->check_out->format('Y-m-d')
                ];
            });
    
        return view('guest.pages.landing.show', compact('property', 'existingReservation', 'bookedDates'));
    }
}