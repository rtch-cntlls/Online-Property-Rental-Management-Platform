<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class GuestPropertyController extends Controller
{
    public function index(): View
    {
        $metaDescription = 'Browse all available apartments, houses, condos, and rooms for rent with transparent pricing and online booking.';
        $metaImage = asset('images/landing/hero.avif');

        try {
            $properties = Property::with(['images', 'reviews'])
                ->whereIn('status', ['available', 'occupied'])
                ->latest()
                ->paginate(12);

            return view('guest.pages.properties.index', [
                'properties' => $properties,
                'metaDescription' => $metaDescription,
                'metaImage' => $metaImage,
            ]);
        } catch (QueryException $e) {
            Log::error('Database error loading properties index.', [
                'error' => $e->getMessage(),
            ]);

            return view('guest.pages.properties.index', [
                'properties' => new \Illuminate\Pagination\LengthAwarePaginator([], 0, 12),
                'metaDescription' => $metaDescription,
                'metaImage' => $metaImage,
            ])->with('error', 'Unable to load properties right now. Please try again shortly.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error loading properties index.', [
                'error' => $e->getMessage(),
            ]);

            return view('guest.pages.properties.index', [
                'properties' => new \Illuminate\Pagination\LengthAwarePaginator([], 0, 12),
                'metaDescription' => $metaDescription,
                'metaImage' => $metaImage,
            ])->with('error', 'Something went wrong while loading the property catalog.');
        }
    }
}