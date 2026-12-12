<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Reservation;
use App\Models\Review;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class ReservationController extends Controller
{
    public function myReservations(): View|RedirectResponse
    {
        try {
            $reservations = Reservation::with(['property.images'])
                ->where('user_id', Auth::id())
                ->latest()
                ->get();

            return view('guest.pages.reservations.index', [
                'reservations' => $reservations,
                'robots' => 'noindex, nofollow',
            ]);
        } catch (QueryException $e) {
            Log::error('Database error loading guest reservations.', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return view('guest.pages.reservations.index', [
                'reservations' => collect(),
                'robots' => 'noindex, nofollow',
            ])->with('error', 'Unable to load your reservations right now. Please try again shortly.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error loading guest reservations.', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('guest.landing')
                ->with('error', 'Something went wrong while loading your trips.');
        }
    }

    public function store(Request $request, $propertyId): RedirectResponse
    {
        try {
            $userId = Auth::id();
            if (!$userId) {
                return redirect()
                    ->route('guest.login')
                    ->with('error', 'Please sign in to reserve a property.');
            }

            if (!is_numeric($propertyId) || (int) $propertyId <= 0) {
                throw (new ModelNotFoundException())->setModel(Property::class, [$propertyId]);
            }

            $property = Property::findOrFail((int) $propertyId);

            $validated = $request->validate([
                'booking_range' => ['required', 'string', 'max:100'],
                'guests'        => ['required', 'integer', 'min:1', 'max:' . max(1, (int) $property->max_guests)],
                'message'       => ['nullable', 'string', 'max:500'],
            ]);

            $dates = explode(' to ', trim($validated['booking_range']));
            if (count($dates) !== 2) {
                return back()
                    ->withInput()
                    ->with('error', 'Please select a valid check-in and check-out date range.');
            }

            try {
                $checkIn = Carbon::createFromFormat('Y-m-d', trim($dates[0]))->startOfDay();
                $checkOut = Carbon::createFromFormat('Y-m-d', trim($dates[1]))->startOfDay();
            } catch (Throwable $e) {
                $checkIn = Carbon::parse(trim($dates[0]))->startOfDay();
                $checkOut = Carbon::parse(trim($dates[1]))->startOfDay();
            }

            if ($checkOut->lte($checkIn)) {
                return back()
                    ->withInput()
                    ->with('error', 'Check-out date must be after the check-in date.');
            }

            if ($checkIn->lt(Carbon::today())) {
                return back()
                    ->withInput()
                    ->with('error', 'Check-in date cannot be in the past.');
            }

            $nights = $checkIn->diffInDays($checkOut);

            if (!empty($property->fixed_days) && $nights < (int) $property->fixed_days) {
                return back()
                    ->withInput()
                    ->with('error', "This property requires a minimum stay of {$property->fixed_days} nights.");
            }

            DB::transaction(function () use ($property, $userId, $checkIn, $checkOut, $nights, $validated) {
                $hasConflict = Reservation::where('property_id', $property->id)
                    ->whereIn('status', ['confirmed', 'approved'])
                    ->where(function ($query) use ($checkIn, $checkOut) {
                        $query->where(function ($q) use ($checkIn, $checkOut) {
                            $q->where('check_in', '<=', $checkIn)
                              ->where('check_out', '>', $checkIn);
                        })->orWhere(function ($q) use ($checkIn, $checkOut) {
                            $q->where('check_in', '<', $checkOut)
                              ->where('check_out', '>=', $checkOut);
                        })->orWhere(function ($q) use ($checkIn, $checkOut) {
                            $q->where('check_in', '>=', $checkIn)
                              ->where('check_out', '<=', $checkOut);
                        });
                    })
                    ->lockForUpdate()
                    ->exists();

                if ($hasConflict) {
                    throw new \RuntimeException('DATE_CONFLICT');
                }

                $baseTotal = (float) $property->price_per_night * $nights;
                $total = $baseTotal + (float) ($property->cleaning_fee ?? 0) + (float) ($property->service_fee ?? 0);
                $hostEarnings = round($total * 0.97, 2);

                Reservation::create([
                    'user_id'       => $userId,
                    'property_id'   => $property->id,
                    'check_in'      => $checkIn,
                    'check_out'     => $checkOut,
                    'guests'        => (int) $validated['guests'],
                    'message'       => isset($validated['message']) ? trim($validated['message']) : null,
                    'total_price'   => $total,
                    'host_earnings' => $hostEarnings,
                    'status'        => 'pending',
                ]);
            });

            return back()->with('success', 'Your booking request has been sent to the host for approval.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (ModelNotFoundException $e) {
            return redirect()
                ->route('guest.properties.index')
                ->with('error', 'The selected property could not be found.');
        } catch (\RuntimeException $e) {
            if ($e->getMessage() === 'DATE_CONFLICT') {
                return back()
                    ->withInput()
                    ->with('error', 'Those dates overlap with an existing booking. Please choose another range.');
            }

            Log::error('Runtime error creating reservation.', [
                'user_id' => Auth::id(),
                'property_id' => $propertyId,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Unable to process your booking request right now.');
        } catch (QueryException $e) {
            Log::error('Database error creating reservation.', [
                'user_id' => Auth::id(),
                'property_id' => $propertyId,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'A database issue occurred while submitting your reservation.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error creating reservation.', [
                'user_id' => Auth::id(),
                'property_id' => $propertyId,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Something went wrong while submitting your reservation.');
        }
    }

    public function processPayment(Request $request, $id): RedirectResponse
    {
        try {
            $userId = Auth::id();
            if (!$userId) {
                return redirect()
                    ->route('guest.login')
                    ->with('error', 'Please sign in to complete payment.');
            }

            if (!is_numeric($id) || (int) $id <= 0) {
                throw (new ModelNotFoundException())->setModel(Reservation::class, [$id]);
            }

            $validated = $request->validate([
                'payment_method'        => ['required', 'string', 'in:GCash,Maya,Credit Card'],
                'transaction_reference' => ['required', 'string', 'min:8', 'max:20'],
            ]);

            DB::transaction(function () use ($id, $userId, $validated) {
                $reservation = Reservation::with('property')
                    ->where('id', (int) $id)
                    ->where('user_id', $userId)
                    ->where('status', 'confirmed')
                    ->lockForUpdate()
                    ->firstOrFail();

                $reservation->update([
                    'status'                => 'approved',
                    'payment_method'        => $validated['payment_method'],
                    'transaction_reference' => strtoupper(trim($validated['transaction_reference'])),
                    'paid_at'               => now(),
                ]);

                if ($reservation->property) {
                    $today = Carbon::today();
                    $checkIn = Carbon::parse($reservation->check_in)->startOfDay();
                    $checkOut = Carbon::parse($reservation->check_out)->endOfDay();

                    if ($today->betweenIncluded($checkIn, $checkOut)) {
                        $reservation->property->update([
                            'status' => 'occupied',
                        ]);
                    }
                }
            });

            return redirect()
                ->route('guest.reservations')
                ->with('success', 'Payment recorded. Your stay is now secured.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (ModelNotFoundException $e) {
            return redirect()
                ->route('guest.reservations')
                ->with('error', 'Reservation not found or is no longer eligible for payment.');
        } catch (QueryException $e) {
            Log::error('Database error processing reservation payment.', [
                'user_id' => Auth::id(),
                'reservation_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Unable to process payment due to a database error.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error processing reservation payment.', [
                'user_id' => Auth::id(),
                'reservation_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Something went wrong while completing your payment.');
        }
    }

    public function storeReview(Request $request, $id): RedirectResponse
    {
        try {
            $userId = Auth::id();
            if (!$userId) {
                return redirect()
                    ->route('guest.login')
                    ->with('error', 'Please sign in to submit a review.');
            }

            if (!is_numeric($id) || (int) $id <= 0) {
                throw (new ModelNotFoundException())->setModel(Reservation::class, [$id]);
            }

            $reservation = Reservation::where('id', (int) $id)
                ->where('user_id', $userId)
                ->whereNotNull('paid_at')
                ->firstOrFail();

            if (now()->lte(Carbon::parse($reservation->check_out)->endOfDay())) {
                return back()->with('error', 'You can leave a review after your stay is completed.');
            }

            $validated = $request->validate([
                'rating'  => ['required', 'integer', 'min:1', 'max:5'],
                'comment' => ['required', 'string', 'min:3', 'max:500'],
            ]);

            DB::transaction(function () use ($reservation, $userId, $validated) {
                Review::updateOrCreate(
                    [
                        'reservation_id' => $reservation->id,
                        'user_id'        => $userId,
                    ],
                    [
                        'property_id' => $reservation->property_id,
                        'rating'      => (int) $validated['rating'],
                        'comment'     => trim($validated['comment']),
                    ]
                );
            });

            return back()->with('success', 'Your review has been saved.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (ModelNotFoundException $e) {
            return redirect()
                ->route('guest.reservations')
                ->with('error', 'Eligible paid reservation not found.');
        } catch (QueryException $e) {
            Log::error('Database error saving stay review.', [
                'user_id' => Auth::id(),
                'reservation_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Unable to save your review right now.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error saving stay review.', [
                'user_id' => Auth::id(),
                'reservation_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Something went wrong while submitting your review.');
        }
    }
}