<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\Reservation;
use Carbon\Carbon;

class HostCalendarController extends Controller
{
    public function index(Request $request)
    {
        $host = auth()->user();
        $properties = Property::where('user_id', $host->id)->get();
        $selectedPropertyId = $request->get('property_id', 'all');

        $propertyColors = [
            '#0ea5e9',
            '#10b981',
            '#8b5cf6',
            '#f59e0b',
            '#ec4899',
            '#6366f1',
            '#14b8a6',
            '#f97316'
        ];

        $propertyColorMap = [];
        foreach ($properties as $index => $prop) {
            $propertyColorMap[$prop->id] = $propertyColors[$index % count($propertyColors)];
        }

        $reservationsQuery = Reservation::with(['property', 'user'])
            ->where('status', 'confirmed')
            ->whereHas('property', function ($q) use ($host) {
                $q->where('user_id', $host->id);
            });

        if ($selectedPropertyId && $selectedPropertyId !== 'all') {
            $reservationsQuery->where('property_id', $selectedPropertyId);
        }

        $reservations = $reservationsQuery->get();

        $events = [];
        foreach ($reservations as $res) {
            $guestName = $res->user->name ?? 'Guest';
            $propertyTitle = $res->property->title ?? 'Property';
            
            $eventTitle = ($selectedPropertyId === 'all') 
                ? "{$propertyTitle} • {$guestName}" 
                : "{$guestName} ({$res->guests} guests)";

            $propColor = $propertyColorMap[$res->property_id] ?? '#0ea5e9';

            $events[] = [
                'id' => $res->id,
                'title' => $eventTitle,
                'start' => Carbon::parse($res->check_in)->format('Y-m-d'),
                'end' => Carbon::parse($res->check_out)->addDay()->format('Y-m-d'),
                'backgroundColor' => $propColor,
                'borderColor' => $propColor,
                'textColor' => '#ffffff',
                'classNames' => ['fw-medium', 'px-2', 'py-1', 'rounded-2', 'shadow-none'],
                'extendedProps' => [
                    'guest' => $guestName,
                    'guests_count' => $res->guests,
                    'total_price' => $res->total_price,
                    'status' => $res->status,
                    'property' => $propertyTitle
                ]
            ];
        }

        return view('host.pages.calendar.index', compact('properties', 'selectedPropertyId', 'events'));
    }
}