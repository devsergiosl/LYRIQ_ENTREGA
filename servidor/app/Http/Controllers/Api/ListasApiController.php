<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ListaReproduccion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ListasApiController extends Controller
{
    /**
     * Devuelve todas las listas del usuario autenticado, con sus canciones y artistas.
     * La carga eager ('canciones.artista') evita el problema N+1 en el template.
     */
    public function misListas(Request $request)
    {
        return ListaReproduccion::with('canciones.artista')
            ->where('usuario_id', $request->user()->id)
            ->get();
    }

    /**
     * Lista pública: devuelve las últimas 20 listas marcadas como "público".
     * No requiere autenticación; accesible desde la home para visitantes.
     */
    public function publicas()
    {
        return ListaReproduccion::with('canciones.artista')
            ->where('privacidad', 'público')
            ->orderBy('created_at', 'desc') // las más recientes primero
            ->limit(20)
            ->get();
    }

    /**
     * Detalle de una lista. Las listas privadas solo puede verlas su dueño.
     * optional($request->user()) permite que usuarios no autenticados accedan
     * a listas públicas sin que la petición falle por intentar leer ->id de null.
     */
    public function show(ListaReproduccion $lista, Request $request)
    {
        // auth('sanctum')->user() resolves the Bearer token even on public routes
        // where the auth:sanctum middleware is not applied
        $userId = optional(auth('sanctum')->user())->id;
        if ($lista->privacidad === 'privado' && $lista->usuario_id !== $userId) {
            return response()->json(['message' => 'No autorizado'], 403);
        }
        // Cargamos también genero de cada canción para mostrar más info en el detalle
        return $lista->load('canciones.artista', 'canciones.genero');
    }

    /**
     * Crea una nueva lista para el usuario autenticado.
     * El usuario_id se toma del token, no del body, para evitar que un usuario
     * pueda crear listas a nombre de otro.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre_lista' => 'required|string|max:255',
            'privacidad'   => 'required|in:público,privado', // solo estos dos valores permitidos
        ]);

        $lista = ListaReproduccion::create([
            'nombre_lista' => $data['nombre_lista'],
            'privacidad'   => $data['privacidad'],
            'usuario_id'   => $request->user()->id, // siempre del token, nunca del body
        ]);

        return response()->json($lista, 201);
    }

    /**
     * Actualiza nombre o privacidad de la lista.
     * Verifica que el usuario autenticado sea el dueño antes de permitir el cambio.
     */
    public function update(Request $request, ListaReproduccion $lista)
    {
        if ($lista->usuario_id !== $request->user()->id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }
        $data = $request->validate([
            'nombre_lista' => 'sometimes|required|string|max:255', // 'sometimes': no es obligatorio enviarlo
            'privacidad'   => 'sometimes|required|in:público,privado',
        ]);
        $lista->update($data);
        return response()->json($lista);
    }

    /**
     * Elimina la lista completa. Solo el dueño puede hacerlo.
     * Las canciones asociadas no se borran (solo se desvincula la tabla pivote cancion_lista).
     */
    public function destroy(Request $request, ListaReproduccion $lista)
    {
        if ($lista->usuario_id !== $request->user()->id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }
        $lista->delete();
        return response()->json(['message' => 'Lista eliminada']);
    }

    /**
     * Añade una canción a la lista usando syncWithoutDetaching para evitar duplicados.
     * A diferencia de attach(), syncWithoutDetaching no lanza excepción si la relación ya existe.
     */
    public function agregarCancion(Request $request, ListaReproduccion $lista)
    {
        if ($lista->usuario_id !== $request->user()->id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }
        $data = $request->validate([
            'cancion_id' => 'required|exists:canciones,id', // exists valida que la canción existe en BD
        ]);
        $lista->canciones()->syncWithoutDetaching([$data['cancion_id']]);
        return response()->json($lista->load('canciones.artista'));
    }

    /**
     * Quita una canción de la lista (detach en la tabla pivote cancion_lista).
     * No elimina la canción de la BD; solo desvincula la relación.
     */
    public function quitarCancion(Request $request, ListaReproduccion $lista, $cancionId)
    {
        if ($lista->usuario_id !== $request->user()->id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }
        $lista->canciones()->detach($cancionId);
        return response()->json(['message' => 'Canción eliminada de la lista']);
    }
}
