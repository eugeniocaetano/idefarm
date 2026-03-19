<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForcePasswordChangeMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user || ! (bool) ($user->must_change_password ?? false)) {
            return $next($request);
        }

        if ($request->routeIs('password.force') || $request->routeIs('password.force.update') || $request->routeIs('logout')) {
            return $next($request);
        }

        return redirect()->route('password.force');
    }
}

