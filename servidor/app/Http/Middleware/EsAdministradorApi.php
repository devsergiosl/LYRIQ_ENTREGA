<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EsAdministradorApi
{
    /**
     * Middleware de autorización para rutas API que requieren rol de administrador.
     *
     * A diferencia de EsAdministrador (middleware web que hace redirect a '/'),
     * aquí devolvemos respuestas JSON con el código HTTP correcto:
     *   - 401 si no hay token (usuario no autenticado)
     *   - 403 si el usuario está autenticado pero no es admin
     *
     * Se registra en Kernel.php con el alias 'admin.api' y se aplica
     * en routes/api.php sobre el grupo de rutas de escritura del catálogo.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user(); // null si el token es inválido o no se envió

        if (! $user) {
            return response()->json(['message' => 'No autenticado'], 401);
        }

        // El campo 'rol' en la tabla users puede ser 'admin' o 'usuario'
        if ($user->rol !== 'admin') {
            return response()->json(['message' => 'Solo los administradores pueden realizar esta acción'], 403);
        }

        return $next($request); // todo correcto; pasamos la petición al controller
    }
}
