<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Authenticate user
        $request->authenticate();

        // Regenerate session to prevent fixation
        $request->session()->regenerate();

        // ✅ Get the logged-in user
        $user = Auth::user();

        // ✅ Role-based redirect using Spatie roles
        if ($user->hasRole('customer')) {
            return redirect()->intended(route('customer.dashboard', absolute: false));
        } elseif ($user->hasAnyRole(['admin', 'manager', 'cre'])) {
            return redirect()->intended(route('dashboard', absolute: false));
        } else {
            // Default redirect if no role matches
            return redirect()->intended('/');
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
