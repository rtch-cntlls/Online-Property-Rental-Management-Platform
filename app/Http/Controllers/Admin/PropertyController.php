<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::with('user')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $now = Carbon::now();
        $startOfCurrentMonth = $now->copy()->startOfMonth();
        $startOfLastMonth    = $now->copy()->subMonth()->startOfMonth();
        $endOfLastMonth      = $now->copy()->subMonth()->endOfMonth();

        $availableTotal = Property::where('status', 'available')->count();
        $availableCurrent = Property::where('status', 'available')->where('created_at', '>=', $startOfCurrentMonth)->count();
        $availableLast = Property::where('status', 'available')->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();
        $availableGrowth = $this->calculateGrowthRate($availableCurrent, $availableLast);

        $occupiedTotal = Property::where('status', 'occupied')->count();
        $occupiedCurrent = Property::where('status', 'occupied')->where('updated_at', '>=', $startOfCurrentMonth)->count();
        $occupiedLast = Property::where('status', 'occupied')->whereBetween('updated_at', [$startOfLastMonth, $endOfLastMonth])->count();
        $occupiedGrowth = $this->calculateGrowthRate($occupiedCurrent, $occupiedLast);

        $suspendedTotal = Property::where('status', 'suspended')->count();
        $suspendedCurrent = Property::where('status', 'suspended')->where('updated_at', '>=', $startOfCurrentMonth)->count();
        $suspendedLast = Property::where('status', 'suspended')->whereBetween('updated_at', [$startOfLastMonth, $endOfLastMonth])->count();
        $suspendedGrowth = $this->calculateGrowthRate($suspendedCurrent, $suspendedLast);

        $cards = [
            [
                'title'        => 'Available Properties',
                'value'        => number_format($availableTotal),
                'icon'         => 'bi-house-check-fill',
                'growth'       => abs($availableGrowth),
                'growth_class' => $availableGrowth > 0 ? 'app-growth-up' : ($availableGrowth < 0 ? 'app-growth-down' : 'app-growth-neutral'),
                'growth_icon'  => $availableGrowth > 0 ? 'bi-arrow-up-short' : ($availableGrowth < 0 ? 'bi-arrow-down-short' : 'bi-dash'),
            ],
            [
                'title'        => 'Occupied Listings',
                'value'        => number_format($occupiedTotal),
                'icon'         => 'bi-house-door-fill',
                'growth'       => abs($occupiedGrowth),
                'growth_class' => $occupiedGrowth > 0 ? 'app-growth-up' : ($occupiedGrowth < 0 ? 'app-growth-down' : 'app-growth-neutral'),
                'growth_icon'  => $occupiedGrowth > 0 ? 'bi-arrow-up-short' : ($occupiedGrowth < 0 ? 'bi-arrow-down-short' : 'bi-dash'),
            ],
            [
                'title'        => 'Suspended Listings',
                'value'        => number_format($suspendedTotal),
                'icon'         => 'bi-house-x-fill',
                'growth'       => abs($suspendedGrowth),
                'growth_class' => $suspendedGrowth < 0 ? 'app-growth-up' : ($suspendedGrowth > 0 ? 'app-growth-down' : 'app-growth-neutral'),
                'growth_icon'  => $suspendedGrowth > 0 ? 'bi-arrow-up-short' : ($suspendedGrowth < 0 ? 'bi-arrow-down-short' : 'bi-dash'),
            ],
        ];

        $jsonPath = public_path('json/properties.json');
        $jsonData = file_exists($jsonPath) ? file_get_contents($jsonPath) : '{}';
        $propertyTypes = json_decode($jsonData, true)['property_types'] ?? [];

        $allTypes = [];
        foreach ($propertyTypes as $category => $types) {
            $allTypes = array_merge($allTypes, $types);
        }

        $properties = $query->paginate(10)->withQueryString();

        return view('admin.pages.properties.index', compact('properties', 'allTypes', 'cards'));
    }

    private function calculateGrowthRate($current, $previous)
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }

    public function toggleStatus(Request $request, $id)
    {
        $property = Property::findOrFail($id);

        if ($property->status === 'suspended') {
            $property->update([
                'status' => 'available',
                'suspension_note' => null
            ]);
            $message = 'Property has been successfully unsuspended.';
        } else {
            $request->validate([
                'suspension_note' => 'nullable|string|max:1000'
            ]);

            $property->update([
                'status' => 'suspended',
                'suspension_note' => $request->input('suspension_note') ?? 'No reason provided by administrator.'
            ]);
            $message = 'Property has been successfully suspended.';
        }

        return back()->with('success', $message);
    }
}