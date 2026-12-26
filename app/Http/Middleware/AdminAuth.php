<?php

namespace App\Http\Middleware;

use App\Http\Controllers\Admin\AuthController;
use Closure;
use Illuminate\Http\Request;

class AdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (! AuthController::isLoggedIn()) {
            return redirect('admin');
        }

        if ($request->session()->has('ADMIN_MUST_CHANGE_PASSWORD') && ! $request->is('admin/change-password', 'admin/logout')) {
            return redirect('admin/change-password')
                ->with('flash_error', 'You are using the default password. Please change it to continue.');
        }

        return $next($request);
    }
}
