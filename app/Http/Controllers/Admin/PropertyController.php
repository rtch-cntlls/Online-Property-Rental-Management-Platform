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

        if($request->search) {
            $query->where('title', 'like', "%{$request->search}%")
                ->orWhereHas('user', fn($q) => $q->where('name','like',"%{$request->search}%")
                                                ->orWhere('email','like',"%{$request->search}%"));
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
}
