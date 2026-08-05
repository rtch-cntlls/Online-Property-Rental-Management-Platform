<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Support\Facades\DB;
use App\Models\Reservation;
use Carbon\Carbon;

class HostPropertyController extends Controller
{
    public function index(Request $request)
    {
        $hostId = auth()->id();
        
        $expiredReservations = Reservation::where('status', 'confirmed')
            ->whereDate('check_out', '<', Carbon::today())
            ->whereHas('property', function($q) use ($hostId) {
                $q->where('user_id', $hostId);
            })->get();

        foreach ($expiredReservations as $reservation) {
            $reservation->update(['status' => 'completed']);

            if ($reservation->property && $reservation->property->status === 'occupied') {
                $reservation->property->update(['status' => 'available']);
            }
        }

        $properties = Property::where('user_id', $hostId)->paginate(9);

        return view('host.pages.properties.index', compact('properties'));
    }

    public function show($id)
    {
        $host = auth()->user();
        $property = Property::where('user_id', $host->id)
                            ->with('images')
                            ->findOrFail($id);

        $typesPath = public_path('json/properties.json');
        $propertyTypesData = json_decode(file_get_contents($typesPath), true);
        $propertyTypes = $propertyTypesData['property_types'] ?? [];

        $amenitiesPath = public_path('json/property_amenities.json');
        $propertyAmenities = json_decode(file_get_contents($amenitiesPath), true);

        return view('host.pages.properties.show', compact('property', 'propertyTypes', 'propertyAmenities'));
    }

    public function create()
    {   
        $typesPath = public_path('json/properties.json');
        $propertyTypesData = json_decode(file_get_contents($typesPath), true);
        $propertyTypes = $propertyTypesData['property_types'] ?? [];

        $amenitiesPath = public_path('json/property_amenities.json');
        $propertyAmenities = json_decode(file_get_contents($amenitiesPath), true);
    
        return view('host.pages.properties.create', compact('propertyTypes', 'propertyAmenities'));
    }      

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|string',
            'full_address' => 'required|string|max:255',
            'price_per_night' => 'required|numeric|min:0',
            'cleaning_fee' => 'nullable|numeric|min:0',
            'service_fee' => 'nullable|numeric|min:0',
            'fixed_days' => 'nullable|integer|min:1',
            'max_guests' => 'required|integer|min:1',
            'bedrooms' => 'required|integer|min:0',
            'bathrooms' => 'required|integer|min:0',
            'beds' => 'required|integer|min:0',
            'check_in_time' => 'nullable|date_format:H:i',
            'check_out_time' => 'nullable|date_format:H:i',
            'amenities' => 'nullable|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,avif|max:5120',
        ]);
    
        try {
            DB::transaction(function () use ($request) {
                $property = Property::create([
                    'user_id' => auth()->id(),
                    'title' => $request->title,
                    'description' => $request->description,
                    'type' => $request->type,
                    'full_address' => $request->full_address,
                    'price_per_night' => $request->price_per_night,
                    'cleaning_fee' => $request->cleaning_fee,
                    'service_fee' => $request->service_fee,
                    'fixed_days' => $request->fixed_days,
                    'max_guests' => $request->max_guests,
                    'bedrooms' => $request->bedrooms,
                    'bathrooms' => $request->bathrooms,
                    'beds' => $request->beds,
                    'check_in_time' => $request->check_in_time,
                    'check_out_time' => $request->check_out_time,
                    'amenities' => $request->amenities ? explode(',', $request->amenities) : [],
                    'status' => 'available',
                ]);
                if ($request->hasFile('images')) {
                    foreach ($request->file('images') as $image) {
                        $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                        $image->move(public_path('properties'), $filename);
    
                        PropertyImage::create([
                            'property_id' => $property->id,
                            'image_path'  => 'properties/' . $filename,
                        ]);
                    }
                }
            });
    
            return redirect()->route('host.properties')->with('success', 'Property added successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to create property: ' . $e->getMessage()]);
        }
    }    
    
    public function update(Request $request, Property $property)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|string|max:255',
            'full_address' => 'required|string|max:255',
            'price_per_night' => 'required|numeric|min:0',
            'cleaning_fee' => 'nullable|numeric|min:0',
            'service_fee' => 'nullable|numeric|min:0',
            'fixed_days' => 'nullable|integer|min:1',
            'max_guests' => 'required|integer|min:1',
            'bedrooms' => 'required|integer|min:0',
            'bathrooms' => 'required|integer|min:0',
            'beds' => 'required|integer|min:0',
            'check_in_time' => 'nullable|date_format:H:i',
            'check_out_time' => 'nullable|date_format:H:i',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,avif|max:5120', // Added
        ]);
    
        try {
            DB::transaction(function () use ($request, $property) {

                $property->update([
                    'title' => $request->title,
                    'description' => $request->description,
                    'type' => $request->type,
                    'full_address' => $request->full_address,
                    'price_per_night' => $request->price_per_night,
                    'cleaning_fee' => $request->cleaning_fee,
                    'service_fee' => $request->service_fee,
                    'fixed_days' => $request->fixed_days,
                    'max_guests' => $request->max_guests,
                    'bedrooms' => $request->bedrooms,
                    'bathrooms' => $request->bathrooms,
                    'beds' => $request->beds,
                    'check_in_time' => $request->check_in_time,
                    'check_out_time' => $request->check_out_time,
                ]);

                if ($request->hasFile('images')) {
                    foreach ($request->file('images') as $image) {
                        $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                        $image->move(public_path('properties'), $filename);
    
                        PropertyImage::create([
                            'property_id' => $property->id,
                            'image_path'  => 'properties/' . $filename,
                        ]);
                    }
                }
            });
    
            return redirect()->back()->with('success', 'Property updated successfully!');
    
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update property: ' . $e->getMessage()]);
        }
    }  

    public function destroy($id)
    {
        $host = auth()->user();

        $property = Property::where('user_id', $host->id)->findOrFail($id);

        try {
            DB::transaction(function () use ($property) {

                foreach ($property->images as $image) {
                    $absolutePath = public_path($image->image_path);
                    if (file_exists($absolutePath)) {
                        @unlink($absolutePath);
                    }
                }

                $property->delete();
            });

            return redirect()
            ->route('host.properties')
            ->with('success', 'Property listing has been permanently removed.');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to delete property: ' . $e->getMessage()]);
        }
    }
}
