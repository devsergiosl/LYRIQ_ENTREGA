<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Genero extends Model
{
    use HasFactory;

    protected $table = 'generos';

    protected $fillable = [
        'nombre',       // nombre del género (obligatorio)
        'descripcion',  // descripción larga opcional
        'subgenero',    // subgénero o estilo derivado (ej. "Indie Pop" dentro de "Pop")
        'origen',       // país o región de origen del género
        'popularidad',  // puntuación 0-100 sin escala oficial; puramente informativa
    ];

    // Sin relaciones definidas aquí porque Artistas y Canciones tienen la FK;
    // si se necesita listar artistas de un género, hacerlo desde Artistas::where('genero_id', $id)
}
