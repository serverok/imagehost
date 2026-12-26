<?php

namespace App\Http\Middleware;

use App\Support\Installer;
use Closure;
use Illuminate\Http\Request;

class NotInstalled
{
    public function handle(Request $request, Closure $next)
    {
        abort_if(Installer::isInstalled(), 404);

        return $next($request);
    }
}
