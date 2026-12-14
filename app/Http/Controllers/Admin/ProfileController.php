<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class ProfileController extends Controller
{
    public function index(): View|RedirectResponse
    {
        try {
            $admin = Auth::guard('admin')->user();
            if (!$admin) {
                return redirect()->route('admin.login');
            }

            return view('admin.pages.profile.index', compact('admin'));
        } catch (Throwable $e) {
            Log::critical('Unexpected error loading admin profile settings.', [
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.dashboard')
                ->with('error', 'Unable to load profile settings right now.');
        }
    }

    public function update(Request $request): RedirectResponse
    {
        try {
            /** @var Admin|null $admin */
            $admin = Auth::guard('admin')->user();
            if (!$admin) {
                return redirect()->route('admin.login');
            }

            $validated = $request->validate([
                'name'  => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', 'unique:admins,email,' . $admin->id],
                'phone' => ['nullable', 'string', 'max:20'],
            ]);

            $payload = [
                'name'  => trim($validated['name']),
                'email' => strtolower(trim($validated['email'])),
                'phone' => isset($validated['phone']) && trim($validated['phone']) !== ''
                    ? trim($validated['phone'])
                    : null,
            ];

            DB::transaction(function () use ($admin, $payload): void {
                Admin::whereKey($admin->id)->lockForUpdate()->firstOrFail();
                $admin->update($payload);
            });

            Log::info('Admin updated profile details.', [
                'admin_id' => $admin->id,
            ]);

            return back()->with('success', 'Profile details updated successfully.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (QueryException $e) {
            Log::error('Database error updating admin profile.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Unable to update profile details due to a database error.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error updating admin profile.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Something went wrong while updating your profile.');
        }
    }

    public function updateImage(Request $request): RedirectResponse
    {
        try {
            /** @var Admin|null $admin */
            $admin = Auth::guard('admin')->user();
            if (!$admin) {
                return redirect()->route('admin.login');
            }

            $request->validate([
                'profile_image' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            ]);

            $directory = public_path('admins');
            if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
                throw new \RuntimeException('Failed to create admin avatar directory.');
            }

            $extension = strtolower($request->file('profile_image')->getClientOriginalExtension() ?: $request->file('profile_image')->extension());
            $imageName = 'admin-' . $admin->id . '-' . time() . '.' . $extension;
            $request->file('profile_image')->move($directory, $imageName);

            $previousImage = $admin->profile_image;

            DB::transaction(function () use ($admin, $imageName): void {
                Admin::whereKey($admin->id)->lockForUpdate()->firstOrFail();
                $admin->update([
                    'profile_image' => $imageName,
                ]);
            });

            if (!empty($previousImage) && !str_contains($previousImage, '/') && !str_contains($previousImage, '\\')) {
                $oldFilePath = $directory . DIRECTORY_SEPARATOR . $previousImage;
                if (is_file($oldFilePath)) {
                    @unlink($oldFilePath);
                }
            }

            Log::info('Admin updated profile image.', [
                'admin_id' => $admin->id,
            ]);

            return back()->with('success', 'Profile photo updated successfully.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (QueryException $e) {
            Log::error('Database error updating admin profile image.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Unable to save profile photo due to a database error.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error updating admin profile image.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Something went wrong while uploading your profile photo.');
        }
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        try {
            /** @var Admin|null $admin */
            $admin = Auth::guard('admin')->user();
            if (!$admin) {
                return redirect()->route('admin.login');
            }

            $validated = $request->validate([
                'current_password' => ['required', 'string'],
                'new_password'     => ['required', 'string', 'min:8', 'confirmed'],
            ]);

            if (!Hash::check($validated['current_password'], $admin->password)) {
                return back()
                    ->withErrors(['current_password' => 'Your current password is incorrect.'])
                    ->withInput($request->except(['current_password', 'new_password', 'new_password_confirmation']));
            }

            $hashedPassword = Hash::make($validated['new_password']);

            DB::transaction(function () use ($admin, $hashedPassword): void {
                Admin::whereKey($admin->id)->lockForUpdate()->firstOrFail();
                $admin->update([
                    'password' => $hashedPassword,
                ]);
            });

            Log::info('Admin changed password.', [
                'admin_id' => $admin->id,
            ]);

            return back()->with('success', 'Password updated successfully.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (QueryException $e) {
            Log::error('Database error updating admin password.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Unable to update password due to a database error.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error updating admin password.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Something went wrong while updating your password.');
        }
    }
}