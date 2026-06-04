<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artistas;
use App\Models\Genero;

class ArtistasController extends Controller
{
    //
    public function index(Request $request)
    {   
        $artistas = Artistas::with('genero')->paginate(5);

        if ($request->ajax()) {
            return view('parcialArtistas', compact('artistas'))->render();
        }

        return view('artistas', compact('artistas'));
    }
    
    public function create()
    {
        $generos = Genero::all();
        return view('nuevoArtista', compact('generos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'nacionalidad' => 'nullable|string|max:100',
            'genero_id' => 'nullable|exists:generos,id',
            'discografica' => 'nullable|string|max:255',
            'numero_albumes' => 'nullable|integer|min:0',
            'seguidores' => 'nullable|integer|min:0',
            'anos_activo' => 'nullable|integer|min:0',
        ]);

        Artistas::create($request->all());

        return redirect()->route('artistas')->with('success', 'Artista creado correctamente.');
    }

    public function edit(Artistas $artista)
    {
        $generos = Genero::all();
        return view('editarArtista', compact('artista', 'generos'));
    }

    public function update(Request $request, Artistas $artista)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'nacionalidad' => 'nullable|string|max:100',
            'genero_id' => 'nullable|exists:generos,id',
            'discografica' => 'nullable|string|max:255',
            'numero_albumes' => 'nullable|integer|min:0',
            'seguidores' => 'nullable|integer|min:0',
            'anos_activo' => 'nullable|integer|min:0',
        ]);

        $artista->update($request->all());

        return redirect()->route('artistas')->with('success', 'Artista actualizado correctamente.');
    }

    public function destroy(Artistas $artista)
    {
        $artista->delete();
        return redirect()->route('artistas')->with('success', 'Artista eliminado correctamente.');
    }
}
