<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Se o usuário não tiver a role necessária, retorna erro 403 (Acesso Proibido)
        if ($request->user()->role !== $role) {
            abort(403, 'ACESSO NÃO AUTORIZADO.');
        }

        return $next($request);
    }
}