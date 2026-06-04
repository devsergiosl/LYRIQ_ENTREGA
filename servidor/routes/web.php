<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AnimeController;
use App\Http\Controllers\ApiExternaController;
use App\Http\Controllers\APISpotifyController;
use App\Http\Controllers\ArtistasController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CancionesController;
use App\Http\Controllers\GenerosController;
use App\Http\Controllers\ListaController;
use App\Http\Controllers\ListaReproduccionController;
use App\Http\Controllers\PlanSuscripcionController;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\MiListaController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\PerfilController;
use App\Models\ListaReproduccion;
use App\Models\PlanSuscripcion;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to  the "web" middleware group. Make something great!
|
*/

/* Route::get('/', function () {
    return view('inicio');
}); */

Route::get('/', [ApiExternaController::class, 'obtenerPlaylists'])->name('inicio');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/misListas', [ListaController::class, 'index'])->name('misListas');
    Route::get('/misListas/crear', [MiListaController::class, 'create'])->name('nuevoLista');
    Route::get('/misListas/{lista}/editar', [MiListaController::class, 'edit'])->name('editarArtista');
    Route::put('/misListas/{lista}', [MiListaController::class, 'update'])->name('actualizarLista');
    Route::delete('/misListas/{lista}', [MiListaController::class, 'destroy'])->name('eliminarLista');
    Route::delete('/listas/{lista_id}/cancion/{cancion_id}', [ListaReproduccionController::class, 'quitarCancion'])->name('quitarCancion');

    /* Rutas para añadir canciones a listas */
    Route::get('/seleccionarLista/{cancion_id}', [MiListaController::class, 'seleccionarLista'])->name('seleccionarLista');
    Route::post('/misListas/agregarCancion', [MiListaController::class, 'guardarCancion'])->name('agregarCancion');

    Route::get('/artistas/crear', [ArtistasController::class, 'create'])->name('nuevoArtista');
    Route::post('/artistas', [ArtistasController::class, 'store'])->name('guardarArtista');
    Route::get('/artistas/{artista}/editar', [ArtistasController::class, 'edit'])->name('editarArtista');
    Route::put('/artistas/{artista}', [ArtistasController::class, 'update'])->name('actualizarArtista');
    Route::delete('/artistas/{artista}', [ArtistasController::class, 'destroy'])->name('artistas.destroy');

    Route::get('/nuevoGenero', [GenerosController::class, 'create'])->name('nuevoGenero');
    Route::post('/guardarGenero', [GenerosController::class, 'store'])->name('guardarGenero');
    Route::get('/editarGenero/{genero}', [GenerosController::class, 'edit'])->name('editarGenero');
    Route::put('/actualizarGenero/{genero}', [GenerosController::class, 'update'])->name('actualizarGenero');
    Route::delete('/generos/{genero}', [GenerosController::class, 'destroy'])->name('generos.destroy');

    Route::get('/planes/crear', [PlanSuscripcionController::class, 'create'])->name('nuevoPlan');
    Route::post('/planes', [PlanSuscripcionController::class, 'store'])->name('guardarPlan');
    Route::get('/planes/{plan}/editar', [PlanSuscripcionController::class, 'edit'])->name('editarPlan');
    Route::put('/planes/{plan}', [PlanSuscripcionController::class, 'update'])->name('actualizarPlan');
    Route::delete('/planes/{plan}', [PlanSuscripcionController::class, 'destroy'])->name('planes.destroy');

    Route::get('/canciones/crear', [CancionesController::class, 'create'])->name('nuevoCancion');
    Route::post('/canciones', [CancionesController::class, 'store'])->name('guardarCancion');
    Route::get('/canciones/{cancion}/editar', [CancionesController::class, 'edit'])->name('editarCancion');
    Route::put('/canciones/{cancion}', [CancionesController::class, 'update'])->name('actualizarCancion');
    Route::delete('/canciones/{cancion}', [CancionesController::class, 'destroy'])->name('cancion.destroy');

    Route::get('/usuarios/crear', [UsuariosController::class, 'create'])->name('nuevoUsuario');
    Route::post('/usuarios', [UsuariosController::class, 'store'])->name('guardarUsuario');
    Route::get('/usuarios/{usuario}/editar', [UsuariosController::class, 'edit'])->name('editarUsuario');
    Route::put('/usuarios/{usuario}', [UsuariosController::class, 'update'])->name('actualizarUsuario');
    Route::delete('/usuarios/{usuario}', [UsuariosController::class, 'destroy'])->name('usuario.destroy');

    Route::get('/listas/crear', [ListaReproduccionController::class, 'create'])->name('nuevoLista');
    Route::post('/listas', [ListaReproduccionController::class, 'store'])->name('guardarLista');
    Route::get('/listas/{lista}/editar', [ListaReproduccionController::class, 'edit'])->name('editarLista');
    Route::put('/listas/{lista}', [ListaReproduccionController::class, 'update'])->name('actualizarLista');
    Route::delete('/listas/{lista}', [ListaReproduccionController::class, 'destroy'])->name('lista.destroy');
    Route::get('/listas/{id}', [ListaReproduccionController::class, 'detalles'])->name('detallesLista');
    
    Route::get('/perfil', function () {
        return view('perfil');
    })->name('perfil');

});

require __DIR__.'/auth.php';

Route::get('/buscar', [ApiExternaController::class, 'mostrarFormulario'])->name('buscar');
Route::post('/buscar', [ApiExternaController::class, 'buscar'])->name('buscar.resultados');

Route::get('/busqueda-ajax', [CancionesController::class, 'busquedaAjax'])->name('busqueda.ajax');
Route::get('/buscador', [CancionesController::class, 'vistaBuscador'])->name('buscador');


Route::get('language/{locale}', function ($locale) {
    app()->setLocale($locale);
    session()->put('locale', $locale);
    return redirect()->back();
})->name('idioma');


Route::get('/buscadorInterno', [CancionesController::class, 'buscar'])->name('buscadorInterno');

Route::get('/premium', [PlanSuscripcionController::class, 'index2'])->name('premium');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/artistas', [ArtistasController::class, 'index'])->name('artistas');

    Route::get('/generos', [GenerosController::class, 'index'])->name('generos');

    Route::get('/planSuscripcion', [PlanSuscripcionController::class, 'index'])->name('planSuscripcion');

    Route::get('/canciones', [CancionesController::class, 'index'])->name('canciones');

    Route::get('/usuarios', [UsuariosController::class, 'index'])->name('usuarios');

    Route::get('/listasReproduccion', [ListaReproduccionController::class, 'index'])->name('listasReproduccion');
});