<?php

namespace App\Http\Middleware;

use App\Models\StoreSetting;
use Closure;
use Illuminate\Http\Request;

class EnsureStoreIsOpen
{
    public function handle(Request $request, Closure $next)
    {
        $s = StoreSetting::first();

        if (!$s) return $next($request);

        $now = now();
        $inClosedRange =
            $s->closed_from && $s->closed_until &&
            $now->between($s->closed_from, $s->closed_until);

        if (!$s->is_open || $inClosedRange) {
            abort(403, $s->closed_message ?? 'Toko sedang tutup.');
        }

        return $next($request);
    }
}