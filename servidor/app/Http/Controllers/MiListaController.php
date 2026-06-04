<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ListaReproduccion;
use App\Models\Cancion;

class MiListaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $listas = ListaReproduccion::where('usuario_id', Auth::id())->get();
        return view('misListas', compact('listas'));
    }

    public function create()
    {
        return view('nuevoLista');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_lista' => 'required|string|max:255',
            'privacidad' => 'required|in:público,privado',
        ]);

        ListaReproduccion::create([
            'nombre_lista' => $request->nombre_lista,
            'usuario_id' => Auth::id(),
            'fecha_creacion' => now(),
            'privacidad' => $request->privacidad,
        ]);

        return redirect()->route('misListas')->with('success', 'Lista creada correctamente.');
    }

    public function edit(ListaReproduccion $lista)
    {
        if ($lista->usuario_id !== Auth::id()) {
            return redirect()->route('misListas')->with('error', 'No puedes editar esta lista.');
        }

        return view('misListas', compact('lista'));
    }

    public function update(Request $request, ListaReproduccion $lista)
    {
        if ($lista->usuario_id !== Auth::id()) {
            return redirect()->route('misListas')->with('error', 'No puedes modificar esta lista.');
        }

        $request->validate([
            'nombre_lista' => 'required|string|max:255',
            'privacidad' => 'required|in:público,privado',
        ]);

        $lista->update([
            'nombre_lista' => $request->nombre_lista,
            'privacidad' => $request->privacidad,
        ]);

        return redirect()->route('misListas')->with('success', 'Lista actualizada correctamente.');
    }

    public function destroy(ListaReproduccion $lista)
    {
        if ($lista->usuario_id !== Auth::id()) {
            return redirect()->route('misListas')->with('error', 'No puedes eliminar esta lista.');
        }

        $lista->delete();

        return redirect()->route('misListas')->with('success', 'Lista eliminada correctamente.');
    }

    public function seleccionarLista($cancion_id)
    {
        $listas = ListaReproduccion::where('usuario_id', Auth::id())->get();

        return view('seleccionarLista', compact('listas', 'cancion_id'));
    }

    public function agregarCancion($lista_id)
    {
        $lista = ListaReproduccion::where('id', $lista_id)->where('usuario_id', Auth::id())->firstOrFail();
        $canciones = Cancion::all(); // O filtrar solo las canciones del usuario si es necesario

        return view('misListas', compact('lista', 'canciones'));
    }

    public function guardarCancion(Request $request)
    {
        $request->validate([
            'cancion_id' => 'required|exists:canciones,id',
            'lista_id' => 'required|exists:listas_de_reproduccion,id',
        ]);

        $lista = ListaReproduccion::where('id', $request->lista_id)
            ->where('usuario_id', Auth::id())
            ->firstOrFail();

        $lista->canciones()->syncWithoutDetaching([$request->cancion_id]);

        return redirect()->route('misListas')->with('success', 'Canción añadida a la lista.');
    }

}
