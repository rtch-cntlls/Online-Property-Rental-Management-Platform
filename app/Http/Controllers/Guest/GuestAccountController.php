<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\HostProfile;

class GuestAccountController extends Controller
{
    public function showUpgradeForm()
    {
        $user = auth()->user();
        $hasPendingRequest = $user->hostProfile && $user->hostProfile->status === 'pending';

        return view('guest.pages.account.upgrade-to-host', compact('hasPendingRequest'));
    }

    public function submitUpgradeRequest(Request $request)
    {
        $request->validate([
            'full_name'        => 'required|string|max:255',
            'phone'            => 'required|string|max:20',
            'full_address'     => 'required|string|max:500',

            'birthday'         => 'nullable|date',
            'nationality'      => 'nullable|string|max:100',

            'id_type'          => 'required|string|max:100',
            'id_number'        => 'required|string|max:100',
            'id_document'      => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'host_bio'         => 'nullable|string|max:1000',
            'agreement'        => 'required|accepted',
        ]);

        $user = Auth::user();

        $idPath = null;
        if ($request->hasFile('id_document')) {
            $file = $request->file('id_document');
            $filename = time() . '_id_' . $file->getClientOriginalName();
            $file->move(public_path('id_documents'), $filename);
            $idPath = 'id_documents/' . $filename;
        }

        HostProfile::create([
            'user_id'          => $user->id,
            'full_name'        => $request->full_name,
            'phone'            => $request->phone,
            'address'          => $request->full_address,
            'birthday'         => $request->birthday,
            'nationality'      => $request->nationality,

            'id_type'          => $request->id_type,
            'id_number'        => $request->id_number,
            'id_document'      => $idPath,

            'host_bio'         => $request->host_bio,

            'status'           => 'pending',
        ]);

        return redirect()
            ->route('guest.upgrade.form')
            ->with('success', 'Your request has been submitted. Please wait for admin approval.');
    }
}
