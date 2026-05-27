<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Verificamos si está autenticado y si su rol coincide con el requerido
        if (Auth::check() && Auth::user()->role === $role) {
            return $next($request);
        }

        // Si no es admin, lo mandamos al dashboard normal con un mensaje
        return redirect('/dashboard')->with('error', 'No tienes permisos de administrador.');
    }
}