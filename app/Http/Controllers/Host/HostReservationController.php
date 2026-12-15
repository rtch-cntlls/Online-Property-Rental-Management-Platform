<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class HostReservationController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        try {
            $hostId = Auth::id();
            if (!$hostId) {
                return redirect()->route('login');
            }

            $query = Reservation::with([
                'user:id,name,email',
                'property:id,title,type,fixed_days',
                'property.images',
            ])->whereHas('property', function ($q) use ($hostId) {
                $q->where('user_id', $hostId);
            });

            if ($request->filled('keyword')) {
                $keyword = trim((string) $request->input('keyword'));
                $query->where(function ($q) use ($keyword) {
                    $q->whereHas('user', function ($userQuery) use ($keyword) {
                        $userQuery->where('name', 'like', "%{$keyword}%")
                            ->orWhere('email', 'like', "%{$keyword}%");
                    })->orWhereHas('property', function ($propQuery) use ($keyword) {
                        $propQuery->where('title', 'like', "%{$keyword}%");
                    });
                });
            }

            $allowedStatuses = ['pending', 'confirmed', 'approved', 'rejected', 'cancelled'];
            $requestedStatus = (string) $request->input('status', 'all');
            if ($requestedStatus !== 'all' && in_array($requestedStatus, $allowedStatuses, true)) {
                if ($requestedStatus === 'confirmed') {
                    $query->whereIn('status', ['confirmed', 'approved']);
                } else {
                    $query->where('status', $requestedStatus);
                }
            }

            if ($request->filled('date_range')) {
                $now = Carbon::now();
                switch ((string) $request->input('date_range')) {
                    case 'today':
                        $query->whereDate('created_at', Carbon::today());
                        break;
                    case 'this_week':
                        $query->whereBetween('created_at', [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()]);
                        break;
                    case 'this_month':
                        $query->whereBetween('created_at', [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()]);
                        break;
                    case 'last_30_days':
                        $query->where('created_at', '>=', $now->copy()->subDays(30));
                        break;
                }
            }

            $reservations = $query->latest()->paginate(10)->withQueryString();

            $baseStatsQuery = Reservation::whereHas('property', function ($q) use ($hostId) {
                $q->where('user_id', $hostId);
            });

            $now = Carbon::now();
            $lastMonth = $now->copy()->subMonth();

            $currentMonthQuery = (clone $baseStatsQuery)->whereBetween('created_at', [
                $now->copy()->startOfMonth(),
                $now->copy()->endOfMonth(),
            ]);

            $confirmedCount = (clone $currentMonthQuery)->whereIn('status', ['confirmed', 'approved'])->count();
            $needsReviewCount = (clone $currentMonthQuery)->where('status', 'pending')->count();
            $rejectedCount = (clone $currentMonthQuery)->where('status', 'rejected')->count();

            $lastMonthQuery = (clone $baseStatsQuery)->whereBetween('created_at', [
                $lastMonth->copy()->startOfMonth(),
                $lastMonth->copy()->endOfMonth(),
            ]);

            $lastConfirmedCount = (clone $lastMonthQuery)->whereIn('status', ['confirmed', 'approved'])->count();
            $lastReviewCount = (clone $lastMonthQuery)->where('status', 'pending')->count();
            $lastRejectedCount = (clone $lastMonthQuery)->where('status', 'rejected')->count();

            $calculateGrowth = static function (int $current, int $previous): array {
                if ($previous === 0) {
                    return [
                        'growth'       => 0.0,
                        'is_positive'  => $current > 0,
                        'has_baseline' => false,
                    ];
                }

                $rate = (($current - $previous) / $previous) * 100.0;
                return [
                    'growth'       => round($rate, 1),
                    'is_positive'  => $rate >= 0.0,
                    'has_baseline' => true,
                ];
            };

            $confirmedStats = $calculateGrowth($confirmedCount, $lastConfirmedCount);
            $reviewStats = $calculateGrowth($needsReviewCount, $lastReviewCount);
            $rejectedStats = $calculateGrowth($rejectedCount, $lastRejectedCount);

            $cards = [
                [
                    'title'        => 'Confirmed Stays',
                    'value'        => number_format($confirmedCount),
                    'growth'       => $confirmedStats['growth'],
                    'is_positive'  => $confirmedStats['is_positive'],
                    'has_baseline' => $confirmedStats['has_baseline'],
                    'is_currency'  => false,
                ],
                [
                    'title'        => 'Needs Review',
                    'value'        => number_format($needsReviewCount),
                    'growth'       => $reviewStats['growth'],
                    'is_positive'  => $reviewStats['is_positive'],
                    'has_baseline' => $reviewStats['has_baseline'],
                    'is_currency'  => false,
                ],
                [
                    'title'        => 'Declined Bookings',
                    'value'        => number_format($rejectedCount),
                    'growth'       => $rejectedStats['growth'],
                    'is_positive'  => $rejectedStats['is_positive'],
                    'has_baseline' => $rejectedStats['has_baseline'],
                    'is_currency'  => false,
                ],
            ];

            return view('host.pages.reserve.index', compact('reservations', 'cards'));
        } catch (QueryException $e) {
            Log::error('Database error loading host reservations.', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return view('host.pages.reserve.index', $this->getFallbackReserveData())
                ->with('error', 'Unable to load reservations right now due to a database error.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error loading host reservations.', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return view('host.pages.reserve.index', $this->getFallbackReserveData())
                ->with('error', 'Something went wrong while loading your reservations.');
        }
    }

    public function updateStatus(Request $request, int|string $id): RedirectResponse
    {
        try {
            $hostId = Auth::id();
            if (!$hostId) {
                return redirect()->route('login');
            }

            $validated = $request->validate([
                'status' => 'required|in:pending,approved,rejected',
            ]);

            $reservation = Reservation::with('property')
                ->where('id', $id)
                ->whereHas('property', function ($q) use ($hostId) {
                    $q->where('user_id', $hostId);
                })
                ->firstOrFail();

            $statusValue = $validated['status'] === 'approved' ? 'confirmed' : $validated['status'];

            $reservation->update([
                'status' => $statusValue,
            ]);

            return redirect()
                ->back()
                ->with('success', 'Reservation status updated successfully.');
        } catch (ValidationException $e) {
            return redirect()
                ->back()
                ->withErrors($e->validator);
        } catch (ModelNotFoundException $e) {
            return redirect()
                ->back()
                ->with('error', 'Reservation record was not found or is not accessible.');
        } catch (QueryException $e) {
            Log::error('Database error updating reservation status.', [
                'user_id'        => Auth::id(),
                'reservation_id' => $id,
                'error'          => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Unable to update reservation status due to a database error.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error updating reservation status.', [
                'user_id'        => Auth::id(),
                'reservation_id' => $id,
                'error'          => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Something went wrong while updating the reservation status.');
        }
    }

    private function getFallbackReserveData(): array
    {
        return [
            'reservations' => new LengthAwarePaginator([], 0, 10, 1),
            'cards'        => [
                [
                    'title'        => 'Confirmed Stays',
                    'value'        => '0',
                    'growth'       => 0.0,
                    'is_positive'  => false,
                    'has_baseline' => false,
                    'is_currency'  => false,
                ],
                [
                    'title'        => 'Needs Review',
                    'value'        => '0',
                    'growth'       => 0.0,
                    'is_positive'  => false,
                    'has_baseline' => false,
                    'is_currency'  => false,
                ],
                [
                    'title'        => 'Declined Bookings',
                    'value'        => '0',
                    'growth'       => 0.0,
                    'is_positive'  => false,
                    'has_baseline' => false,
                    'is_currency'  => false,
                ],
            ],
        ];
    }
}