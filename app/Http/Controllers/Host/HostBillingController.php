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
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class HostBillingController extends Controller
{
    public function index(Request $request): View|RedirectResponse|StreamedResponse
    {
        try {
            $userId = Auth::id();
            if (!$userId) {
                return redirect()->route('login');
            }

            $query = Reservation::with(['property', 'user'])
                ->whereHas('property', function ($q) use ($userId) {
                    $q->where('user_id', $userId);
                })
                ->whereIn('status', ['approved', 'confirmed']);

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

            $statusFilter = (string) $request->input('status', 'all');
            if (in_array($statusFilter, ['confirmed', 'approved'], true)) {
                if ($statusFilter === 'confirmed') {
                    $query->where(function ($q) {
                        $q->where('status', 'confirmed')
                            ->orWhereNotNull('paid_at');
                    });
                } else {
                    $query->where('status', 'approved')
                        ->whereNull('paid_at');
                }
            }

            $rangeFilter = (string) $request->input('date_range', '');
            if ($rangeFilter !== '') {
                $now = Carbon::now();
                switch ($rangeFilter) {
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

            if ($request->input('export') === 'csv') {
                return $this->exportCsv((clone $query)->latest()->get());
            }

            $transactions = $query->latest()->paginate(10);

            $earningsQuery = Reservation::whereHas('property', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })->where('status', 'approved');

            $now = Carbon::now();
            $prevMonth = $now->copy()->subMonth();

            $currentMonthReceivables = (float) ((clone $earningsQuery)
                ->whereBetween('created_at', [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()])
                ->sum('total_price') ?? 0);

            $lastMonthReceivables = (float) ((clone $earningsQuery)
                ->whereBetween('created_at', [$prevMonth->copy()->startOfMonth(), $prevMonth->copy()->endOfMonth()])
                ->sum('total_price') ?? 0);

            $currentMonthEarnings = (float) ((clone $earningsQuery)
                ->whereBetween('created_at', [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()])
                ->sum('host_earnings') ?? 0);

            $lastMonthEarnings = (float) ((clone $earningsQuery)
                ->whereBetween('created_at', [$prevMonth->copy()->startOfMonth(), $prevMonth->copy()->endOfMonth()])
                ->sum('host_earnings') ?? 0);

            $receivablesGrowth = $lastMonthReceivables > 0.0
                ? (($currentMonthReceivables - $lastMonthReceivables) / $lastMonthReceivables) * 100.0
                : ($currentMonthReceivables > 0.0 ? 100.0 : 0.0);

            $earningsGrowth = $lastMonthEarnings > 0.0
                ? (($currentMonthEarnings - $lastMonthEarnings) / $lastMonthEarnings) * 100.0
                : ($currentMonthEarnings > 0.0 ? 100.0 : 0.0);

            $totalReceivables = (float) ((clone $earningsQuery)->sum('total_price') ?? 0);
            $totalNetEarnings = (float) ((clone $earningsQuery)->sum('host_earnings') ?? 0);

            $cards = [
                [
                    'title'       => 'Total Receivables',
                    'value'       => $this->formatCompactCurrency($totalReceivables),
                    'growth'      => round($receivablesGrowth, 1),
                    'is_positive' => $receivablesGrowth > 0.0,
                    'is_neutral'  => $receivablesGrowth == 0.0,
                    'is_currency' => true,
                    'show_trend'  => true,
                ],
                [
                    'title'       => 'Net Host Earnings',
                    'value'       => $this->formatCompactCurrency($totalNetEarnings),
                    'growth'      => round($earningsGrowth, 1),
                    'is_positive' => $earningsGrowth > 0.0,
                    'is_neutral'  => $earningsGrowth == 0.0,
                    'is_currency' => true,
                    'show_trend'  => true,
                ],
            ];

            return view('host.pages.billing.index', compact('transactions', 'cards'));
        } catch (QueryException $e) {
            Log::error('Database error loading host billing transactions.', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return view('host.pages.billing.index', $this->getFallbackBillingData())
                ->with('error', 'Unable to load billing transactions right now due to a database error.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error loading host billing transactions.', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return view('host.pages.billing.index', $this->getFallbackBillingData())
                ->with('error', 'Something went wrong while loading your billing transactions.');
        }
    }

    public function cancelReservation(int|string $id): RedirectResponse
    {
        try {
            $userId = Auth::id();
            if (!$userId) {
                return redirect()->route('login');
            }

            $reservation = Reservation::where('id', $id)
                ->whereHas('property', function ($q) use ($userId) {
                    $q->where('user_id', $userId);
                })->firstOrFail();

            $reservation->update([
                'status' => 'cancelled',
            ]);

            return redirect()
                ->back()
                ->with('success', 'Reservation has been marked as Cancelled.');
        } catch (ModelNotFoundException $e) {
            return redirect()
                ->back()
                ->with('error', 'Reservation record was not found or is not accessible.');
        } catch (QueryException $e) {
            Log::error('Database error cancelling reservation from billing.', [
                'user_id'        => Auth::id(),
                'reservation_id' => $id,
                'error'          => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Unable to cancel reservation due to a database error.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error cancelling reservation from billing.', [
                'user_id'        => Auth::id(),
                'reservation_id' => $id,
                'error'          => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Something went wrong while cancelling the reservation.');
        }
    }

    public function completeCashPayment(int|string $id): RedirectResponse
    {
        try {
            $userId = Auth::id();
            if (!$userId) {
                return redirect()->route('login');
            }

            $reservation = Reservation::with('property')
                ->where('id', $id)
                ->whereHas('property', function ($q) use ($userId) {
                    $q->where('user_id', $userId);
                })->firstOrFail();

            $reservation->update([
                'status'                => 'approved',
                'payment_method'        => 'Cash',
                'transaction_reference' => 'CASH-' . strtoupper(Str::random(10)),
                'paid_at'               => Carbon::now(),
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

            return redirect()
                ->back()
                ->with('success', 'Cash transaction settled and reservation confirmed.');
        } catch (ModelNotFoundException $e) {
            return redirect()
                ->back()
                ->with('error', 'Reservation record was not found or is not accessible.');
        } catch (QueryException $e) {
            Log::error('Database error completing cash payment.', [
                'user_id'        => Auth::id(),
                'reservation_id' => $id,
                'error'          => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Unable to settle cash payment due to a database error.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error completing cash payment.', [
                'user_id'        => Auth::id(),
                'reservation_id' => $id,
                'error'          => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Something went wrong while settling the cash payment.');
        }
    }

    private function formatCompactCurrency(float $number): string
    {
        if ($number >= 1000000.0) {
            return number_format($number / 1000000.0, 1) . 'M';
        }
        if ($number >= 1000.0) {
            return number_format($number / 1000.0, 1) . 'K';
        }
        return number_format($number, 2);
    }

    private function exportCsv($rows): StreamedResponse
    {
        $filename = 'billing-transactions-' . Carbon::now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, ['Guest Name', 'Guest Email', 'Property', 'Net Share (PHP)', 'Settlement Status', 'Date']);

            foreach ($rows as $tx) {
                $status = !empty($tx->paid_at)
                    ? 'Paid'
                    : (in_array((string) $tx->status, ['rejected', 'cancelled'], true) ? 'Cancelled' : 'Pending');

                fputcsv($handle, [
                    $tx->user->name ?? 'Deleted Profile',
                    $tx->user->email ?? 'No email available',
                    $tx->property->title ?? 'Listing Unavailable',
                    number_format((float) ($tx->host_earnings ?? 0), 2, '.', ''),
                    $status,
                    $tx->created_at ? $tx->created_at->format('Y-m-d') : '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function getFallbackBillingData(): array
    {
        return [
            'transactions' => new LengthAwarePaginator([], 0, 10, 1),
            'cards'        => [
                [
                    'title'       => 'Total Receivables',
                    'value'       => '0.00',
                    'growth'      => 0.0,
                    'is_positive' => false,
                    'is_neutral'  => true,
                    'is_currency' => true,
                    'show_trend'  => true,
                ],
                [
                    'title'       => 'Net Host Earnings',
                    'value'       => '0.00',
                    'growth'      => 0.0,
                    'is_positive' => false,
                    'is_neutral'  => true,
                    'is_currency' => true,
                    'show_trend'  => true,
                ],
            ],
        ];
    }
}