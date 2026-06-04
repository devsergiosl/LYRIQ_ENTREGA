<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Canciones;
use App\Models\Artistas;
use App\Models\Genero;

class CancionesController extends Controller
{
    //
    //
    public function index()
    {   
        $canciones = Canciones::with(['artista', 'genero'])->paginate(5);
        return view('canciones', compact('canciones'));
    }

    public function buscar(Request $request)
    {
        $query = $request->input('q');

        $canciones = Canciones::where('titulo', 'like', "%{$query}%")
                            ->get();

        return view('buscadorInterno', compact('canciones', 'query'));
    }

    public function create()
    {
        $artistas = Artistas::all();
        $generos = Genero::all();
        return view('nuevoCancion', compact('artistas', 'generos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'album' => 'nullable|string|max:255',
            'artista_id' => 'required|exists:artistas,id',
            'genero_id' => 'required|exists:generos,id',
            'anio_lanzamiento' => 'nullable|integer|min:1900|max:' . date('Y'),
            'duracion' => 'required|integer|min:1',
        ]);

        Canciones::create($request->all());

        return redirect()->route('canciones')->with('success', 'Canción creada correctamente.');
    }

    public function edit(Canciones $cancion)
    {
        $artistas = Artistas::all();
        $generos = Genero::all();
        return view('editarCancion', compact('cancion', 'artistas', 'generos'));
    }

    public function update(Request $request, Canciones $cancion)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'album' => 'nullable|string|max:255',
            'artista_id' => 'required|exists:artistas,id',
            'genero_id' => 'required|exists:generos,id',
            'anio_lanzamiento' => 'nullable|integer|min:1900|max:' . date('Y'),
            'duracion' => 'required|integer|min:1',
            'numero_reproducciones' => 'required|integer|min:0',
        ]);

        // Conversión de minutos
        $duracionEnMinutos = $request->input('duracion');
        $horas = floor($duracionEnMinutos / 60);
        $minutos = $duracionEnMinutos % 60;
        $duracionFormato = sprintf('%02d:%02d:00', $horas, $minutos);

        $cancion->update([
            'titulo' => $request->input('titulo'),
            'album' => $request->input('album'),
            'artista_id' => $request->input('artista_id'),
            'genero_id' => $request->input('genero_id'),
            'anio_lanzamiento' => $request->input('anio_lanzamiento'),
            'duracion' => $duracionFormato,
            'numero_reproducciones' => $request->input('numero_reproducciones'),
        ]);

        return redirect()->route('canciones')->with('success', 'Canción actualizada correctamente.');
    }

    public function destroy(Canciones $cancion)
    {
        $cancion->delete();
        return redirect()->route('canciones')->with('success', 'Canción eliminada correctamente.');
    }

    public function busquedaAjax(Request $request)
    {
        $query = $request->get('q');

        $resultados = Canciones::with('artista')
            ->where('titulo', 'like', "%{$query}%")
            ->limit(10)
            ->get();

        return response()->json($resultados);
    }

    public function vistaBuscador()
    {
        $canciones = Canciones::with('artista')->limit(20)->get(); // puedes usar paginate si prefieres
        return view('buscador', compact('canciones'));
    }


}
