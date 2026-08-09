<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Property;
use Illuminate\Support\Facades\Mail;
use App\Mail\HostApprovedMail;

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

        return view('admin.pages.hosts.index', compact('hosts', 'status', 'search'));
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