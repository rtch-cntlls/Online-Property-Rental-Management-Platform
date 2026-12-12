<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class GuestSettingsController extends Controller
{
    public function index(): View|RedirectResponse
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return redirect()
                    ->route('guest.login')
                    ->with('error', 'Please sign in to access your account settings.');
            }

            $hostProfile = null;
            try {
                $hostProfile = $user->hostProfile;
            } catch (Throwable $e) {
                Log::warning('Unable to load hostProfile relation on settings page.', [
                    'user_id' => $user->id,
                    'error' => $e->getMessage(),
                ]);
            }

            return view('guest.pages.settings.index', [
                'user' => $user,
                'hostProfile' => $hostProfile,
                'robots' => 'noindex, nofollow',
            ]);
        } catch (QueryException $e) {
            Log::error('Database error loading guest settings.', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('guest.landing')
                ->with('error', 'Unable to load account settings right now. Please try again shortly.');
        } catch (Throwable $e) {
            Log::critical('Unexpected error loading guest settings.', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('guest.landing')
                ->with('error', 'Something went wrong while opening account settings.');
        }
    }
}