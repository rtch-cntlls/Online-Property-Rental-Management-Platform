<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\HostProfile;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Throwable;

class GuestAccountController extends Controller
{
    public function showUpgradeForm(): View|RedirectResponse
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return redirect()
                    ->route('guest.login')
                    ->with('error', 'Please sign in to access host verification.');
            }

            $hostProfile = $user->hostProfile;
            $hasPendingRequest = $hostProfile && $hostProfile->status === 'pending';

            return view('guest.pages.account.upgrade-to-host', [
                'hasPendingRequest' => $hasPendingRequest,
                'hostProfile' => $hostProfile,
            ]);
        } catch (QueryException $e) {
            Log::error('Database error loading host upgrade form.', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return view('guest.pages.account.upgrade-to-host', [
                'hasPendingRequest' => false,
                'hostProfile' => null,
            ])->with('error', 'Unable to verify your host application status right now.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error loading host upgrade form.', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('guest.landing')
                ->with('error', 'Something went wrong while opening the host upgrade page.');
        }
    }

    public function submitUpgradeRequest(Request $request): RedirectResponse
    {
        $movedFilePath = null;

        try {
            $user = Auth::user();

            if (!$user) {
                return redirect()
                    ->route('guest.login')
                    ->with('error', 'Please sign in before submitting a host application.');
            }

            $validated = $request->validate([
                'full_name'    => ['required', 'string', 'min:2', 'max:255'],
                'phone'        => ['required', 'string', 'max:20'],
                'full_address' => ['required', 'string', 'min:5', 'max:500'],
                'birthday'     => ['required', 'date', 'before_or_equal:-18 years'],
                'nationality'  => ['nullable', 'string', 'max:100'],
                'id_type'      => ['required', 'string', 'in:national_id,passport,driver_license,umid'],
                'id_number'    => ['required', 'string', 'max:100'],
                'id_document'  => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
                'host_bio'     => ['nullable', 'string', 'max:1000'],
                'agreement'    => ['required', 'accepted'],
            ]);

            $existingProfile = HostProfile::where('user_id', $user->id)->first();
            if ($existingProfile && $existingProfile->status === 'pending') {
                return redirect()
                    ->route('guest.upgrade.form')
                    ->with('info', 'You already have a host verification request under review.');
            }

            $idPath = null;
            if ($request->hasFile('id_document')) {
                $file = $request->file('id_document');

                if (!$file->isValid()) {
                    throw ValidationException::withMessages([
                        'id_document' => 'The uploaded ID document is invalid or corrupted.',
                    ]);
                }

                $uploadDir = public_path('id_documents');
                if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
                    throw new FileException('Unable to create ID document storage directory.');
                }

                $extension = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'bin');
                $filename = time() . '_' . Str::random(12) . '_id.' . $extension;
                $file->move($uploadDir, $filename);

                $idPath = 'id_documents/' . $filename;
                $movedFilePath = $uploadDir . DIRECTORY_SEPARATOR . $filename;
            }

            DB::transaction(function () use ($user, $existingProfile, $validated, $idPath) {
                $attributes = [
                    'full_name'   => trim($validated['full_name']),
                    'phone'       => trim($validated['phone']),
                    'address'     => trim($validated['full_address']),
                    'birthday'    => $validated['birthday'],
                    'nationality' => isset($validated['nationality']) ? trim($validated['nationality']) : null,
                    'id_type'     => $validated['id_type'],
                    'id_number'   => trim($validated['id_number']),
                    'id_document' => $idPath,
                    'host_bio'    => isset($validated['host_bio']) ? trim($validated['host_bio']) : null,
                    'status'      => 'pending',
                ];

                if ($existingProfile) {
                    $existingProfile->update($attributes);
                } else {
                    HostProfile::create(array_merge($attributes, [
                        'user_id' => $user->id,
                    ]));
                }
            });

            return redirect()
                ->route('guest.upgrade.form')
                ->with('success', 'Your request has been submitted. Please wait for admin approval.');
        } catch (ValidationException $e) {
            $this->cleanupFile($movedFilePath);
            throw $e;
        } catch (FileException $e) {
            $this->cleanupFile($movedFilePath);
            Log::error('ID document upload failed during host upgrade.', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput($request->except('id_document'))
                ->with('error', 'Failed to upload your ID document. Please try again with a valid file.');
        } catch (QueryException $e) {
            $this->cleanupFile($movedFilePath);
            Log::error('Database error saving host upgrade request.', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput($request->except('id_document'))
                ->with('error', 'Unable to save your host application right now. Please try again shortly.');
        } catch (Throwable $e) {
            $this->cleanupFile($movedFilePath);
            Log::critical('Unexpected error during host upgrade request.', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput($request->except('id_document'))
                ->with('error', 'Something went wrong while submitting your request. Please try again.');
        }
    }

    private function cleanupFile(?string $fullPath): void
    {
        if ($fullPath && is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}