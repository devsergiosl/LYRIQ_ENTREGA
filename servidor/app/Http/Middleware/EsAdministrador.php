<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EsAdministrador
{
    /**
     * Middleware de autorización para rutas WEB que requieren rol de administrador.
     *
     * A diferencia de EsAdministradorApi (que devuelve JSON 401/403),
     * aquí hacemos redirect con un mensaje de error en sesión, porque
     * las rutas web esperan una respuesta HTML.
     *
     * Se registra en Kernel.php con el alias 'esAdmin' y se usa en routes/web.php.
     */
    public function handle(Request $request, Closure $next)
    {
        if (! Auth::check() || Auth::user()->rol !== 'admin') {
            return redirect('/')->with('error', 'No tienes permisos para acceder a esta página.');
        }

        return $next($request);
    }
}
