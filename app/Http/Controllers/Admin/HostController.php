<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\HostApprovedMail;
use App\Models\HostProfile;
use App\Models\Property;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class HostController extends Controller
{
    private const ALLOWED_STATUSES = ['pending', 'approved', 'rejected'];
    private const ALLOWED_SORTS = [
        'newest',
        'oldest',
        'name_asc',
        'name_desc',
        'most_properties',
    ];
    private const PER_PAGE = 10;
    private const MAX_PDF_ROWS = 500;

    public function index(Request $request): View|RedirectResponse
    {
        try {
            [$status, $search, $sort] = $this->normalizeHostFilters($request);
            $query = $this->buildFilteredHostsQuery($status, $search, $sort);

            $hosts = $query
                ->paginate(self::PER_PAGE)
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
                    'title'       => 'Approved Hosts',
                    'value'       => number_format($approvedTotal),
                    'trend'       => abs($approvedGrowth) . '% vs last mo',
                    'trend_is_up' => $approvedGrowth >= 0,
                    'subtext'     => "{$approvedCurrent} verified this month",
                ],
                [
                    'title'       => 'Pending Review',
                    'value'       => number_format($pendingTotal),
                    'trend'       => abs($pendingGrowth) . '% vs last mo',
                    'trend_is_up' => $pendingGrowth <= 0,
                    'subtext'     => "{$pendingCurrent} new this month",
                ],
                [
                    'title'       => 'Rejected',
                    'value'       => number_format($rejectedTotal),
                    'trend'       => abs($rejectedGrowth) . '% vs last mo',
                    'trend_is_up' => $rejectedGrowth <= 0,
                    'subtext'     => "{$rejectedCurrent} declined this month",
                ],
            ];

            return view('admin.pages.hosts.index', compact('hosts', 'status', 'search', 'sort', 'cards'));
        } catch (QueryException $e) {
            Log::error('Database error loading hosts directory in admin.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return view('admin.pages.hosts.index', [
                'hosts' => new LengthAwarePaginator([], 0, self::PER_PAGE),
                'status' => null,
                'search' => '',
                'sort' => 'newest',
                'cards' => [],
            ])->with('error', 'Unable to load host records right now. Please try again shortly.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error loading hosts directory in admin.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.dashboard')
                ->with('error', 'Something went wrong while loading the hosts list.');
        }
    }

    public function exportCsv(Request $request): StreamedResponse|RedirectResponse
    {
        try {
            [$status, $search, $sort] = $this->normalizeHostFilters($request);
            $query = $this->buildFilteredHostsQuery($status, $search, $sort);
            $filename = 'hosts-directory-' . now()->format('Y-m-d-His') . '.csv';

            Log::info('Admin exported hosts directory to CSV.', [
                'admin_id' => Auth::guard('admin')->id(),
                'status' => $status,
                'sort' => $sort,
                'has_search' => $search !== '',
            ]);

            return response()->streamDownload(function () use ($query): void {
                $handle = fopen('php://output', 'w');
                if ($handle === false) {
                    return;
                }

                fwrite($handle, "\xEF\xBB\xBF");

                fputcsv($handle, [
                    'Host ID',
                    'Name',
                    'Email',
                    'Phone',
                    'Application Status',
                    'Properties Count',
                    'Applied Date',
                ]);

                $query->chunkById(200, function ($hosts) use ($handle): void {
                    foreach ($hosts as $host) {
                        $profile = $host->hostProfile;
                        $displayName = $profile->full_name ?? $host->name ?? '';

                        fputcsv($handle, [
                            $host->id,
                            $this->neutralizeCsvValue((string) $displayName),
                            $this->neutralizeCsvValue((string) $host->email),
                            $this->neutralizeCsvValue((string) ($profile->phone ?? '')),
                            ucfirst((string) ($profile->status ?? 'pending')),
                            (int) ($host->properties_count ?? 0),
                            optional($host->created_at)->format('Y-m-d H:i:s') ?? '',
                        ]);
                    }
                }, 'users.id', 'id');

                fclose($handle);
            }, $filename, [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Cache-Control' => 'no-store, no-cache',
            ]);
        } catch (QueryException $e) {
            Log::error('Database error exporting hosts CSV in admin.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.hosts.index', $request->only(['search', 'status', 'sort']))
                ->with('error', 'Unable to export host CSV due to a database error.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error exporting hosts CSV in admin.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.hosts.index', $request->only(['search', 'status', 'sort']))
                ->with('error', 'Something went wrong while generating the host CSV export.');
        }
    }

    public function exportPdf(Request $request): Response|RedirectResponse
    {
        try {
            [$status, $search, $sort] = $this->normalizeHostFilters($request);
            $query = $this->buildFilteredHostsQuery($status, $search, $sort);

            $totalMatched = (clone $query)->count();
            $hosts = (clone $query)
                ->limit(self::MAX_PDF_ROWS)
                ->get();

            $filename = 'hosts-directory-' . now()->format('Y-m-d-His') . '.pdf';

            Log::info('Admin exported hosts directory to PDF.', [
                'admin_id' => Auth::guard('admin')->id(),
                'status' => $status,
                'sort' => $sort,
                'exported_rows' => $hosts->count(),
                'total_matched' => $totalMatched,
            ]);

            $pdf = Pdf::loadView('admin.pages.hosts.exports.pdf', [
                'hosts' => $hosts,
                'status' => $status,
                'search' => $search,
                'sort' => $sort,
                'totalMatched' => $totalMatched,
                'maxRows' => self::MAX_PDF_ROWS,
                'generatedAt' => now(),
            ])->setPaper('a4', 'landscape');

            return $pdf->download($filename);
        } catch (QueryException $e) {
            Log::error('Database error exporting hosts PDF in admin.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.hosts.index', $request->only(['search', 'status', 'sort']))
                ->with('error', 'Unable to export host PDF due to a database error.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error exporting hosts PDF in admin.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.hosts.index', $request->only(['search', 'status', 'sort']))
                ->with('error', 'Something went wrong while generating the host PDF export.');
        }
    }

    /**
     * @return array{0: ?string, 1: string, 2: string}
     */
    private function normalizeHostFilters(Request $request): array
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('search', ''));
        $sort = $request->query('sort', 'newest');

        if (!in_array($status, self::ALLOWED_STATUSES, true)) {
            $status = null;
        }

        if (!in_array($sort, self::ALLOWED_SORTS, true)) {
            $sort = 'newest';
        }

        return [$status, $search, $sort];
    }

    private function buildFilteredHostsQuery(?string $status, string $search, string $sort): Builder
    {
        $query = User::with(['hostProfile'])
            ->withCount('properties')
            ->whereHas('hostProfile', function ($q) use ($status) {
                if ($status !== null) {
                    $q->where('status', $status);
                }
            })
            ->when($search !== '', function ($q) use ($search) {
                $escaped = addcslashes($search, '%_\\');
                $q->where(function ($sub) use ($escaped, $search) {
                    $sub->where('name', 'like', "%{$escaped}%")
                        ->orWhere('email', 'like', "%{$escaped}%");

                    if (ctype_digit($search)) {
                        $sub->orWhere('id', (int) $search);
                    }
                });
            });

        $this->applySort($query, $sort);

        return $query;
    }

    private function applySort(Builder $query, string $sort): void
    {
        match ($sort) {
            'oldest'          => $query->orderBy('created_at', 'asc')->orderBy('id', 'asc'),
            'name_asc'        => $query->orderBy('name', 'asc')->orderBy('id', 'asc'),
            'name_desc'       => $query->orderBy('name', 'desc')->orderBy('id', 'desc'),
            'most_properties' => $query->orderByDesc('properties_count')->orderByDesc('created_at'),
            default           => $query->latest('created_at')->orderByDesc('id'),
        };
    }

    private function calculateGrowthRate(int|float $current, int|float $previous): float
    {
        if ($previous == 0) {
            return $current > 0 ? 100.0 : 0.0;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }

    private function neutralizeCsvValue(string $value): string
    {
        $trimmed = ltrim($value);
        if ($trimmed !== '' && in_array($trimmed[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }

        return $value;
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