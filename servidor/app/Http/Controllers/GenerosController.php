<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Genero;

class GenerosController extends Controller
{
    //
    // Mostrar todos los géneros
    public function index(Request $request)
    {   
        $generos = Genero::paginate(5); // Paginamos a 5 géneros por página

        if ($request->ajax()) {
            return view('parcialGeneros', compact('generos'))->render();
        }

        return view('generos', compact('generos'));
    }

    public function create()
    {
        return view('nuevoGenero');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'subgenero' => 'nullable|string|max:255',
            'origen' => 'nullable|string|max:255',
            'popularidad' => 'nullable|integer|min:1|max:10',
        ]);

        Genero::create($request->all());
        return redirect()->route('generos')->with('success', 'Género creado exitosamente.');
    }

    public function edit(Genero $genero)
    {
        return view('editarGenero', compact('genero'));
    }

    public function update(Request $request, Genero $genero)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'subgenero' => 'nullable|string|max:255',
            'origen' => 'nullable|string|max:255',
            'popularidad' => 'nullable|integer|min:0|max:100',
        ]);

        $genero->update($request->all());
        return redirect()->route('generos')->with('success', 'Género actualizado correctamente.');
    }

    public function destroy(Genero $genero)
    {
        $genero->delete();
        return redirect()->route('generos')->with('success', 'Género eliminado correctamente.');
    }
}
