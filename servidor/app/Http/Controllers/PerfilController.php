<?php

namespace App\Http\Controllers;

use App\Models\ListaReproduccion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PerfilController extends Controller
{
    //
    public function perfil()
    {
        $usuario = Auth::user();
        return view('perfil', compact('usuario'));
    }
}
