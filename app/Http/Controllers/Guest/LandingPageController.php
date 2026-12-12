<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use JsonException;
use Throwable;

class LandingPageController extends Controller
{
    private function getPropertyTypes(): array
    {
        $jsonPath = public_path('json/properties.json');

        if (!is_file($jsonPath) || !is_readable($jsonPath)) {
            Log::warning('Property types JSON file missing or unreadable.', ['path' => $jsonPath]);
            return [];
        }

        try {
            $rawContent = file_get_contents($jsonPath);
            if ($rawContent === false) {
                throw new \RuntimeException('Failed reading property types JSON file.');
            }

            $decoded = json_decode($rawContent, true, 512, JSON_THROW_ON_ERROR);
            $propertyTypes = $decoded['property_types'] ?? [];

            if (!is_array($propertyTypes)) {
                return [];
            }

            $allTypes = [];
            foreach ($propertyTypes as $types) {
                if (is_array($types)) {
                    $allTypes = array_merge($allTypes, $types);
                }
            }

            return array_values(array_unique($allTypes));
        } catch (JsonException $e) {
            Log::error('Invalid JSON in properties.json.', [
                'path' => $jsonPath,
                'error' => $e->getMessage(),
            ]);
            return [];
        } catch (Throwable $e) {
            Log::error('Unexpected error loading property types.', [
                'path' => $jsonPath,
                'error' => $e->getMessage(),
            ]);
            return [];
        }
    }

    private function defaultSeo(): array
    {
        return [
            'metaDescription' => 'Discover curated apartments, houses, condos, and rooms for rent. Book verified stays or list your property with confidence.',
            'metaImage' => asset('images/landing/hero.avif'),
        ];
    }

    public function index()
    {
        $allTypes = $this->getPropertyTypes();
        $seo = $this->defaultSeo();

        $schemaData = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => config('app.name', 'E-Rent'),
            'url' => url('/'),
            'logo' => asset('images/logo.png'),
        ];

