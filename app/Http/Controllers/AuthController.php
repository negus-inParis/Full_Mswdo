<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * AuthController
 *
 * Handles user authentication: login form display, credential validation,
 * session management, and logout. Login/logout events are recorded to the
 * activity_logs table for the User Management activity tracker.
 *
 * Security notes:
 *   - Only users with is_active=true can log in (enforced in Auth::attempt).
 *   - Session is regenerated on login to prevent session fixation.
 *   - Session is invalidated and CSRF token regenerated on logout.
 */
class AuthController extends Controller
{
    /**
     * Show the login page, or redirect to dashboard if already authenticated.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Validate credentials and log the user in.
     *
     * On success: regenerates session, logs the login event, redirects to dashboard.
     * On failure: redirects back with error message, preserving the email input.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Only allow active users to authenticate
        if (Auth::attempt(array_merge($credentials, ['is_active' => true]))) {
            $request->session()->regenerate();

            // Record login event (performed AFTER session is established
            // so auth()->id() is available for the ActivityLog)
            ActivityLog::log('login', null, 'User logged in');

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('email');
    }

    /**
     * Log the user out and destroy the session.
     *
     * The logout event is recorded BEFORE the session is destroyed,
     * because auth()->id() is needed by ActivityLog::log().
     */
    public function logout(Request $request)
    {
        if (Auth::check()) {
            ActivityLog::log('logout', null, 'User logged out');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
