<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class HostCalendarController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        try {
            $hostId = Auth::id();
            if (!$hostId) {
                return redirect()->route('login');
            }

            $properties = Property::where('user_id', $hostId)
                ->orderBy('title')
                ->get();

            $rawPropertyFilter = (string) $request->input('property_id', 'all');
            $validPropertyIds = $properties->pluck('id')->map(fn($id) => (string) $id)->all();

            $selectedPropertyId = ($rawPropertyFilter !== 'all' && in_array($rawPropertyFilter, $validPropertyIds, true))
                ? $rawPropertyFilter
                : 'all';

            $palette = [
                '#1d6446',
                '#0f766e',
                '#2563eb',
                '#b45309',
                '#7c3aed',
                '#be185d',
                '#4d7c0f',
                '#475569',
            ];

            $propertyColorMap = [];
            $propertyLegend = [];
            foreach ($properties as $index => $prop) {
                $color = $palette[$index % count($palette)];
                $propertyColorMap[(string) $prop->id] = $color;
                $propertyLegend[] = [
                    'id'    => $prop->id,
                    'title' => $prop->title ?? 'Listing',
                    'color' => $color,
                ];
            }

            $reservationsQuery = Reservation::with(['property', 'user'])
                ->where('status', 'approved')
                ->whereHas('property', function ($q) use ($hostId) {
                    $q->where('user_id', $hostId);
                });

            if ($selectedPropertyId !== 'all') {
                $reservationsQuery->where('property_id', (int) $selectedPropertyId);
            }

            $reservations = $reservationsQuery->get();

            $events = [];
            foreach ($reservations as $res) {
                $guestName = trim((string) ($res->user->name ?? 'Guest'));
                $propertyTitle = trim((string) ($res->property->title ?? 'Property'));
                $guestsCount = max(1, (int) ($res->guests ?? 1));

                $eventTitle = $selectedPropertyId === 'all'
                    ? "{$propertyTitle} • {$guestName}"
                    : "{$guestName} ({$guestsCount} " . ($guestsCount === 1 ? 'guest' : 'guests') . ")";

                $propColor = $propertyColorMap[(string) $res->property_id] ?? '#1d6446';

                $checkInDate = $res->check_in ? Carbon::parse($res->check_in)->format('Y-m-d') : null;
                $checkOutDate = $res->check_out ? Carbon::parse($res->check_out)->addDay()->format('Y-m-d') : null;

                if (!$checkInDate || !$checkOutDate) {
                    continue;
                }

                $events[] = [
                    'id'              => $res->id,
                    'title'           => $eventTitle,
                    'start'           => $checkInDate,
                    'end'             => $checkOutDate,
                    'backgroundColor' => $propColor,
                    'borderColor'     => $propColor,
                    'textColor'       => '#ffffff',
                    'extendedProps'   => [
                        'guest'        => $guestName !== '' ? $guestName : 'Guest',
                        'guests_count' => $guestsCount,
                        'total_price'  => (float) ($res->total_price ?? 0),
                        'status'       => (string) ($res->status ?? 'approved'),
                        'property'     => $propertyTitle !== '' ? $propertyTitle : 'Property',
                    ],
                ];
            }

            return view('host.pages.calendar.index', compact(
                'properties',
                'selectedPropertyId',
                'propertyLegend',
                'events'
            ));
        } catch (QueryException $e) {
            Log::error('Database error loading host calendar.', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return view('host.pages.calendar.index', $this->getFallbackCalendarData())
                ->with('error', 'Unable to load calendar schedules right now due to a database error.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error loading host calendar.', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return view('host.pages.calendar.index', $this->getFallbackCalendarData())
                ->with('error', 'Something went wrong while loading your calendar.');
        }
    }

    private function getFallbackCalendarData(): array
    {
        return [
            'properties'         => new Collection(),
            'selectedPropertyId' => 'all',
            'propertyLegend'     => [],
            'events'             => [],
        ];
    }
}