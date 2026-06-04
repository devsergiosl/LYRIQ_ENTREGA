<?php

namespace App\Http\Controllers;

use App\Models\Usuarios;
use App\Models\PlanSuscripcion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuariosController extends Controller
{
    //
    public function index(Request $request)
    {
        $usuarios = Usuarios::with('plan')->paginate(5);

        if ($request->ajax()) {
            return view('parcialUsuarios', compact('usuarios'))->render();
        }

        return view('usuarios', compact('usuarios'));
    }
    
    public function create()
    {
        $planes = PlanSuscripcion::all();
        return view('nuevoUsuario', compact('planes'));
    }

    public function edit($id)
    {
        $usuario = Usuarios::findOrFail($id);
        $planes = PlanSuscripcion::all();
        return view('editarUsuario', compact('usuario', 'planes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:5',
            'rol' => 'required|in:admin,usuario',
            'plan_id' => 'nullable|exists:planes_suscripcion,id',
        ]);

        Usuarios::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'rol' => $request->rol,
            'plan_id' => $request->plan_id,
        ]);

        return redirect()->route('usuarios')->with('success', 'Usuario creado correctamente.');
    }

    public function update(Request $request, Usuarios $usuario)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:5',
            'rol' => 'required|in:admin,usuario',
            'plan_id' => 'nullable|exists:planes_suscripcion,id',
        ]);

        $usuario->update($request->all());
        return redirect()->route('usuarios')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy($id)
    {
        $usuario = Usuarios::findOrFail($id);
        $usuario->delete();

        return redirect()->route('usuarios')->with('success', 'Usuario eliminado correctamente.');
    }
}
