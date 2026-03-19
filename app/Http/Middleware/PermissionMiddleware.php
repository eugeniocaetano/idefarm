<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();
        if (! $user) {
            abort(403, 'Acesso não autorizado.');
        }

        if (! method_exists($user, 'hasPermission') || ! $user->hasPermission($permission)) {
            abort(403, 'Você não possui permissão para esta ação.');
        }

        return $next($request);
    }
}
