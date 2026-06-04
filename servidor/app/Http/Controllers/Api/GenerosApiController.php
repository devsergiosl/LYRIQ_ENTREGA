<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Genero;
use Illuminate\Http\Request;

class GenerosApiController extends Controller
{
    /**
     * Lista completa de géneros. Sin paginación: el número de géneros
     * es pequeño y se necesita la lista completa para los selects del formulario.
     */
    public function index()
    {
        return Genero::all();
    }

    /**
     * Detalle de un género. Devuelve directamente el modelo (Laravel lo serializa a JSON).
     */
    public function show(Genero $genero)
    {
        return $genero;
    }

    /**
     * Crea un nuevo género musical. Solo accesible a admins.
     * popularidad: valor 0-100 que indica qué tan popular es el género (sin escala oficial).
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre'      => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'subgenero'   => 'nullable|string|max:255',
            'origen'      => 'nullable|string|max:255',
            'popularidad' => 'nullable|integer|min:0|max:100',
        ]);

        return response()->json(Genero::create($data), 201);
    }

    /**
     * Actualiza un género. 'sometimes' permite enviar solo los campos que cambian.
     */
    public function update(Request $request, Genero $genero)
    {
        $data = $request->validate([
            'nombre'      => 'sometimes|required|string|max:255',
            'descripcion' => 'nullable|string',
            'subgenero'   => 'nullable|string|max:255',
            'origen'      => 'nullable|string|max:255',
            'popularidad' => 'nullable|integer|min:0|max:100',
        ]);

        $genero->update($data);
        return response()->json($genero);
    }

    /**
     * Elimina un género. Si hay artistas o canciones con este genero_id,
     * la BD rechazará el borrado por restricción de FK.
     */
    public function destroy(Genero $genero)
    {
        $genero->delete();
        return response()->json(['message' => 'Género eliminado']);
    }
}
