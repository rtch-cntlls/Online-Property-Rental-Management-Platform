<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\File;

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
            'site_name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'default_timezone' => 'required|string|max:100',
            'default_currency' => 'required|string|max:10',
            'enable_email_notifications' => 'nullable|boolean',
            'enable_sms_notifications' => 'nullable|boolean',
            'maintenance_mode' => 'nullable|boolean',
            'maintenance_message' => 'nullable|string',
            'site_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'favicon' => 'nullable|image|mimes:png,ico|max:1024',
        ]);

        if ($request->hasFile('site_logo')) {
            $logo = $request->file('site_logo');
            $logoName = time() . '_' . $logo->getClientOriginalName();
            $logo->move(public_path('settings'), $logoName);
            $data['site_logo'] = $logoName;
        }

        if ($request->hasFile('favicon')) {
            $favicon = $request->file('favicon');
            $faviconName = time() . '_' . $favicon->getClientOriginalName();
            $favicon->move(public_path('settings'), $faviconName);
            $data['favicon'] = $faviconName;
        }

        $data['enable_email_notifications'] = $request->has('enable_email_notifications');
        $data['enable_sms_notifications'] = $request->has('enable_sms_notifications');
        $data['maintenance_mode'] = $request->has('maintenance_mode');

        $settings = SiteSetting::first();

        if (!$settings) {
            SiteSetting::create($data);
        } else {
            $settings->update($data);
        }

        return redirect()->back()->with('success', 'Site settings updated successfully!');
    }
    }
