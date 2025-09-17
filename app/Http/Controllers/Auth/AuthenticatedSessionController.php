<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\PendingUser;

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

    $user = $request->user();

    // Check if user is pending approval (optional: you can also add 'is_approved' column in users table)
    if ($user->role === 'admin' || $user->role === 'it') {
        $pending = \App\Models\PendingUser::where('email', $user->email)->exists();

        if ($pending) {
            Auth::logout(); // prevent login
            return redirect()->route('waiting.page')
                             ->with('error', 'Your account is pending admin approval.');
        }
    }

    // Redirect based on role after approval
    return match ($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'it' => redirect()->route('it.dashboard'),
        default => redirect()->route('employee.dashboard'),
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
