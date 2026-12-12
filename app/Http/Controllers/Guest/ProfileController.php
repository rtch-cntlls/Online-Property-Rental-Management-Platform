<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class ProfileController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return redirect()
                    ->route('guest.login')
                    ->with('error', 'Please sign in to update your profile.');
            }

            $normalizedEmail = Str::lower(trim((string) $request->input('email', '')));
            $request->merge(['email' => $normalizedEmail]);

            $validated = $request->validate([
                'name'  => ['required', 'string', 'min:2', 'max:255'],
                'email' => [
                    'required',
                    'string',
                    'email:rfc',
                    'max:255',
                    Rule::unique('users', 'email')->ignore($user->id),
                ],
            ]);

            $cleanName = trim($validated['name']);
            $emailChanged = $user->email !== $validated['email'];

            DB::transaction(function () use ($user, $cleanName, $validated, $emailChanged) {
                $attributes = [
                    'name'  => $cleanName,
                    'email' => $validated['email'],
                ];

                if ($emailChanged && $user->isFillable('email_verified_at')) {
                    $attributes['email_verified_at'] = null;
                }

                $user->update($attributes);
            });

            return back()->with('success', 'Profile updated successfully.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (QueryException $e) {
            Log::error('Database error updating user profile.', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Unable to update your profile due to a database issue.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error updating user profile.', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Something went wrong while updating your profile.');
        }
    }
}