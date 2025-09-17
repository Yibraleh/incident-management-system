<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckApproved
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (in_array($user->role, ['it', 'admin'])) {
            if (!$user->is_approved) {
                return redirect()->route('waiting.page'); // not yet approved
            }
        }

        if ($user->role === 'blocked') { 
            return redirect()->route('blocked.page'); // rejected users
        }

        return $next($request);
    }
}
