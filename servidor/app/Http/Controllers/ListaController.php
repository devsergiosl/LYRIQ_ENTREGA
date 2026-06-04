<?php

namespace App\Http\Controllers;

use App\Models\Lista;
use App\Models\ListaReproduccion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ListaController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $userId = Auth::id();
        $listas = ListaReproduccion::where('usuario_id', $userId)->get();
        return view('misListas', compact('listas'));
    }
    
}