        try {
            $properties = Property::with('images')
                ->whereIn('status', ['available', 'occupied'])
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get();

            return view('guest.pages.landing.index', [
                'allTypes' => $allTypes,
                'properties' => $properties,
                'metaDescription' => $seo['metaDescription'],
                'metaImage' => $seo['metaImage'],
                'schemaData' => $schemaData,
            ]);
        } catch (QueryException $e) {
            Log::error('Database error on landing index.', [
                'error' => $e->getMessage(),
            ]);

            return view('guest.pages.landing.index', [
                'allTypes' => $allTypes,
                'properties' => collect(),
                'metaDescription' => $seo['metaDescription'],
                'metaImage' => $seo['metaImage'],
                'schemaData' => $schemaData,
            ])->with('error', 'Unable to load featured properties right now. Please try again shortly.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error on landing index.', [
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('guest.properties.index')
                ->with('error', 'Something went wrong while loading the homepage.');
        }
    }

    public function search(Request $request)
    {
        $allTypes = $this->getPropertyTypes();
        $seo = $this->defaultSeo();
        $robots = 'noindex, follow';

        try {
            $validated = $request->validate([
                'search' => ['nullable', 'string', 'max:120'],
                'type' => ['nullable', 'string', 'max:100'],
                'max_price' => ['nullable', 'numeric', 'min:0'],
            ]);

            $query = Property::with('images')
                ->whereIn('status', ['available', 'occupied']);

            if (!empty($validated['search'])) {
                $term = trim($validated['search']);
                $query->where(function ($q) use ($term) {
                    $q->where('address', 'like', '%' . $term . '%')
                      ->orWhere('title', 'like', '%' . $term . '%');
                });
            }

            if (!empty($validated['type'])) {
                $query->where('type', $validated['type']);
            }

            if (isset($validated['max_price']) && $validated['max_price'] !== null) {
                $query->where('price_per_night', '<=', (float) $validated['max_price']);
            }

            $properties = $query->orderBy('created_at', 'desc')
                ->paginate(12)
                ->appends($request->query());

            $searchParts = [];
            if (!empty($validated['type'])) {
                $searchParts[] = $validated['type'];
            }
            if (!empty($validated['search'])) {
                $searchParts[] = 'in ' . trim($validated['search']);
            }
            if (isset($validated['max_price']) && $validated['max_price'] !== null) {
                $searchParts[] = 'up to ₱' . number_format((float) $validated['max_price']);
            }

            $metaDescription = count($searchParts)
                ? 'Browse available ' . implode(' ', $searchParts) . ' rentals with online booking.'
                : $seo['metaDescription'];

            return view('guest.pages.properties.search', [
                'allTypes' => $allTypes,
                'properties' => $properties,
                'metaDescription' => $metaDescription,
                'metaImage' => $seo['metaImage'],
                'robots' => $robots,
            ]);
        } catch (QueryException $e) {
            Log::error('Database error during property search.', [
                'filters' => $request->except(['password', '_token']),
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('guest.properties.index')
                ->withInput()
                ->with('error', 'Search could not be completed due to a database issue.');
        } catch (Throwable $e) {
            Log::error('Unexpected error during property search.', [
                'filters' => $request->except(['password', '_token']),
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('guest.properties.index')
                ->withInput()
                ->with('error', 'An unexpected error occurred while searching properties.');
        }
    }

    public function show($id)
    {
        try {
            if (!is_numeric($id) || (int) $id <= 0) {
                throw (new ModelNotFoundException())->setModel(Property::class, [$id]);
            }

            $propertyId = (int) $id;

            $property = Property::with(['images', 'user', 'reviews.user'])
                ->whereIn('status', ['available', 'occupied'])
                ->findOrFail($propertyId);

            $existingReservation = null;
            if (auth()->check()) {
                $existingReservation = Reservation::where('property_id', $propertyId)
                    ->where('user_id', auth()->id())
                    ->where('status', 'pending')
                    ->first();
            }

            $bookedDates = Reservation::where('property_id', $propertyId)
                ->where('status', 'confirmed')
                ->get(['check_in', 'check_out'])
                ->map(function ($reservation) {
                    return [
                        'start' => optional($reservation->check_in)->format('Y-m-d'),
                        'end' => optional($reservation->check_out)->format('Y-m-d'),
                    ];
                })
                ->filter(fn ($range) => !empty($range['start']) && !empty($range['end']))
                ->values();

            $rawDescription = $property->description
                ?: ($property->title . ' located at ' . $property->address . '. Available for booking.');

            $metaDescription = Str::limit(strip_tags($rawDescription), 158);

            $firstImage = $property->images->first();
            $imagePath = $firstImage->image_path ?? $firstImage->path ?? null;
            $metaImage = !empty($imagePath)
                ? asset('storage/' . ltrim($imagePath, '/'))
                : asset('images/landing/hero.avif');

            $schemaData = array_filter([
                '@context' => 'https://schema.org',
                '@type' => 'Accommodation',
                'name' => $property->title,
                'description' => $metaDescription,
                'image' => $metaImage,
                'url' => url()->current(),
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => $property->address,
                    'addressCountry' => 'PH',
                ],
                'priceRange' => isset($property->price_per_night)
                    ? '₱' . number_format((float) $property->price_per_night)
                    : null,
            ]);

            return view('guest.pages.landing.show', [
                'property' => $property,
                'existingReservation' => $existingReservation,
                'bookedDates' => $bookedDates,
                'metaDescription' => $metaDescription,
                'metaImage' => $metaImage,
                'schemaData' => $schemaData,
            ]);
        } catch (ModelNotFoundException $e) {
            return redirect()
                ->route('guest.properties.index')
                ->with('error', 'The requested property could not be found or is no longer available.');
        } catch (QueryException $e) {
            Log::error('Database error loading property details.', [
                'property_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('guest.properties.index')
                ->with('error', 'Unable to load property details right now. Please try again.');
        } catch (Throwable $e) {
            Log::error('Unexpected error loading property details.', [
                'property_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('guest.properties.index')
                ->with('error', 'Something went wrong while loading this property.');
        }
    }
}