<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Exception;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::first();
        return view('admin.pages.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'site_logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
            'favicon' => ['nullable', 'image', 'mimes:png,ico', 'max:1024'],
        ]);

        DB::beginTransaction();

        try {
            $settings = SiteSetting::first();

            if ($request->hasFile('site_logo')) {
                $logo = $request->file('site_logo');
                $logoName = time() . '_' . uniqid() . '.' . $logo->getClientOriginalExtension();
                
                $destinationPath = public_path('settings');
                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0755, true);
                }

                if ($settings && $settings->site_logo && File::exists($destinationPath . '/' . $settings->site_logo)) {
                    File::delete($destinationPath . '/' . $settings->site_logo);
                }

                $logo->move($destinationPath, $logoName);
                $data['site_logo'] = $logoName;
            }

            if ($request->hasFile('favicon')) {
                $favicon = $request->file('favicon');
                $faviconName = time() . '_' . uniqid() . '.' . $favicon->getClientOriginalExtension();
                
                $destinationPath = public_path('settings');
                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0755, true);
                }

                if ($settings && $settings->favicon && File::exists($destinationPath . '/' . $settings->favicon)) {
                    File::delete($destinationPath . '/' . $settings->favicon);
                }

                $favicon->move($destinationPath, $faviconName);
                $data['favicon'] = $faviconName;
            }

            if (!$settings) {
                SiteSetting::create($data);
            } else {
                $settings->update($data);
            }

            DB::commit();

            return redirect()->back()->with('success', 'Site settings updated successfully!');

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Site Settings Update Failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()->withErrors(['error' => 'An unexpected error occurred while updating site settings. Please try again later.']);
        }
    }
}