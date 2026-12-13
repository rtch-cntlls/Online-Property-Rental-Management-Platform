<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class AdminLoginController extends Controller
{
    private const MAX_ATTEMPTS = 5;
    private const DECAY_SECONDS = 90;

    public function index(): View
    {
        return view('admin.auth.login');
    }

    private function throttleKey(Request $request): string
    {
        $email = Str::lower(trim((string) $request->input('email', '')));

        return 'admin-login|' . sha1($email . '|' . $request->ip());
    }

    public function login(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'email'    => ['required', 'string', 'email:rfc', 'max:255'],
                'password' => ['required', 'string'],
            ]);

            $throttleKey = $this->throttleKey($request);

            if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS)) {
                $seconds = RateLimiter::availableIn($throttleKey);

                Log::warning('Admin login rate limit triggered.', [
                    'ip' => $request->ip(),
                    'email_domain' => Str::after($validated['email'], '@'),
                    'retry_after' => $seconds,
                ]);

                throw ValidationException::withMessages([
                    'email' => "Too many sign-in attempts. Please try again in {$seconds} seconds.",
                ]);
            }

            $normalizedEmail = Str::lower(trim($validated['email']));
            $admin = Admin::where('email', $normalizedEmail)->first();

            if (!$admin || !Hash::check($validated['password'], $admin->password)) {
                RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

                Log::warning('Failed admin login attempt.', [
                    'ip' => $request->ip(),
                    'email_domain' => Str::after($normalizedEmail, '@'),
                ]);

                return back()
                    ->withInput($request->only('email'))
                    ->with('error', 'Invalid credentials.');
            }

            // Optional: block inactive/suspended admin accounts if your schema uses these columns
            if (isset($admin->is_active) && !$admin->is_active) {
                RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

                Log::warning('Inactive admin account attempted login.', [
                    'admin_id' => $admin->id,
                    'ip' => $request->ip(),
                ]);

                return back()
                    ->withInput($request->only('email'))
                    ->with('error', 'This administrator account is inactive.');
            }

            if (isset($admin->status) && in_array(Str::lower((string) $admin->status), ['inactive', 'suspended', 'disabled'], true)) {
                RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

                Log::warning('Suspended admin account attempted login.', [
                    'admin_id' => $admin->id,
                    'ip' => $request->ip(),
                ]);

                return back()
                    ->withInput($request->only('email'))
                    ->with('error', 'This administrator account is restricted.');
            }

            RateLimiter::clear($throttleKey);

            Auth::guard('admin')->login($admin);
            $request->session()->regenerate();

            Log::info('Admin signed in successfully.', [
                'admin_id' => $admin->id,
                'ip' => $request->ip(),
            ]);

            return redirect()
                ->intended(route('admin.dashboard'))
                ->with('success', 'Welcome back to the Admin Console.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (QueryException $e) {
            Log::error('Database error during admin login.', [
                'ip' => $request->ip(),
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Unable to verify administrator credentials right now.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error during admin login.', [
                'ip' => $request->ip(),
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Something went wrong while signing in. Please try again.');
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        try {
            $adminId = Auth::guard('admin')->id();

            Auth::guard('admin')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            Log::info('Admin signed out.', [
                'admin_id' => $adminId,
                'ip' => $request->ip(),
            ]);

            return redirect()
                ->route('admin.login')
                ->with('success', 'You have been signed out.');
        } catch (Throwable $e) {
            Log::error('Error during admin logout.', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
            ]);

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('admin.login')
                ->with('success', 'You have been signed out.');
        }
    }
}