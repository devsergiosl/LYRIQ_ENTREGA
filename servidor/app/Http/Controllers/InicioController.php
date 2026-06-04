<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ListaReproduccion;

class InicioController extends Controller
{
    //
    public function inicio()
    {
        $listas = ListaReproduccion::all();
        return view('inicio', compact('listas'));
    }
}
