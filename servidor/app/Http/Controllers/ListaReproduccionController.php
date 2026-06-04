<?php

namespace App\Http\Controllers;

use App\Models\ListaReproduccion;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ListaReproduccionController extends Controller
{
    //
    public function index(Request $request)
    {   
        $listas = ListaReproduccion::with('usuarios')->paginate(5);

        if ($request->ajax()) {
            return view('parcialListasReproduccion', compact('listas'))->render();
        }

        return view('listasReproduccion', compact('listas'));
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

        return $this->redirectBack($request, 'Lista de reproducción creada correctamente.');
    }

    public function edit(ListaReproduccion $lista)
    {
        return view('editarLista', compact('lista'));
    }

    public function update(Request $request, ListaReproduccion $lista)
    {
        $request->validate([
            'nombre_lista' => 'required|string|max:255',
            'privacidad' => 'required|in:público,privado',
        ]);

        $lista->update([
            'nombre_lista' => $request->nombre_lista,
            'privacidad' => $request->privacidad,
        ]);

        return $this->redirectBack($request, 'Lista de reproducción actualizada correctamente.');
    }
    private function redirectBack(Request $request, $message)
    {
        $previousUrl = url()->previous();

        if (str_contains($previousUrl, route('misListas'))) {
            return redirect()->route('misListas')->with('success', $message);
        }

        return redirect()->route('misListas')->with('success', $message);
    }

    public function destroy(Request $request, ListaReproduccion $lista)
    {
        $lista->delete();

        return $this->redirectBack($request, 'Lista de reproducción eliminada correctamente.');
    }

    public function quitarCancion($lista_id, $cancion_id)
    {
        $lista = ListaReproduccion::findOrFail($lista_id);

        if ($lista->usuario_id !== Auth::id()) {
            return redirect()->back()->with('error', __('idioma.no_autorizado'));
        }
        
        $lista->canciones()->detach($cancion_id);

        return redirect()->back()->with('success', __('idioma.cancion_eliminada'));
    }

    public function detalles($id)
    {
        $lista = ListaReproduccion::with('canciones')->findOrFail($id);
        return view('detallesLista', compact('lista'));
    }

}
