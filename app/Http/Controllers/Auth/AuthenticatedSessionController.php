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
     * Show the login form.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle login.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        $role = strtolower($request->user()->rolename ?? '');

        $redirectRoute = match ($role) {
            'patient' => 'patient.index',
            'tandarts' => 'tandarts.index',
            'mondhygienist' => 'mondhygienist.index',
            'assistent' => 'assistent.index',
            'praktijkmanagement' => 'praktijkmanagement.index',
            default => 'welcome',
        };

        return redirect()->route($redirectRoute);
    }

    /**
     * Log the user out.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('welcome');
    }
}
