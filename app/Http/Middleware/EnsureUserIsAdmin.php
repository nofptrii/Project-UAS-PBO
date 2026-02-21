<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // jika belum login atau bukan admin → tolak
        if (!auth()->check() || !auth()->user()->is_admin) {
            abort(403, 'Access denied.');
        }

        return $next($request);
    }
}
