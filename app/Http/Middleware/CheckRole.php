<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Verifica si el usuario es administrador
        if ($request->user() && $request->user()->role !== 'admin') {
            return response()->json(['error' => 'Acceso denegado. Se requiere rol de Admin.'], 403);
        }
        return $next($request);
    }
}
