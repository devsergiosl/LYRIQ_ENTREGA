<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Artistas;
use Illuminate\Http\Request;

class ArtistasApiController extends Controller
{
    /**
     * Lista completa de artistas con su género musical.
     * Sin paginación: el catálogo de artistas se espera manejable en una sola carga.
     */
    public function index()
    {
        return Artistas::with('genero')->get();
    }

    /**
     * Detalle de un artista. Route Model Binding resuelve el modelo por id automáticamente.
     */
    public function show(Artistas $artista)
    {
        return $artista->load('genero');
    }

    /**
     * Crea un nuevo artista. Solo admins (middleware admin.api en routes/api.php).
     * Los campos numéricos son nullable para no forzar al admin a conocer todos los datos.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre'         => 'required|string|max:255',
            'nacionalidad'   => 'nullable|string|max:100',
            'genero_id'      => 'required|exists:generos,id', // debe existir en la tabla generos
            'discografica'   => 'nullable|string|max:255',
            'numero_albumes' => 'nullable|integer|min:0',
            'seguidores'     => 'nullable|integer|min:0',
            'anos_activo'    => 'nullable|integer|min:0',
        ]);

        $artista = Artistas::create($data);
        return response()->json($artista->load('genero'), 201);
    }

    /**
     * Actualiza un artista. Usa 'sometimes' para permitir actualizaciones parciales
     * (solo los campos enviados se modifican; el resto permanece igual).
     */
    public function update(Request $request, Artistas $artista)
    {
        $data = $request->validate([
            'nombre'         => 'sometimes|required|string|max:255',
            'nacionalidad'   => 'nullable|string|max:100',
            'genero_id'      => 'sometimes|required|exists:generos,id',
            'discografica'   => 'nullable|string|max:255',
            'numero_albumes' => 'nullable|integer|min:0',
            'seguidores'     => 'nullable|integer|min:0',
            'anos_activo'    => 'nullable|integer|min:0',
        ]);

        $artista->update($data);
        return response()->json($artista->load('genero'));
    }

    /**
     * Elimina un artista. Si tiene canciones asociadas (FK en canciones.artista_id),
     * la BD lanzará una excepción de integridad que Laravel convierte en error 500.
     * El frontend muestra el mensaje de error al usuario.
     */
    public function destroy(Artistas $artista)
    {
        $artista->delete();
        return response()->json(['message' => 'Artista eliminado']);
    }
}
