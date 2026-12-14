<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class SettingsController extends Controller
{
    public function index(): View|RedirectResponse
    {
        try {
            $settings = SiteSetting::first();

            return view('admin.pages.settings.index', compact('settings'));
        } catch (QueryException $e) {
            Log::error('Database error loading site settings in admin.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return view('admin.pages.settings.index', [
                'settings' => null,
            ])->with('error', 'Unable to load site settings right now.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error loading site settings in admin.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.dashboard')
                ->with('error', 'Something went wrong while opening site settings.');
        }
    }

    public function update(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'site_name' => ['required', 'string', 'max:255'],
                'site_logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:2048'],
                'favicon'   => ['nullable', 'image', 'mimes:png,ico', 'max:1024'],
            ]);

            $payload = [
                'site_name' => trim($validated['site_name']),
            ];

            $destinationPath = public_path('settings');
            $previousLogo = null;
            $previousFavicon = null;

            $existing = SiteSetting::first();
            if ($existing) {
                $previousLogo = $existing->site_logo;
                $previousFavicon = $existing->favicon;
            }

            if ($request->hasFile('site_logo')) {
                $logo = $request->file('site_logo');
                $extension = strtolower($logo->getClientOriginalExtension() ?: $logo->extension());
                $logoName = 'logo-' . time() . '-' . uniqid() . '.' . $extension;

                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0755, true);
                }

                $logo->move($destinationPath, $logoName);
                $payload['site_logo'] = $logoName;
            }

            if ($request->hasFile('favicon')) {
                $favicon = $request->file('favicon');
                $extension = strtolower($favicon->getClientOriginalExtension() ?: $favicon->extension());
                $faviconName = 'favicon-' . time() . '-' . uniqid() . '.' . $extension;

                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0755, true);
                }

                $favicon->move($destinationPath, $faviconName);
                $payload['favicon'] = $faviconName;
            }

            DB::transaction(function () use ($payload): void {
                $settings = SiteSetting::lockForUpdate()->first();

                if (!$settings) {
                    SiteSetting::create($payload);
                } else {
                    $settings->update($payload);
                }
            });

            if (isset($payload['site_logo']) && !empty($previousLogo) && !str_contains($previousLogo, '/') && !str_contains($previousLogo, '\\')) {
                $oldLogoPath = $destinationPath . DIRECTORY_SEPARATOR . $previousLogo;
                if (File::exists($oldLogoPath)) {
                    File::delete($oldLogoPath);
                }
            }

            if (isset($payload['favicon']) && !empty($previousFavicon) && !str_contains($previousFavicon, '/') && !str_contains($previousFavicon, '\\')) {
                $oldFaviconPath = $destinationPath . DIRECTORY_SEPARATOR . $previousFavicon;
                if (File::exists($oldFaviconPath)) {
                    File::delete($oldFaviconPath);
                }
            }

            Log::info('Admin updated site settings.', [
                'admin_id' => Auth::guard('admin')->id(),
                'logo_updated' => isset($payload['site_logo']),
                'favicon_updated' => isset($payload['favicon']),
            ]);

            return redirect()
                ->back()
                ->with('success', 'Site settings updated successfully.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (QueryException $e) {
            Log::error('Database error updating site settings in admin.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Unable to update site settings due to a database error.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error updating site settings in admin.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Something went wrong while updating site settings.');
        }
    }
}