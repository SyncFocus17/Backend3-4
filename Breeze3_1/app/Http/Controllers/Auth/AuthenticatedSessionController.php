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
        $request->authenticate();

        $request->session()->regenerate();

        // Redirect gebaseerd op gebruikersrol
        $role = strtolower($request->user()->rolename);
        
        return match($role) {
            'tandarts' => redirect()->intended(route('tandarts.index', absolute: false)),
            'mondhygienist' => redirect()->intended(route('mondhygienist.index', absolute: false)),
            'assistent' => redirect()->intended(route('assistent.index', absolute: false)),
            'praktijkmanagement' => redirect()->intended(route('praktijkmanagement.index', absolute: false)),
            'patiënt' => redirect()->intended(route('patient.index', absolute: false)),
            default => redirect()->intended(route('dashboard', absolute: false)),
        };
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
