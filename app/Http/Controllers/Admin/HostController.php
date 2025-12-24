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

    public function pending()
    {
        $hosts = User::withCount('properties')
            ->whereHas('hostProfile', function ($query) {
                $query->where('status', 'pending');
            })->get();

        return view('admin.pages.hosts.pending', compact('hosts'));
    }

    public function approved()
    {
        $hosts = User::withCount('properties')
            ->whereHas('hostProfile', function ($query) {
                $query->where('status', 'approved');
            })->get();

        return view('admin.pages.hosts.approved', compact('hosts'));
    }

    public function rejected()
    {
        $hosts = User::withCount('properties')
            ->whereHas('hostProfile', function ($query) {
                $query->where('status', 'rejected');
            })->get();

        return view('admin.pages.hosts.rejected', compact('hosts'));
    }

    public function show($id)
    {
        $host = User::with('hostProfile')
                    ->withCount('properties')
                    ->with('properties')
                    ->findOrFail($id);
    
        return view('admin.pages.hosts.show', compact('host'));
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
