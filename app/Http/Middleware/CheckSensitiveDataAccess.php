<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSensitiveDataAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Verificar si el usuario está autenticado
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Verificar si el usuario puede acceder a información sensible
        if (!$user->canAccessSensitiveData()) {
            // Si no puede acceder, redirigir con mensaje de error
            return redirect()->back()->with('error', 'No tienes permisos para acceder a esta información.');
        }

        return $next($request);
    }
}