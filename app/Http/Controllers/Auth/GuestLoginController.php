<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class GuestLoginController extends Controller
{
    private const MAX_ATTEMPTS = 5;
    private const DECAY_SECONDS = 60;

    public function index(): View
    {
        return view('guest.auth.login');
    }

    private function throttleKey(Request $request): string
    {
        $email = Str::lower(trim((string) $request->input('email', '')));

        return 'guest-login|' . sha1($email . '|' . $request->ip());
    }

    public function login(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'email'    => ['required', 'string', 'email:rfc', 'max:255'],
                'password' => ['required', 'string'],
                'remember' => ['nullable', 'boolean'],
            ]);

            $throttleKey = $this->throttleKey($request);

            if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS)) {
                $seconds = RateLimiter::availableIn($throttleKey);

                Log::warning('Guest login rate limit triggered.', [
                    'ip' => $request->ip(),
                    'email_domain' => Str::after($validated['email'], '@'),
                    'retry_after' => $seconds,
                ]);

                throw ValidationException::withMessages([
                    'email' => "Too many login attempts. Please try again in {$seconds} seconds.",
                ]);
            }

            $credentials = [
                'email'    => Str::lower(trim($validated['email'])),
                'password' => $validated['password'],
            ];

            $remember = $request->boolean('remember');

            if (!Auth::guard('web')->attempt($credentials, $remember)) {
                RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

                return back()
                    ->withInput($request->only('email', 'remember'))
                    ->withErrors([
                        'email' => 'The provided credentials do not match our records.',
                    ]);
            }

            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            return redirect()
                ->intended(route('guest.landing'))
                ->with('success', 'Logged in successfully.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (QueryException $e) {
            Log::error('Database error during guest login.', [
                'ip' => $request->ip(),
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput($request->only('email', 'remember'))
                ->with('error', 'Unable to sign in right now. Please try again shortly.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error during guest login.', [
                'ip' => $request->ip(),
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput($request->only('email', 'remember'))
                ->with('error', 'Something went wrong while signing in. Please try again.');
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        try {
            Auth::guard('web')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('guest.landing')
                ->with('success', 'Logged out successfully.');
        } catch (Throwable $e) {
            Log::error('Error during guest logout.', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('guest.landing')
                ->with('success', 'Logged out successfully.');
        }
    }
}