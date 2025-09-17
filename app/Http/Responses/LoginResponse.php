<?php

namespace App\Http\Responses;

use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $user = $request->user();

       // If IT/Admin but not approved → logout and redirect
        if (($user->role === 'it' || $user->role === 'admin') && !$user->is_approved) {
            Auth::logout();
            return redirect()->route('waiting.page')
                ->with('error', 'Your account is pending admin approval.');
        }

        // Redirect based on role
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'it') {
            return redirect()->route('it.dashboard');
        }

        // Default employee dashboard
        return redirect()->route('employee.dashboard');
    }
}
