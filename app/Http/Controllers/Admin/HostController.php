<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Property;
use App\Models\HostProfile;
use Illuminate\Support\Facades\Mail;
use App\Mail\HostApprovedMail;
use Carbon\Carbon;

class HostController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $search = $request->query('search');

        $hosts = User::with(['hostProfile'])
            ->withCount('properties')
            ->whereHas('hostProfile', function ($query) use ($status) {
                if ($status && in_array($status, ['pending', 'approved', 'rejected'])) {
                    $query->where('status', $status);
                }
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $now = Carbon::now();
        $startOfCurrentMonth = $now->copy()->startOfMonth();
        $startOfLastMonth    = $now->copy()->subMonth()->startOfMonth();
        $endOfLastMonth      = $now->copy()->subMonth()->endOfMonth();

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
                'title'        => 'Approved',
                'value'        => number_format($approvedTotal),
                'icon'         => 'bi-person-check-fill',
                'icon_class'   => 'app-icon-success',
                'growth'       => abs($approvedGrowth),
                'growth_class' => $approvedGrowth > 0 ? 'app-growth-up' : ($approvedGrowth < 0 ? 'app-growth-down' : 'app-growth-neutral'),
                'growth_icon'  => $approvedGrowth > 0 ? 'bi-arrow-up-short' : ($approvedGrowth < 0 ? 'bi-arrow-down-short' : 'bi-dash'),
            ],
            [
                'title'        => 'Pending',
                'value'        => number_format($pendingTotal),
                'icon'         => 'bi-hourglass-split',
                'icon_class'   => 'app-icon-warning',
                'growth'       => abs($pendingGrowth),
                'growth_class' => $pendingGrowth < 0 ? 'app-growth-up' : ($pendingGrowth > 0 ? 'app-growth-down' : 'app-growth-neutral'),
                'growth_icon'  => $pendingGrowth > 0 ? 'bi-arrow-up-short' : ($pendingGrowth < 0 ? 'bi-arrow-down-short' : 'bi-dash'),
            ],
            [
                'title'        => 'Rejected',
                'value'        => number_format($rejectedTotal),
                'icon'         => 'bi-person-x-fill',
                'icon_class'   => 'app-icon-danger',
                'growth'       => abs($rejectedGrowth),
                'growth_class' => $rejectedGrowth < 0 ? 'app-growth-up' : ($rejectedGrowth > 0 ? 'app-growth-down' : 'app-growth-neutral'),
                'growth_icon'  => $rejectedGrowth > 0 ? 'bi-arrow-up-short' : ($rejectedGrowth < 0 ? 'bi-arrow-down-short' : 'bi-dash'),
            ],
        ];

        return view('admin.pages.hosts.index', compact('hosts', 'status', 'search', 'cards'));
    }

    private function calculateGrowthRate($current, $previous)
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }

    public function show($id)
    {
        $host = User::with('hostProfile')
            ->withCount('properties')
            ->findOrFail($id);

        $properties = Property::where('user_id', $host->id)
            ->latest()
            ->paginate(5);

        return view('admin.pages.hosts.show', compact('host', 'properties'));
    }

    public function approve($id)
    {
        $host = User::findOrFail($id);

        $host->hostProfile->update([
            'status' => 'approved'
        ]);

        $host->update([
            'role' => 'host',
            'is_verified' => true,
        ]);

        Mail::to($host->email)->send(new HostApprovedMail($host));

        return redirect()->back()->with('success', 'Host approved and email sent successfully.');
    }   

    public function reject($id)
    {
        $host = User::findOrFail($id);

        $host->hostProfile->update([
            'status' => 'rejected'
        ]);

        if ($host->role === 'host') {
            $host->update([
                'role' => 'user'
            ]);
        }

        return redirect()->back()->with('error', 'Host request rejected.');
    }   
}