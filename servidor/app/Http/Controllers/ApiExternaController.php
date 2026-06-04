<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;
use App\Models\ListaReproduccion;

class ApiExternaController extends Controller
{
    //

    public function mostrarFormulario()
    {
        return view('buscar');
    }

    public function buscar(Request $request)
    {   
        $apiKey = env('RAPIDAPI_KEY');

        if (!$apiKey) {
            return back()->withErrors(['error' => 'No se encontró la clave RAPIDAPI_KEY en el archivo .env']);
        }

        // Validar el input
        $request->validate([
            'query' => 'required|string|min:2'
        ]);

        // Petición a la API
        $response = Http::withHeaders([
            'x-rapidapi-host' => 'spotify23.p.rapidapi.com',
            'x-rapidapi-key' => $apiKey
        ])->get('https://spotify23.p.rapidapi.com/search/', [
            'q' => $request->input('query'),
            'type' => 'tracks',
            'offset' => 0,
            'limit' => 6,
            'numberOfTopResults' => 6
        ]);

        // Verificar si la API respondió correctamente
        if ($response->failed()) {
            return back()->withErrors(['api_error' => 'Error al obtener datos de la API']);
        }

        // Decodificar respuesta
        $data = $response->json();

        // Extraer canciones y reestructurar datos
        $canciones = [];
        
        if (isset($data['tracks']['items']) && count($data['tracks']['items']) > 0) {
            foreach ($data['tracks']['items'] as $track) {
                $canciones[] = [
                    'titulo' => $track['data']['name'] ?? 'Sin título',
                    'artistas' => collect($track['data']['artists']['items'])->map(function ($artist) {
                        return [
                            'nombre' => $artist['profile']['name'] ?? 'Artista desconocido',
                            'url' => "https://open.spotify.com/artist/" . \Illuminate\Support\Str::after($artist['uri'], 'spotify:artist:')
                        ];
                    })->toArray(),
                    'album' => $track['data']['albumOfTrack']['name'] ?? 'Álbum desconocido',
                    'cover' => $track['data']['albumOfTrack']['coverArt']['sources'][0]['url'] ?? '',
                    'duracion' => gmdate("i:s", ($track['data']['duration']['totalMilliseconds'] ?? 0) / 1000),
                    'shareUrl' => $track['data']['albumOfTrack']['sharingInfo']['shareUrl'] ?? '#'
                ];
            }
        }

        // Enviar datos a la vista
        return view('buscar', compact('canciones'))->with('query', $request->input('query'));
    }

    public function obtenerPlaylists()
    {
        $items = [];

        try {
            $response = Http::timeout(8)->get('https://api.deezer.com/chart/0/playlists', ['limit' => 5]);
            if ($response->successful()) {
                foreach ($response->json()['data'] ?? [] as $p) {
                    $items[] = ['data' => [
                        'name'        => $p['title'] ?? '',
                        'description' => ($p['nb_tracks'] ?? 0) . ' canciones',
                        'images'      => ['items' => [[
                            'sources' => [['url' => $p['picture_medium'] ?? $p['picture'] ?? null]],
                        ]]],
                        'uri'         => $p['link'] ?? null,
                        'shareUrl'    => $p['link'] ?? null,
                    ]];
                }
            }
        } catch (\Throwable $e) {
            // Si Deezer falla, mostramos la página igualmente sin playlists
        }

        $top = ['playlists' => ['items' => $items]];

        $listas = ListaReproduccion::all();
        return view('inicio', compact('top', 'listas'));
    }


    public function mostrarAlbumFormulario()
    {
        return view('buscarAlbum');
    }

}
