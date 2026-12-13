<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class UserController extends Controller
{
    private const ALLOWED_ROLES = ['user', 'host'];
    private const ALLOWED_SORTS = [
        'newest',
        'oldest',
        'name_asc',
        'name_desc',
        'verified_first',
    ];
    private const PER_PAGE = 10;
    private const MAX_PDF_ROWS = 500;

    public function index(Request $request): View|RedirectResponse
    {
        try {
            [$search, $role, $sort] = $this->normalizeFilters($request);
            $query = $this->buildFilteredUsersQuery($search, $role, $sort);

            $users = $query
                ->paginate(self::PER_PAGE)
                ->withQueryString();

            return view('admin.pages.users.index', [
                'users' => $users,
                'activeRole' => $role,
                'activeSort' => $sort,
                'searchQuery' => $search,
            ]);
        } catch (QueryException $e) {
            Log::error('Database error loading users directory in admin.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return view('admin.pages.users.index', [
                'users' => new LengthAwarePaginator([], 0, self::PER_PAGE),
                'activeRole' => null,
                'activeSort' => 'newest',
                'searchQuery' => '',
            ])->with('error', 'Unable to load user directory records right now. Please try again shortly.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error loading users directory in admin.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.dashboard')
                ->with('error', 'Something went wrong while loading the users directory.');
        }
    }

    public function exportCsv(Request $request): StreamedResponse|RedirectResponse
    {
        try {
            [$search, $role, $sort] = $this->normalizeFilters($request);
            $query = $this->buildFilteredUsersQuery($search, $role, $sort);

            $filename = 'users-directory-' . now()->format('Y-m-d-His') . '.csv';

            Log::info('Admin exported users directory to CSV.', [
                'admin_id' => Auth::guard('admin')->id(),
                'role' => $role,
                'sort' => $sort,
                'has_search' => $search !== '',
            ]);

            return response()->streamDownload(function () use ($query): void {
                $handle = fopen('php://output', 'w');
                if ($handle === false) {
                    return;
                }

                // UTF-8 BOM so Excel opens non-ASCII characters cleanly
                fwrite($handle, "\xEF\xBB\xBF");

                fputcsv($handle, [
                    'ID',
                    'Name',
                    'Email',
                    'Role',
                    'Verification Status',
                    'Authentication',
                    'Joined Date',
                ]);

                $query->select([
                    'id',
                    'name',
                    'email',
                    'role',
                    'is_verified',
                    'google_id',
                    'created_at',
                ])->chunkById(200, function ($users) use ($handle): void {
                    foreach ($users as $user) {
                        fputcsv($handle, [
                            $user->id,
                            $this->neutralizeCsvValue((string) $user->name),
                            $this->neutralizeCsvValue((string) $user->email),
                            $this->neutralizeCsvValue($user->role === 'host' ? 'Host Account' : 'Standard User'),
                            $user->is_verified ? 'Verified' : 'Unverified',
                            !empty($user->google_id) ? 'Google OAuth' : 'Email & Password',
                            optional($user->created_at)->format('Y-m-d H:i:s') ?? '',
                        ]);
                    }
                }, 'id');

                fclose($handle);
            }, $filename, [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Cache-Control' => 'no-store, no-cache',
            ]);
        } catch (QueryException $e) {
            Log::error('Database error exporting users CSV in admin.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.users.index', $request->only(['search', 'role', 'sort']))
                ->with('error', 'Unable to export CSV due to a database error.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error exporting users CSV in admin.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.users.index', $request->only(['search', 'role', 'sort']))
                ->with('error', 'Something went wrong while generating the CSV export.');
        }
    }

    public function exportPdf(Request $request): Response|RedirectResponse
    {
        try {
            [$search, $role, $sort] = $this->normalizeFilters($request);
            $query = $this->buildFilteredUsersQuery($search, $role, $sort);

            $totalMatched = (clone $query)->count();
            $users = (clone $query)
                ->select([
                    'id',
                    'name',
                    'email',
                    'role',
                    'is_verified',
                    'google_id',
                    'created_at',
                ])
                ->limit(self::MAX_PDF_ROWS)
                ->get();

            $filename = 'users-directory-' . now()->format('Y-m-d-His') . '.pdf';

            Log::info('Admin exported users directory to PDF.', [
                'admin_id' => Auth::guard('admin')->id(),
                'role' => $role,
                'sort' => $sort,
                'exported_rows' => $users->count(),
                'total_matched' => $totalMatched,
            ]);

            $pdf = Pdf::loadView('admin.pages.users.exports.pdf', [
                'users' => $users,
                'activeRole' => $role,
                'activeSort' => $sort,
                'searchQuery' => $search,
                'totalMatched' => $totalMatched,
                'maxRows' => self::MAX_PDF_ROWS,
                'generatedAt' => now(),
            ])->setPaper('a4', 'landscape');

            return $pdf->download($filename);
        } catch (QueryException $e) {
            Log::error('Database error exporting users PDF in admin.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.users.index', $request->only(['search', 'role', 'sort']))
                ->with('error', 'Unable to export PDF due to a database error.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error exporting users PDF in admin.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.users.index', $request->only(['search', 'role', 'sort']))
                ->with('error', 'Something went wrong while generating the PDF export.');
        }
    }

    /**
     * @return array{0: string, 1: ?string, 2: string}
     */
    private function normalizeFilters(Request $request): array
    {
        $search = trim((string) $request->query('search', ''));
        $role = $request->query('role');
        $sort = $request->query('sort', 'newest');

        if (!in_array($role, self::ALLOWED_ROLES, true)) {
            $role = null;
        }

        if (!in_array($sort, self::ALLOWED_SORTS, true)) {
            $sort = 'newest';
        }

        return [$search, $role, $sort];
    }

    private function buildFilteredUsersQuery(string $search, ?string $role, string $sort): Builder
    {
        $query = User::query()->with('hostProfile');

        if ($search !== '') {
            $escapedSearch = addcslashes($search, '%_\\');
            $query->where(function ($q) use ($escapedSearch, $search) {
                $q->where('name', 'like', "%{$escapedSearch}%")
                  ->orWhere('email', 'like', "%{$escapedSearch}%");

                if (ctype_digit($search)) {
                    $q->orWhere('id', (int) $search);
                }
            });
        }

        if ($role !== null) {
            $query->where('role', $role);
        }

        $this->applySort($query, $sort);

        return $query;
    }

    private function applySort(Builder $query, string $sort): void
    {
        match ($sort) {
            'oldest'         => $query->orderBy('created_at', 'asc')->orderBy('id', 'asc'),
            'name_asc'       => $query->orderBy('name', 'asc')->orderBy('id', 'asc'),
            'name_desc'      => $query->orderBy('name', 'desc')->orderBy('id', 'desc'),
            'verified_first' => $query->orderByDesc('is_verified')->orderByDesc('created_at'),
            default          => $query->latest('created_at')->orderByDesc('id'),
        };
    }

    private function neutralizeCsvValue(string $value): string
    {
        $trimmed = ltrim($value);
        if ($trimmed !== '' && in_array($trimmed[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }

        return $value;
    }
}