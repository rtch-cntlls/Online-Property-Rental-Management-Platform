<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use App\Models\HostProfile;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class PayoutSetupController extends Controller
{
    public function index(): View|RedirectResponse
    {
        try {
            $userId = Auth::id();
            if (!$userId) {
                return redirect()->route('login');
            }

            $profile = HostProfile::firstOrCreate(
                ['user_id' => $userId],
                ['payout_method' => 'gcash']
            );

            return view('host.pages.payment.index', compact('profile'));
        } catch (QueryException $e) {
            Log::error('Database error loading payout settings.', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return redirect()->back()->with('error', 'Unable to load payout settings due to a database error.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error loading payout settings.', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return redirect()->back()->with('error', 'Something went wrong while loading payout settings.');
        }
    }

    public function update(Request $request): RedirectResponse
    {
        try {
            $userId = Auth::id();
            if (!$userId) {
                return redirect()->route('login');
            }

            $profile = HostProfile::firstOrCreate(
                ['user_id' => $userId],
                ['payout_method' => 'gcash']
            );

            $validated = $request->validate([
                'payout_method'   => 'required|in:gcash,maya',
                'gcash_number'    => 'required_if:payout_method,gcash|nullable|string|max:20',
                'maya_number'     => 'required_if:payout_method,maya|nullable|string|max:20',
                'payout_qr_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ], [
                'payout_method.required'    => 'Please select a default payout channel.',
                'payout_method.in'          => 'Invalid payout channel selected.',
                'gcash_number.required_if'  => 'Please enter your GCash mobile number.',
                'maya_number.required_if'   => 'Please enter your Maya mobile number.',
                'payout_qr_image.image'     => 'The uploaded QR file must be a valid image.',
                'payout_qr_image.mimes'     => 'QR code must be a JPG, JPEG, or PNG file.',
                'payout_qr_image.max'       => 'The image size should not exceed 2MB.',
            ]);

            $method = $validated['payout_method'];
            $profile->payout_method = $method;

            if ($method === 'gcash') {
                $profile->gcash_number = trim((string) ($validated['gcash_number'] ?? ''));
            } elseif ($method === 'maya') {
                $profile->maya_number = trim((string) ($validated['maya_number'] ?? ''));
            }

            if ($request->hasFile('payout_qr_image')) {
                $qrDir = public_path('qrcodes');
                if (!File::isDirectory($qrDir)) {
                    File::makeDirectory($qrDir, 0755, true);
                }

                if (!empty($profile->payout_qr_image)) {
                    $oldPath = public_path($profile->payout_qr_image);
                    if (File::exists($oldPath)) {
                        File::delete($oldPath);
                    }
                }

                $file = $request->file('payout_qr_image');
                $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
                $fileName = time() . '_' . uniqid('', true) . '.' . $ext;
                $file->move($qrDir, $fileName);

                $profile->payout_qr_image = 'qrcodes/' . $fileName;
            }

            $profile->save();

            return redirect()
                ->route('payout.index')
                ->with('success', 'Your payout configuration settings have been updated successfully.');
        } catch (ValidationException $e) {
            return redirect()
                ->back()
                ->withErrors($e->validator)
                ->withInput();
        } catch (QueryException $e) {
            Log::error('Database error updating payout settings.', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Unable to save payout settings due to a database error.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error updating payout settings.', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Something went wrong while updating payout settings.');
        }
    }
}