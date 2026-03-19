<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        $normalizedRoles = array_map([$this, 'normalizeRole'], $roles);
        $userRole = $this->normalizeRole($user?->role);

        if (! $user || ! in_array($userRole, $normalizedRoles, true)) {
            abort(403, 'Acesso nao autorizado para este perfil.');
        }

        if (! (bool) ($user->is_active ?? true)) {
            abort(403, 'Sua conta está inativa. Contacte o administrador.');
        }

        if ($userRole === 'pharmacy') {
            $estado = strtolower((string) ($user->pharmacy?->estado ?? 'pendente'));

            if ($estado !== 'aprovada') {
                abort(403, 'Farmacia pendente de aprovacao do administrador.');
            }
        }

        return $next($request);
    }

    private function normalizeRole(?string $role): string
    {
        $value = strtolower(trim((string) $role));

        return match ($value) {
            'paciente' => 'patient',
            'farmacia' => 'pharmacy',
            'administrador' => 'admin',
            default => $value,
        };
    }
}
