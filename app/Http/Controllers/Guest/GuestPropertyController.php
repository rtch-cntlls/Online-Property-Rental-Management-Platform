<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;

class GuestPropertyController extends Controller
{
    public function index() {
        $properties = Property::with(['images', 'reviews'])
            ->whereIn('status', ['available', 'occupied'])
            ->latest()
            ->paginate(12);
            
        return view('guest.pages.properties.index', compact('properties'));
    }
}