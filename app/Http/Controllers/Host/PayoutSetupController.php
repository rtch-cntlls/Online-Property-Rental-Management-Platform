<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\HostProfile;

class PayoutSetupController extends Controller
{
    public function index()
    {
        $profile = HostProfile::where('user_id', Auth::id())->firstOrFail();
        return view('host.pages.payment.index', compact('profile'));
    }

    public function update(Request $request)
    {
        $profile = HostProfile::where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'payout_method' => 'required|in:gcash,maya',
            'gcash_number'  => 'required_if:payout_method,gcash|nullable|string|max:20',
            'maya_number'   => 'required_if:payout_method,maya|nullable|string|max:20',
            'payout_qr_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'payout_qr_image.max' => 'The image size should not exceed 2MB.',
        ]);

        $profile->payout_method = $request->payout_method;
        $profile->gcash_number  = $request->payout_method === 'gcash' ? $request->gcash_number : $profile->gcash_number;
        $profile->maya_number   = $request->payout_method === 'maya' ? $request->maya_number : $profile->maya_number;

        if ($request->hasFile('payout_qr_image')) {
            if ($profile->payout_qr_image) {
                $oldImagePath = public_path($profile->payout_qr_image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $file = $request->file('payout_qr_image');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('qrcodes'), $fileName);

            $profile->payout_qr_image = 'qrcodes/' . $fileName;
        }

        $profile->save();

        return redirect()->back()->with('success', 'Your payout configuration settings have been updated successfully.');
    }
}