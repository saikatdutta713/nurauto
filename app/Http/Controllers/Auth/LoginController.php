<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle a login request.
     */
    public function login(Request $request)
    {
        // Validate user input
        $credentials = $request->validate([
            'username' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Attempt login
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            // ✅ Redirect based on role
            if ($user->hasRole('customer')) {
                return redirect()->route('customer.dashboard')->with('success', 'Welcome to your dashboard!');
            } elseif ($user->hasRole('admin')) {
                return redirect()->route('dashboard')->with('success', 'Welcome Admin!');
            } elseif ($user->hasRole('manager')) {
                return redirect()->route('dashboard')->with('success', 'Welcome Manager!');
            } elseif ($user->hasRole('cre')) {
                return redirect()->route('dashboard')->with('success', 'Welcome CRE!');
            } elseif ($user->hasRole('salesman')) {
                return redirect()->route('dashboard')->with('success', 'Welcome Salesman!');
            }

            // Default fallback (if no role matched)
            return redirect()->route('dashboard')->with('success', 'Welcome!');
        }

        // If login fails
        return back()->withErrors([
            'email' => 'Invalid credentials provided.',
        ])->onlyInput('email');
    }

    /**
     * Handle logout request.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'You have been logged out successfully.');
    }
}
