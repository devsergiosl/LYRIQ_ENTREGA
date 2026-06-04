<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Artistas;
use App\Models\Canciones;
use App\Models\Genero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CancionesApiController extends Controller
{
    /**
     * Lista paginada de canciones con sus relaciones artista y genero.
     * El cliente puede controlar el tamaño de página con ?per_page=N.
     */
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 15); // 15 por defecto si no se especifica
        return Canciones::with(['artista', 'genero'])->paginate($perPage);
    }

    /**
     * Detalle de una canción. Laravel resuelve el modelo automáticamente
     * mediante Route Model Binding (busca por la clave primaria del parámetro de ruta).
     */
    public function show(Canciones $cancion)
    {
        return $cancion->load(['artista', 'genero']);
    }

    /**
     * Búsqueda por título con LIKE. Limitado a 20 resultados para evitar
     * respuestas masivas. Solo carga artista (no genero) para ser más ligero.
     */
    public function buscar(Request $request)
    {
        $q = $request->query('q', '');
        return Canciones::with('artista')
            ->where('titulo', 'like', "%{$q}%")
            ->limit(20)
            ->get();
    }

    /**
     * Devuelve la URL del preview de 30s para esta canción.
     * Usa la API pública de Deezer (gratis, sin token).
     * Si no está cacheada en BD, la busca y la guarda.
     *
     * Respuesta: { preview_url: string|null, cached: bool }
     */
    public function preview(Canciones $cancion)
    {
        // Si ya la tenemos en BD, respondemos sin llamar a Deezer
        if (! empty($cancion->preview_url)) {
            return response()->json([
                'preview_url' => $cancion->preview_url,
                'cached'      => true,
            ]);
        }

        // Construimos la query combinando título y artista para mayor precisión
        $query = $cancion->titulo;
        if ($cancion->artista) {
            $query .= ' ' . $cancion->artista->nombre;
        }

        try {
            $response = Http::timeout(8)
                ->get('https://api.deezer.com/search', [
                    'q'     => $query,
                    'limit' => 5,
                ]);
        } catch (\Throwable $e) {
            \Log::warning('Deezer preview request failed: ' . $e->getMessage());
            // Devolvemos 200 con preview_url null para que el frontend lo maneje sin romperse
            return response()->json([
                'preview_url' => null,
                'cached'      => false,
                'message'     => 'No se pudo contactar con Deezer',
            ], 200);
        }

        if ($response->failed()) {
            return response()->json([
                'preview_url' => null,
                'cached'      => false,
                'message'     => 'Error al consultar Deezer',
            ], 200);
        }

        $data = $response->json();
        $previewUrl = null;

        // Tomamos el primer resultado que tenga preview disponible
        if (isset($data['data']) && is_array($data['data'])) {
            foreach ($data['data'] as $track) {
                if (! empty($track['preview'])) {
                    $previewUrl = $track['preview'];
                    break;
                }
            }
        }

        // Guardamos en BD para no volver a llamar a Deezer en futuras peticiones
        if ($previewUrl) {
            $cancion->preview_url = $previewUrl;
            $cancion->save();
        }

        return response()->json([
            'preview_url' => $previewUrl,
            'cached'      => false,
        ]);
    }

    /**
     * Crea una nueva canción. Solo accesible a admins (middleware admin.api).
     * El año máximo se calcula dinámicamente para no necesitar actualizar el código cada año.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'titulo'           => 'required|string|max:255',
            'album'            => 'nullable|string|max:255',
            'artista_id'       => 'required|exists:artistas,id',
            'genero_id'        => 'required|exists:generos,id',
            'anio_lanzamiento' => 'nullable|integer|min:1900|max:' . date('Y'),
            'duracion'         => 'required', // acepta formato HH:MM:SS o MM:SS
        ]);

        $cancion = Canciones::create($data);
        return response()->json($cancion->load(['artista', 'genero']), 201);
    }

    /**
     * Actualiza una canción existente. Usa 'sometimes' para que los campos
     * no enviados no se sobreescriban con null.
     */
    public function update(Request $request, Canciones $cancion)
    {
        $data = $request->validate([
            'titulo'                => 'sometimes|required|string|max:255',
            'album'                 => 'nullable|string|max:255',
            'artista_id'            => 'sometimes|required|exists:artistas,id',
            'genero_id'             => 'sometimes|required|exists:generos,id',
            'anio_lanzamiento'      => 'nullable|integer|min:1900|max:' . date('Y'),
            'duracion'              => 'sometimes|required',
            'numero_reproducciones' => 'sometimes|integer|min:0',
        ]);

        $cancion->update($data);
        return response()->json($cancion->load(['artista', 'genero']));
    }

    public function destroy(Canciones $cancion)
    {
        $cancion->delete();
        return response()->json(['message' => 'Canción eliminada']);
    }

    /**
     * Importa una canción desde Spotify a la BD local.
     *
     * Flujo:
     *   1. Asegura que existe el género "Importado de Spotify" (firstOrCreate).
     *   2. Busca o crea el artista por nombre (case-insensitive).
     *   3. Normaliza la duración de MM:SS a HH:MM:SS si hace falta.
     *   4. Comprueba duplicados por título + artista (case-insensitive).
     *   5. Crea la canción si no existe; si ya existe, actualiza el preview_url si faltaba.
     *
     * Solo accesible a admins (protegido por middleware admin.api en routes/api.php).
     */
    public function importar(Request $request)
    {
        $data = $request->validate([
            'titulo'      => 'required|string|max:255',
            'artista'     => 'required|string|max:255',
            'album'       => 'nullable|string|max:255',
            'duracion'    => 'required|string|max:20',
            'preview_url' => 'nullable|string|max:500',
            'anio'        => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
        ]);

        // 1. Género de importación (se crea solo la primera vez)
        $genero = Genero::firstOrCreate(
            ['nombre' => 'Importado de Spotify'],
            [
                'descripcion' => 'Canciones importadas automáticamente desde el catálogo de Spotify',
                'subgenero'   => 'Varios',
                'origen'      => 'Spotify',
                'popularidad' => 50,
            ]
        );

        // 2. Artista: buscamos por nombre exacto (case-insensitive) para no duplicar
        $artista = Artistas::whereRaw('LOWER(nombre) = ?', [mb_strtolower($data['artista'])])->first();
        if (! $artista) {
            // La tabla artistas tiene columnas NOT NULL; usamos valores de relleno coherentes
            $artista = Artistas::create([
                'nombre'         => $data['artista'],
                'nacionalidad'   => 'Desconocida',
                'genero_id'      => $genero->id,
                'discografica'   => 'Desconocida',
                'numero_albumes' => 0,
                'seguidores'     => 0,
                'anos_activo'    => 0,
            ]);
        }

        // 3. Normalizar duración: Spotify devuelve MM:SS, la BD espera HH:MM:SS
        $duracion = $data['duracion'];
        if (substr_count($duracion, ':') === 1) {
            $duracion = '00:' . $duracion;
        }

        // 4. Evitar duplicados: comparamos título y artista case-insensitive
        $existing = Canciones::where('artista_id', $artista->id)
            ->whereRaw('LOWER(titulo) = ?', [mb_strtolower($data['titulo'])])
            ->first();

        if ($existing) {
            // Aprovechamos para enriquecer el preview_url si la canción existente lo tenía vacío
            if (empty($existing->preview_url) && ! empty($data['preview_url'])) {
                $existing->preview_url = $data['preview_url'];
                $existing->save();
            }
            return response()->json([
                'message' => 'Esta canción ya existe en Lyriq',
                'created' => false, // el frontend usa este flag para mostrar el estado correcto
                'cancion' => $existing->load(['artista', 'genero']),
            ], 200);
        }

        // 5. Crear la canción nueva con todos los campos disponibles
        $cancion = Canciones::create([
            'titulo'                => $data['titulo'],
            'album'                 => $data['album'] ?? 'Desconocido',
            'artista_id'            => $artista->id,
            'genero_id'             => $genero->id,
            'anio_lanzamiento'      => $data['anio'] ?? date('Y'), // año actual como fallback
            'duracion'              => $duracion,
            'preview_url'           => $data['preview_url'] ?? null,
            'numero_reproducciones' => 0,
        ]);

        return response()->json([
            'message' => 'Canción importada correctamente',
            'created' => true,
            'cancion' => $cancion->load(['artista', 'genero']),
        ], 201);
    }
}
