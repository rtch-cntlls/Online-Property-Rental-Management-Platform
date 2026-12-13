<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class PropertyController extends Controller
{
    private const PER_PAGE = 10;
    private const ALLOWED_STATUSES = ['available', 'occupied', 'suspended'];

    public function index(Request $request): View|RedirectResponse
    {
        try {
            $search = trim((string) $request->query('search', ''));
            $type = trim((string) $request->query('type', ''));
            $status = $request->query('status');

            if (!in_array($status, self::ALLOWED_STATUSES, true)) {
                $status = null;
            }

            $allTypes = $this->loadPropertyTypes();
            if ($type !== '' && !in_array($type, $allTypes, true)) {
                $type = '';
            }

            $query = Property::with('user')->latest();

            if ($search !== '') {
                $escaped = addcslashes($search, '%_\\');
                $query->where(function ($q) use ($escaped, $search) {
                    $q->where('title', 'like', "%{$escaped}%")
                      ->orWhere('full_address', 'like', "%{$escaped}%")
                      ->orWhereHas('user', function ($userQuery) use ($escaped) {
                          $userQuery->where('name', 'like', "%{$escaped}%")
                                    ->orWhere('email', 'like', "%{$escaped}%");
                      });

                    if (ctype_digit($search)) {
                        $q->orWhere('id', (int) $search);
                    }
                });
            }

            if ($type !== '') {
                $query->where('type', $type);
            }

            if ($status !== null) {
                $query->where('status', $status);
            }

            $now = Carbon::now();
            $startOfCurrentMonth = $now->copy()->startOfMonth();
            $startOfLastMonth = $now->copy()->subMonth()->startOfMonth();
            $endOfLastMonth = $now->copy()->subMonth()->endOfMonth();

            $availableTotal = Property::where('status', 'available')->count();
            $availableCurrent = Property::where('status', 'available')
                ->where('created_at', '>=', $startOfCurrentMonth)
                ->count();
            $availableLast = Property::where('status', 'available')
                ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
                ->count();
            $availableGrowth = $this->calculateGrowthRate($availableCurrent, $availableLast);

            $occupiedTotal = Property::where('status', 'occupied')->count();
            $occupiedCurrent = Property::where('status', 'occupied')
                ->where('updated_at', '>=', $startOfCurrentMonth)
                ->count();
            $occupiedLast = Property::where('status', 'occupied')
                ->whereBetween('updated_at', [$startOfLastMonth, $endOfLastMonth])
                ->count();
            $occupiedGrowth = $this->calculateGrowthRate($occupiedCurrent, $occupiedLast);

            $suspendedTotal = Property::where('status', 'suspended')->count();
            $suspendedCurrent = Property::where('status', 'suspended')
                ->where('updated_at', '>=', $startOfCurrentMonth)
                ->count();
            $suspendedLast = Property::where('status', 'suspended')
                ->whereBetween('updated_at', [$startOfLastMonth, $endOfLastMonth])
                ->count();
            $suspendedGrowth = $this->calculateGrowthRate($suspendedCurrent, $suspendedLast);

            $cards = [
                [
                    'title'       => 'Available Properties',
                    'value'       => number_format($availableTotal),
                    'trend'       => ($availableGrowth >= 0 ? '+' : '') . $availableGrowth . '% vs last mo',
                    'trend_is_up' => $availableGrowth >= 0,
                    'subtext'     => "{$availableCurrent} added this month",
                ],
                [
                    'title'       => 'Occupied Listings',
                    'value'       => number_format($occupiedTotal),
                    'trend'       => ($occupiedGrowth >= 0 ? '+' : '') . $occupiedGrowth . '% vs last mo',
                    'trend_is_up' => $occupiedGrowth >= 0,
                    'subtext'     => "{$occupiedCurrent} active this month",
                ],
                [
                    'title'       => 'Suspended Listings',
                    'value'       => number_format($suspendedTotal),
                    'trend'       => abs($suspendedGrowth) . '% vs last mo',
                    'trend_is_up' => $suspendedGrowth <= 0,
                    'subtext'     => "{$suspendedCurrent} flagged this month",
                ],
            ];

            $properties = $query->paginate(self::PER_PAGE)->withQueryString();

            return view('admin.pages.properties.index', [
                'properties'   => $properties,
                'allTypes'     => $allTypes,
                'cards'        => $cards,
                'searchQuery'  => $search,
                'activeType'   => $type,
                'activeStatus' => $status,
            ]);
        } catch (QueryException $e) {
            Log::error('Database error loading properties management in admin.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return view('admin.pages.properties.index', [
                'properties'   => new LengthAwarePaginator([], 0, self::PER_PAGE),
                'allTypes'     => [],
                'cards'        => [],
                'searchQuery'  => '',
                'activeType'   => '',
                'activeStatus' => null,
            ])->with('error', 'Unable to load property listings right now. Please try again shortly.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error loading properties management in admin.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.dashboard')
                ->with('error', 'Something went wrong while loading property management.');
        }
    }

    public function toggleStatus(Request $request, $id): RedirectResponse
    {
        try {
            if (!is_numeric($id) || (int) $id <= 0) {
                throw (new ModelNotFoundException())->setModel(Property::class, [$id]);
            }

            $property = Property::findOrFail((int) $id);
            $newStatusMessage = 'Property status updated.';

            if ($property->status === 'suspended') {
                DB::transaction(function () use ($property, &$newStatusMessage): void {
                    $property->lockForUpdate();
                    $property->update([
                        'status' => 'available',
                        'suspension_note' => null,
                    ]);
                    $newStatusMessage = 'Property listing restored to available.';
                });

                Log::info('Admin unsuspended property listing.', [
                    'admin_id' => Auth::guard('admin')->id(),
                    'property_id' => $property->id,
                ]);
            } else {
                $validated = $request->validate([
                    'suspension_note' => ['required', 'string', 'max:1000'],
                ]);

                $note = trim($validated['suspension_note']);

                DB::transaction(function () use ($property, $note, &$newStatusMessage): void {
                    $property->lockForUpdate();
                    $property->update([
                        'status' => 'suspended',
                        'suspension_note' => $note,
                    ]);
                    $newStatusMessage = 'Property listing has been suspended.';
                });

                Log::warning('Admin suspended property listing.', [
                    'admin_id' => Auth::guard('admin')->id(),
                    'property_id' => $property->id,
                ]);
            }

            return back()->with('success', $newStatusMessage);
        } catch (ValidationException $e) {
            throw $e;
        } catch (ModelNotFoundException $e) {
            return back()->with('error', 'Property listing could not be found.');
        } catch (QueryException $e) {
            Log::error('Database error toggling property status in admin.', [
                'admin_id' => Auth::guard('admin')->id(),
                'property_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Unable to update property status due to a database error.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error toggling property status in admin.', [
                'admin_id' => Auth::guard('admin')->id(),
                'property_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Something went wrong while updating the property status.');
        }
    }

    /**
     * @return array<int, string>
     */
    private function loadPropertyTypes(): array
    {
        $jsonPath = public_path('json/properties.json');
        if (!is_file($jsonPath) || !is_readable($jsonPath)) {
            return [];
        }

        $decoded = json_decode((string) file_get_contents($jsonPath), true);
        if (!is_array($decoded) || !isset($decoded['property_types']) || !is_array($decoded['property_types'])) {
            return [];
        }

        $types = [];
        foreach ($decoded['property_types'] as $categoryTypes) {
            if (is_array($categoryTypes)) {
                foreach ($categoryTypes as $typeName) {
                    if (is_string($typeName) && $typeName !== '') {
                        $types[] = $typeName;
                    }
                }
            }
        }

        return array_values(array_unique($types));
    }

    private function calculateGrowthRate(int|float $current, int|float $previous): float
    {
        if ($previous == 0) {
            return $current > 0 ? 100.0 : 0.0;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }
}