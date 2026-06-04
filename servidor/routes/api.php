<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\CancionesApiController;
use App\Http\Controllers\Api\ArtistasApiController;
use App\Http\Controllers\Api\GenerosApiController;
use App\Http\Controllers\Api\ListasApiController;
use App\Http\Controllers\Api\PlanesApiController;
use App\Http\Controllers\Api\SpotifyApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Todas las rutas están bajo el prefijo /api y devuelven JSON.
| Hay tres niveles de acceso:
|   1. Pública         → cualquiera puede llamarla sin token
|   2. auth:sanctum    → requiere token de usuario válido
|   3. admin.api       → además requiere rol = 'admin'
*/

// ─── Rutas públicas ───────────────────────────────────────────────────────────

// Autenticación: devuelven el token Sanctum + datos del usuario
Route::post('/login',    [AuthApiController::class, 'login']);
Route::post('/register', [AuthApiController::class, 'register']);

// Catálogo (solo lectura): disponible para visitantes sin cuenta
Route::get('/canciones',                     [CancionesApiController::class, 'index']);
Route::get('/canciones/buscar',              [CancionesApiController::class, 'buscar']);
Route::get('/canciones/{cancion}/preview',   [CancionesApiController::class, 'preview']);
Route::get('/canciones/{cancion}',           [CancionesApiController::class, 'show']);

Route::get('/artistas',                      [ArtistasApiController::class, 'index']);
Route::get('/artistas/{artista}',            [ArtistasApiController::class, 'show']);

Route::get('/generos',                       [GenerosApiController::class, 'index']);
Route::get('/generos/{genero}',              [GenerosApiController::class, 'show']);

Route::get('/planes',                        [PlanesApiController::class, 'index']);

// Listas públicas y detalle de lista (el controller verifica privacidad internamente)
Route::get('/listas-publicas',               [ListasApiController::class, 'publicas']);
Route::get('/listas/{lista}',                [ListasApiController::class, 'show']);

// Spotify: pasamos la llamada por nuestro backend para no exponer RAPIDAPI_KEY al frontend
Route::get('/spotify/buscar',               [SpotifyApiController::class, 'buscar']);
Route::get('/spotify/destacadas',           [SpotifyApiController::class, 'playlistsDestacadas']);

// ─── Rutas protegidas (token Sanctum obligatorio) ─────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Sesión del usuario autenticado
    Route::get ('/me',      [AuthApiController::class, 'me']);
    Route::post('/logout',  [AuthApiController::class, 'logout']);

    // Gestión de listas: cada usuario solo puede ver/editar/borrar las SUYAS
    // (el controller verifica usuario_id === auth()->id() antes de cada mutación)
    Route::get   ('/mis-listas',                         [ListasApiController::class, 'misListas']);
    Route::post  ('/listas',                             [ListasApiController::class, 'store']);
    Route::put   ('/listas/{lista}',                     [ListasApiController::class, 'update']);
    Route::delete('/listas/{lista}',                     [ListasApiController::class, 'destroy']);
    Route::post  ('/listas/{lista}/canciones',           [ListasApiController::class, 'agregarCancion']);
    Route::delete('/listas/{lista}/canciones/{cancion}', [ListasApiController::class, 'quitarCancion']);

    // Exportar lista a Spotify (requiere que el usuario tenga cuenta de Spotify conectada)
    Route::post('/spotify/exportar', [SpotifyApiController::class, 'exportar']);

    // ─── Solo administradores (middleware admin.api) ───────────────────────────
    // El middleware EsAdministradorApi rechaza con 403 si rol !== 'admin'
    Route::middleware('admin.api')->group(function () {

        // CRUD de canciones (importar crea desde datos de Spotify)
        Route::post  ('/canciones',          [CancionesApiController::class, 'store']);
        Route::post  ('/canciones/importar', [CancionesApiController::class, 'importar']);
        Route::put   ('/canciones/{cancion}',[CancionesApiController::class, 'update']);
        Route::delete('/canciones/{cancion}',[CancionesApiController::class, 'destroy']);

        // CRUD de artistas
        Route::post  ('/artistas',           [ArtistasApiController::class, 'store']);
        Route::put   ('/artistas/{artista}', [ArtistasApiController::class, 'update']);
        Route::delete('/artistas/{artista}', [ArtistasApiController::class, 'destroy']);

        // CRUD de géneros musicales
        Route::post  ('/generos',          [GenerosApiController::class, 'store']);
        Route::put   ('/generos/{genero}', [GenerosApiController::class, 'update']);
        Route::delete('/generos/{genero}', [GenerosApiController::class, 'destroy']);
    });
});
