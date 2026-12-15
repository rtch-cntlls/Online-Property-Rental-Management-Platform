<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class HostPropertyController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        try {
            $hostId = Auth::id();
            if (!$hostId) {
                return redirect()->route('login');
            }

            $expiredReservations = Reservation::with('property')
                ->where('status', 'confirmed')
                ->whereDate('check_out', '<', Carbon::today())
                ->whereHas('property', function ($q) use ($hostId) {
                    $q->where('user_id', $hostId);
                })
                ->get();

            foreach ($expiredReservations as $reservation) {
                $reservation->update(['status' => 'completed']);

                if ($reservation->property && $reservation->property->status === 'occupied') {
                    $reservation->property->update(['status' => 'available']);
                }
            }

            $properties = Property::with('images')
                ->where('user_id', $hostId)
                ->latest()
                ->paginate(9);

            return view('host.pages.properties.index', compact('properties'));
        } catch (QueryException $e) {
            Log::error('Database error loading host properties.', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return view('host.pages.properties.index', [
                'properties' => new LengthAwarePaginator([], 0, 9, 1),
            ])->with('error', 'Unable to load properties due to a database error.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error loading host properties.', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return view('host.pages.properties.index', [
                'properties' => new LengthAwarePaginator([], 0, 9, 1),
            ])->with('error', 'Something went wrong while loading your properties.');
        }
    }

    public function show(int|string $id): View|RedirectResponse
    {
        try {
            $hostId = Auth::id();
            if (!$hostId) {
                return redirect()->route('login');
            }

            $property = Property::where('user_id', $hostId)
                ->with('images')
                ->findOrFail($id);

            $propertyTypes = $this->loadJsonList(public_path('json/properties.json'), 'property_types');
            $propertyAmenities = $this->loadJsonList(public_path('json/property_amenities.json'));

            return view('host.pages.properties.show', compact('property', 'propertyTypes', 'propertyAmenities'));
        } catch (ModelNotFoundException $e) {
            return redirect()
                ->route('host.properties')
                ->with('error', 'Property listing was not found or is not accessible.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error viewing property details.', [
                'user_id'     => Auth::id(),
                'property_id' => $id,
                'error'       => $e->getMessage(),
            ]);

            return redirect()
                ->route('host.properties')
                ->with('error', 'Something went wrong while opening the property details.');
        }
    }

    public function create(): View|RedirectResponse
    {
        try {
            $propertyTypes = $this->loadJsonList(public_path('json/properties.json'), 'property_types');
            $propertyAmenities = $this->loadJsonList(public_path('json/property_amenities.json'));

            return view('host.pages.properties.create', compact('propertyTypes', 'propertyAmenities'));
        } catch (Throwable $e) {
            Log::critical('Unexpected error opening property creation form.', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return redirect()
                ->route('host.properties')
                ->with('error', 'Unable to load the property creation form right now.');
        }
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $hostId = Auth::id();
            if (!$hostId) {
                return redirect()->route('login');
            }

            $validated = $request->validate([
                'title'           => 'required|string|max:255',
                'description'     => 'nullable|string',
                'type'            => 'required|string|max:255',
                'full_address'    => 'required|string|max:255',
                'price_per_night' => 'required|numeric|min:0',
                'cleaning_fee'    => 'nullable|numeric|min:0',
                'service_fee'     => 'nullable|numeric|min:0',
                'fixed_days'      => 'nullable|integer|min:1',
                'max_guests'      => 'required|integer|min:1',
                'bedrooms'        => 'required|integer|min:0',
                'bathrooms'       => 'required|integer|min:0',
                'beds'            => 'required|integer|min:0',
                'check_in_time'   => 'nullable|date_format:H:i',
                'check_out_time'  => 'nullable|date_format:H:i',
                'amenities'       => 'nullable|string',
                'images.*'        => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,avif|max:5120',
            ]);

            $amenitiesList = [];
            if (!empty($validated['amenities'])) {
                $amenitiesList = array_values(array_filter(array_map('trim', explode(',', $validated['amenities']))));
            }

            DB::transaction(function () use ($request, $validated, $hostId, $amenitiesList) {
                $property = Property::create([
                    'user_id'         => $hostId,
                    'title'           => trim($validated['title']),
                    'description'     => $validated['description'] ?? null,
                    'type'            => trim($validated['type']),
                    'full_address'    => trim($validated['full_address']),
                    'price_per_night' => $validated['price_per_night'],
                    'cleaning_fee'    => $validated['cleaning_fee'] ?? 0,
                    'service_fee'     => $validated['service_fee'] ?? 0,
                    'fixed_days'      => $validated['fixed_days'] ?? null,
                    'max_guests'      => $validated['max_guests'],
                    'bedrooms'        => $validated['bedrooms'],
                    'bathrooms'       => $validated['bathrooms'],
                    'beds'            => $validated['beds'],
                    'check_in_time'   => $validated['check_in_time'] ?? null,
                    'check_out_time'  => $validated['check_out_time'] ?? null,
                    'amenities'       => $amenitiesList,
                    'status'          => 'available',
                ]);

                if ($request->hasFile('images')) {
                    $uploadDir = public_path('properties');
                    if (!File::isDirectory($uploadDir)) {
                        File::makeDirectory($uploadDir, 0755, true);
                    }

                    foreach ($request->file('images') as $image) {
                        $ext = strtolower($image->getClientOriginalExtension() ?: 'jpg');
                        $filename = time() . '_' . uniqid('', true) . '.' . $ext;
                        $image->move($uploadDir, $filename);

                        PropertyImage::create([
                            'property_id' => $property->id,
                            'image_path'  => 'properties/' . $filename,
                        ]);
                    }
                }
            });

            return redirect()
                ->route('host.properties')
                ->with('success', 'Property added successfully.');
        } catch (ValidationException $e) {
            return redirect()
                ->back()
                ->withErrors($e->validator)
                ->withInput();
        } catch (QueryException $e) {
            Log::error('Database error creating property.', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to create property due to a database error.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error creating property.', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Something went wrong while creating the property.');
        }
    }

    public function update(Request $request, Property $property): RedirectResponse
    {
        try {
            $hostId = Auth::id();
            if (!$hostId) {
                return redirect()->route('login');
            }

            if ((int) $property->user_id !== (int) $hostId) {
                abort(403, 'Unauthorized action on this property.');
            }

            $validated = $request->validate([
                'title'           => 'required|string|max:255',
                'description'     => 'nullable|string',
                'type'            => 'required|string|max:255',
                'full_address'    => 'required|string|max:255',
                'price_per_night' => 'required|numeric|min:0',
                'cleaning_fee'    => 'nullable|numeric|min:0',
                'service_fee'     => 'nullable|numeric|min:0',
                'fixed_days'      => 'nullable|integer|min:1',
                'max_guests'      => 'required|integer|min:1',
                'bedrooms'        => 'required|integer|min:0',
                'bathrooms'       => 'required|integer|min:0',
                'beds'            => 'required|integer|min:0',
                'check_in_time'   => 'nullable|date_format:H:i',
                'check_out_time'  => 'nullable|date_format:H:i',
                'images.*'        => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,avif|max:5120',
            ]);

            DB::transaction(function () use ($request, $validated, $property) {
                $property->update([
                    'title'           => trim($validated['title']),
                    'description'     => $validated['description'] ?? null,
                    'type'            => trim($validated['type']),
                    'full_address'    => trim($validated['full_address']),
                    'price_per_night' => $validated['price_per_night'],
                    'cleaning_fee'    => $validated['cleaning_fee'] ?? 0,
                    'service_fee'     => $validated['service_fee'] ?? 0,
                    'fixed_days'      => $validated['fixed_days'] ?? null,
                    'max_guests'      => $validated['max_guests'],
                    'bedrooms'        => $validated['bedrooms'],
                    'bathrooms'       => $validated['bathrooms'],
                    'beds'            => $validated['beds'],
                    'check_in_time'   => $validated['check_in_time'] ?? null,
                    'check_out_time'  => $validated['check_out_time'] ?? null,
                ]);

                if ($request->hasFile('images')) {
                    $uploadDir = public_path('properties');
                    if (!File::isDirectory($uploadDir)) {
                        File::makeDirectory($uploadDir, 0755, true);
                    }

                    foreach ($request->file('images') as $image) {
                        $ext = strtolower($image->getClientOriginalExtension() ?: 'jpg');
                        $filename = time() . '_' . uniqid('', true) . '.' . $ext;
                        $image->move($uploadDir, $filename);

                        PropertyImage::create([
                            'property_id' => $property->id,
                            'image_path'  => 'properties/' . $filename,
                        ]);
                    }
                }
            });

            return redirect()
                ->back()
                ->with('success', 'Property updated successfully.');
        } catch (ValidationException $e) {
            return redirect()
                ->back()
                ->withErrors($e->validator)
                ->withInput();
        } catch (QueryException $e) {
            Log::error('Database error updating property.', [
                'user_id'     => Auth::id(),
                'property_id' => $property->id ?? null,
                'error'       => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to update property due to a database error.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error updating property.', [
                'user_id'     => Auth::id(),
                'property_id' => $property->id ?? null,
                'error'       => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Something went wrong while updating the property.');
        }
    }

    public function destroy(int|string $id): RedirectResponse
    {
        try {
            $hostId = Auth::id();
            if (!$hostId) {
                return redirect()->route('login');
            }

            $property = Property::with('images')
                ->where('user_id', $hostId)
                ->findOrFail($id);

            DB::transaction(function () use ($property) {
                foreach ($property->images as $image) {
                    if (!empty($image->image_path)) {
                        $absolutePath = public_path($image->image_path);
                        if (File::exists($absolutePath)) {
                            File::delete($absolutePath);
                        }
                    }
                }

                $property->delete();
            });

            return redirect()
                ->route('host.properties')
                ->with('success', 'Property listing has been permanently removed.');
        } catch (ModelNotFoundException $e) {
            return redirect()
                ->route('host.properties')
                ->with('error', 'Property listing was not found or is not accessible.');
        } catch (QueryException $e) {
            Log::error('Database error deleting property.', [
                'user_id'     => Auth::id(),
                'property_id' => $id,
                'error'       => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Failed to delete property due to a database error.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error deleting property.', [
                'user_id'     => Auth::id(),
                'property_id' => $id,
                'error'       => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Something went wrong while deleting the property.');
        }
    }

    private function loadJsonList(string $path, ?string $key = null): array
    {
        if (!File::exists($path)) {
            return [];
        }

        $decoded = json_decode((string) File::get($path), true);
        if (!is_array($decoded)) {
            return [];
        }

        return $key !== null ? ($decoded[$key] ?? []) : $decoded;
    }
}