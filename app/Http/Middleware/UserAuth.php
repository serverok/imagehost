<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Only for logged in users whose account is active.
 */
class UserAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::guest()) {
            return $request->ajax() ? response('Unauthorized', 401) : redirect()->guest('login');
        }

        if (Auth::user()->status != 'active') {
            Auth::logout();
            return redirect('login')->with('flash_error', 'Your account is not active.');
        }

        return $next($request);
    }
}
