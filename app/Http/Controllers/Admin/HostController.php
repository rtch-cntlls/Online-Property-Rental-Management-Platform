<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\HostApprovedMail;
use App\Models\HostProfile;
use App\Models\Property;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class HostController extends Controller
{
    private const ALLOWED_STATUSES = ['pending', 'approved', 'rejected'];

    public function index(Request $request): View|RedirectResponse
    {
        try {
            $status = $request->query('status');
            $search = trim((string) $request->query('search', ''));

            if (!in_array($status, self::ALLOWED_STATUSES, true)) {
                $status = null;
            }

            $hosts = User::with(['hostProfile'])
                ->withCount('properties')
                ->whereHas('hostProfile', function ($query) use ($status) {
                    if ($status !== null) {
                        $query->where('status', $status);
                    }
                })
                ->when($search !== '', function ($query) use ($search) {
                    $escaped = addcslashes($search, '%_\\');
                    $query->where(function ($q) use ($escaped) {
                        $q->where('name', 'like', "%{$escaped}%")
                          ->orWhere('email', 'like', "%{$escaped}%");
                    });
                })
                ->latest()
                ->paginate(10)
                ->withQueryString();

            $now = Carbon::now();
            $startOfCurrentMonth = $now->copy()->startOfMonth();
            $startOfLastMonth = $now->copy()->subMonth()->startOfMonth();
            $endOfLastMonth = $now->copy()->subMonth()->endOfMonth();

            $approvedTotal = HostProfile::where('status', 'approved')->count();
            $approvedCurrent = HostProfile::where('status', 'approved')
                ->where('updated_at', '>=', $startOfCurrentMonth)
                ->count();
            $approvedLast = HostProfile::where('status', 'approved')
                ->whereBetween('updated_at', [$startOfLastMonth, $endOfLastMonth])
                ->count();
            $approvedGrowth = $this->calculateGrowthRate($approvedCurrent, $approvedLast);

            $pendingTotal = HostProfile::where('status', 'pending')->count();
            $pendingCurrent = HostProfile::where('status', 'pending')
                ->where('created_at', '>=', $startOfCurrentMonth)
                ->count();
            $pendingLast = HostProfile::where('status', 'pending')
                ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
                ->count();
            $pendingGrowth = $this->calculateGrowthRate($pendingCurrent, $pendingLast);

            $rejectedTotal = HostProfile::where('status', 'rejected')->count();
            $rejectedCurrent = HostProfile::where('status', 'rejected')
                ->where('updated_at', '>=', $startOfCurrentMonth)
                ->count();
            $rejectedLast = HostProfile::where('status', 'rejected')
                ->whereBetween('updated_at', [$startOfLastMonth, $endOfLastMonth])
                ->count();
            $rejectedGrowth = $this->calculateGrowthRate($rejectedCurrent, $rejectedLast);

            $cards = [
                [
                    'title'        => 'Approved Hosts',
                    'value'        => number_format($approvedTotal),
                    'icon'         => 'bi-person-check',
                    'trend'        => abs($approvedGrowth) . '% vs last mo',
                    'trend_is_up'  => $approvedGrowth >= 0,
                    'subtext'      => "{$approvedCurrent} verified this month",
                ],
                [
                    'title'        => 'Pending Review',
                    'value'        => number_format($pendingTotal),
                    'icon'         => 'bi-hourglass-split',
                    'trend'        => abs($pendingGrowth) . '% vs last mo',
                    'trend_is_up'  => $pendingGrowth <= 0,
                    'subtext'      => "{$pendingCurrent} new applications this month",
                ],
                [
                    'title'        => 'Rejected',
                    'value'        => number_format($rejectedTotal),
                    'icon'         => 'bi-person-x',
                    'trend'        => abs($rejectedGrowth) . '% vs last mo',
                    'trend_is_up'  => $rejectedGrowth <= 0,
                    'subtext'      => "{$rejectedCurrent} declined this month",
                ],
            ];

            return view('admin.pages.hosts.index', compact('hosts', 'status', 'search', 'cards'));
        } catch (QueryException $e) {
            Log::error('Database error loading hosts directory in admin.', [
                'error' => $e->getMessage(),
            ]);

            return view('admin.pages.hosts.index', [
                'hosts' => new LengthAwarePaginator([], 0, 10),
                'status' => null,
                'search' => '',
                'cards' => [],
            ])->with('error', 'Unable to load host records right now. Please try again shortly.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error loading hosts directory in admin.', [
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.dashboard')
                ->with('error', 'Something went wrong while loading the hosts list.');
        }
    }

    private function calculateGrowthRate(int|float $current, int|float $previous): float
    {
        if ($previous == 0) {
            return $current > 0 ? 100.0 : 0.0;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }

    public function show($id): View|RedirectResponse
    {
        try {
            if (!is_numeric($id) || (int) $id <= 0) {
                throw (new ModelNotFoundException())->setModel(User::class, [$id]);
            }

            $host = User::with('hostProfile')
                ->withCount('properties')
                ->findOrFail((int) $id);

            $properties = Property::where('user_id', $host->id)
                ->latest()
                ->paginate(5);

            return view('admin.pages.hosts.show', compact('host', 'properties'));
        } catch (ModelNotFoundException $e) {
            return redirect()
                ->route('admin.hosts.index')
                ->with('error', 'Host account could not be found.');
        } catch (QueryException $e) {
            Log::error('Database error loading host details in admin.', [
                'host_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.hosts.index')
                ->with('error', 'Unable to load host details right now.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error loading host details in admin.', [
                'host_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.hosts.index')
                ->with('error', 'Something went wrong while opening host details.');
        }
    }

    public function approve($id): RedirectResponse
    {
        try {
            if (!is_numeric($id) || (int) $id <= 0) {
                throw (new ModelNotFoundException())->setModel(User::class, [$id]);
            }

            $host = DB::transaction(function () use ($id) {
                $user = User::with('hostProfile')
                    ->lockForUpdate()
                    ->findOrFail((int) $id);

                if (!$user->hostProfile) {
                    throw new \RuntimeException('MISSING_HOST_PROFILE');
                }

                $user->hostProfile->update([
                    'status' => 'approved',
                ]);

                $user->update([
                    'role' => 'host',
                    'is_verified' => true,
                ]);

                return $user;
            });

            try {
                Mail::to($host->email)->send(new HostApprovedMail($host));
            } catch (Throwable $mailError) {
                Log::warning('Host approved, but approval email failed to send.', [
                    'host_id' => $host->id,
                    'error' => $mailError->getMessage(),
                ]);

                return redirect()
                    ->back()
                    ->with('success', 'Host approved successfully (email notification could not be sent).');
            }

            return redirect()
                ->back()
                ->with('success', 'Host approved and notification email sent.');
        } catch (ModelNotFoundException $e) {
            return redirect()
                ->back()
                ->with('error', 'Host account not found.');
        } catch (\RuntimeException $e) {
            if ($e->getMessage() === 'MISSING_HOST_PROFILE') {
                return redirect()
                    ->back()
                    ->with('error', 'This user has no host verification profile to approve.');
            }

            Log::error('Runtime error approving host.', [
                'host_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Unable to approve host request right now.');
        } catch (QueryException $e) {
            Log::error('Database error approving host.', [
                'host_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'A database error occurred while approving the host.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error approving host.', [
                'host_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Something went wrong while approving the host.');
        }
    }

    public function reject($id): RedirectResponse
    {
        try {
            if (!is_numeric($id) || (int) $id <= 0) {
                throw (new ModelNotFoundException())->setModel(User::class, [$id]);
            }

            DB::transaction(function () use ($id) {
                $user = User::with('hostProfile')
                    ->lockForUpdate()
                    ->findOrFail((int) $id);

                if (!$user->hostProfile) {
                    throw new \RuntimeException('MISSING_HOST_PROFILE');
                }

                $user->hostProfile->update([
                    'status' => 'rejected',
                ]);

                if ($user->role === 'host') {
                    $user->update([
                        'role' => 'user',
                    ]);
                }
            });

            return redirect()
                ->back()
                ->with('error', 'Host request rejected.');
        } catch (ModelNotFoundException $e) {
            return redirect()
                ->back()
                ->with('error', 'Host account not found.');
        } catch (\RuntimeException $e) {
            if ($e->getMessage() === 'MISSING_HOST_PROFILE') {
                return redirect()
                    ->back()
                    ->with('error', 'This user has no host verification profile to reject.');
            }

            Log::error('Runtime error rejecting host.', [
                'host_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Unable to reject host request right now.');
        } catch (QueryException $e) {
            Log::error('Database error rejecting host.', [
                'host_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'A database error occurred while rejecting the host request.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error rejecting host.', [
                'host_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Something went wrong while rejecting the host request.');
        }
    }
}