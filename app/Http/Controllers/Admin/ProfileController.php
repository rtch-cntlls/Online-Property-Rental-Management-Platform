<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class ProfileController extends Controller
{
    public function index()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.pages.profile.index', compact('admin'));
    }

    public function update(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:admins,email,' . $admin->id],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        DB::beginTransaction();

        try {
            $admin->update($request->only('name', 'email', 'phone'));

            DB::commit();

            return back()->with('success', 'Profile updated successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Admin Profile Update Failed: ' . $e->getMessage(), [
                'admin_id' => $admin->id,
                'trace' => $e->getTraceAsString()
            ]);

            return back()->withErrors(['error' => 'An unexpected error occurred while updating your profile. Please try again.']);
        }
    }

    public function updateImage(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $request->validate([
            'profile_image' => ['required', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ]);

        DB::beginTransaction();

        try {
            $imageName = time() . '.' . $request->profile_image->extension();
            $request->profile_image->move(public_path('admins'), $imageName);

            $admin->profile_image = $imageName;
            $admin->save();

            DB::commit();

            return back()->with('success', 'Profile image updated successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Admin Profile Image Update Failed: ' . $e->getMessage(), [
                'admin_id' => $admin->id,
                'trace' => $e->getTraceAsString()
            ]);

            return back()->withErrors(['error' => 'Failed to upload profile image. Please try again.']);
        }
    }

    public function updatePassword(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'The provided current password is incorrect.']);
        }

        DB::beginTransaction();

        try {
            $admin->password = Hash::make($request->new_password);
            $admin->save();

            DB::commit();

            return back()->with('success', 'Password updated successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            
            Log::error('Admin Password Update Failed: ' . $e->getMessage(), [
                'admin_id' => $admin->id,
                'trace' => $e->getTraceAsString()
            ]);

            return back()->withErrors(['error' => 'An error occurred while updating your password. Please try again later.']);
        }
    }
}