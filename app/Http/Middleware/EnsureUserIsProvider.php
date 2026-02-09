<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserIsProvider
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || !auth()->user()->isProvider()) {
            abort(403, 'Unauthorized. Provider access required.');
        }

        return $next($request);
    }
}
