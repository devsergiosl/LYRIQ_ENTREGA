<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artistas extends Model
{
    use HasFactory;

    protected $table = 'artistas';
    protected $primaryKey = 'id'; // explícito aunque sea el valor por defecto de Laravel

    protected $fillable = [
        'nombre',
        'nacionalidad',
        'genero_id',
        'discografica',
        'numero_albumes',
        'seguidores',
        'anos_activo',
    ];

    /**
     * Género musical principal del artista.
     * FK: artistas.genero_id → generos.id
     */
    public function genero()
    {
        return $this->belongsTo(Genero::class, 'genero_id');
    }

    /**
     * Mutador para el campo discografica.
     * Si se intenta guardar null o cadena vacía, almacenamos 'Desconocida'
     * porque la columna está definida como NOT NULL en la BD.
     */
    public function setDiscograficaAttribute($value)
    {
        $this->attributes['discografica'] = $value ?: 'Desconocida';
    }
}
