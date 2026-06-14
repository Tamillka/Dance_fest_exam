<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user() || !$request->user()->isAdmin()) {
            return redirect()
            ->route('events.index')
            ->with('error', 'Jums nav piekļuves administrēšanas panelim.');
        }

        return $next($request);
    }
}