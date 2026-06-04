<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Canciones extends Model
{
    use HasFactory;

    protected $table = 'canciones'; // nombre explícito (Laravel inferiría "canciones" igual, pero así es claro)

    // Campos asignables en masa; preview_url se guarda cuando se encuentra en Deezer
    protected $fillable = [
        'titulo',
        'album',
        'artista_id',
        'genero_id',
        'anio_lanzamiento',
        'duracion',              // formato HH:MM:SS
        'numero_reproducciones',
        'preview_url',           // URL del preview de 30s (Spotify o Deezer); puede ser null
    ];

    /**
     * Género musical al que pertenece la canción.
     * FK: canciones.genero_id → generos.id
     */
    public function genero()
    {
        return $this->belongsTo(Genero::class, 'genero_id');
    }

    /**
     * Artista principal de la canción.
     * FK: canciones.artista_id → artistas.id
     * La tercera columna ('id') se especifica explícitamente porque la convención de
     * Laravel esperaría 'artistas_id' como clave local, pero aquí la tabla usa 'artista_id'.
     */
    public function artista()
    {
        return $this->belongsTo(Artistas::class, 'artista_id', 'id');
    }
}
