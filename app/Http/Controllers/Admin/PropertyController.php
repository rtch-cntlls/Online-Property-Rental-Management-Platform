<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;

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

        $jsonPath = public_path('json/properties.json');
        $jsonData = file_get_contents($jsonPath);
        $propertyTypes = json_decode($jsonData, true)['property_types'] ?? [];

        $allTypes = [];
        foreach ($propertyTypes as $category => $types) {
            $allTypes = array_merge($allTypes, $types);
        }

        $properties = $query->paginate(10)->withQueryString();

        return view('admin.pages.properties.index', compact('properties', 'allTypes'));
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