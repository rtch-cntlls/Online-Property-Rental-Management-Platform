<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class GuestRegisterController extends Controller
{
    private const MAX_ATTEMPTS = 5;
    private const DECAY_SECONDS = 120;

    public function index(): View
    {
        return view('guest.auth.signup');
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $throttleKey = 'guest-register|' . sha1($request->ip());

            if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS)) {
                $seconds = RateLimiter::availableIn($throttleKey);

                Log::warning('Guest registration rate limit triggered.', [
                    'ip' => $request->ip(),
                    'retry_after' => $seconds,
                ]);

                throw ValidationException::withMessages([
                    'email' => "Too many registration attempts. Please try again in {$seconds} seconds.",
                ]);
            }

            $normalizedEmail = Str::lower(trim((string) $request->input('email', '')));
            $request->merge(['email' => $normalizedEmail]);

            $validated = $request->validate([
                'name'     => ['required', 'string', 'min:2', 'max:255'],
                'email'    => ['required', 'string', 'email:rfc', 'max:255', 'unique:users,email'],
                'password' => ['required', 'string', 'confirmed', Password::min(8)->mixedCase()->numbers()],
            ]);

            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

            DB::transaction(function () use ($validated) {
                $user = new User();
                $user->name     = trim($validated['name']);
                $user->email    = $validated['email'];
                $user->password = Hash::make($validated['password']);
                $user->role     = 'user';
                $user->save();
            });

            RateLimiter::clear($throttleKey);

            return redirect()
                ->route('guest.login')
                ->with('success', 'Account created successfully! Please sign in.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (QueryException $e) {
            Log::error('Database error during guest registration.', [
                'ip' => $request->ip(),
                'error' => $e->getMessage(),
            ]);

            return back()
                ->with('error', 'Unable to create your account right now. Please try again shortly.')
                ->withInput($request->except('password', 'password_confirmation'));
        } catch (Throwable $e) {
            Log::critical('Unexpected error during guest registration.', [
                'ip' => $request->ip(),
                'error' => $e->getMessage(),
            ]);

            return back()
                ->with('error', 'Something went wrong. Please try again.')
                ->withInput($request->except('password', 'password_confirmation'));
        }
    }
}