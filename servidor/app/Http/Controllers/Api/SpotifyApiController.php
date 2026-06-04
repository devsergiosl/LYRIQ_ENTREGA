<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SpotifyApiController extends Controller
{
    /**
     * Busca canciones usando la API gratuita de Deezer (sin autenticación).
     * Respuesta: { query: string, canciones: SpotifyCancion[] }
     */
    public function buscar(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:2',
        ]);

        try {
            $response = Http::timeout(10)->get('https://api.deezer.com/search', [
                'q'     => $request->input('q'),
                'limit' => 10,
            ]);
        } catch (\Throwable $e) {
            \Log::warning('Deezer search request failed: ' . $e->getMessage());
            return response()->json([
                'message' => 'No se pudo contactar con Deezer: ' . $e->getMessage(),
            ], 502);
        }

        if ($response->failed()) {
            return response()->json([
                'message' => 'Error al consultar Deezer',
                'status'  => $response->status(),
            ], 502);
        }

        $data = $response->json();
        $canciones = [];

        if (isset($data['data']) && is_array($data['data'])) {
            foreach ($data['data'] as $track) {
                $canciones[] = [
                    'titulo'      => $track['title'] ?? 'Sin título',
                    'artistas'    => [[
                        'nombre' => $track['artist']['name'] ?? 'Artista desconocido',
                        'url'    => $track['artist']['link'] ?? null,
                    ]],
                    'album'       => $track['album']['title'] ?? 'Álbum desconocido',
                    'cover'       => $track['album']['cover_medium'] ?? $track['album']['cover'] ?? null,
                    'duracion'    => gmdate('i:s', (int) ($track['duration'] ?? 0)),
                    'shareUrl'    => $track['link'] ?? null,
                    'preview_url' => $track['preview'] ?? null,
                ];
            }
        }

        return response()->json([
            'query'     => $request->input('q'),
            'canciones' => $canciones,
        ]);
    }

    /**
     * Obtiene playlists destacadas desde Deezer Charts (gratuito, sin clave).
     * Si falla, devuelve array vacío para que la home no se rompa.
     */
    public function playlistsDestacadas()
    {
        try {
            $response = Http::timeout(10)->get('https://api.deezer.com/chart/0/playlists', [
                'limit' => 8,
            ]);
        } catch (\Throwable $e) {
            \Log::warning('Deezer playlists request failed: ' . $e->getMessage());
            return response()->json([]);
        }

        if ($response->failed()) {
            return response()->json([]);
        }

        $data = $response->json();
        $playlists = [];

        if (isset($data['data']) && is_array($data['data'])) {
            foreach ($data['data'] as $item) {
                $playlists[] = [
                    'nombre'      => $item['title'] ?? 'Sin nombre',
                    'descripcion' => isset($item['nb_tracks']) ? $item['nb_tracks'] . ' canciones' : null,
                    'cover'       => $item['picture_medium'] ?? $item['picture'] ?? null,
                    'shareUrl'    => $item['link'] ?? null,
                ];
            }
        }

        return response()->json($playlists);
    }
}
