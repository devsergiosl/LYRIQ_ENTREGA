<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListaReproduccion extends Model
{
    use HasFactory;

    protected $table = 'listas_de_reproduccion'; // nombre de tabla no sigue la convención de Laravel

    protected $fillable = [
        'nombre_lista',
        'usuario_id',
        'fecha_creacion', // se puede omitir; la BD usa timestamps automáticos también
        'privacidad',     // 'público' | 'privado'
    ];

    /**
     * Usuario propietario de la lista.
     * FK: listas_de_reproduccion.usuario_id → usuarios.id
     */
    public function usuarios()
    {
        return $this->belongsTo(Usuarios::class, 'usuario_id', 'id');
    }

    /**
     * Canciones que pertenecen a la lista (relación muchos a muchos).
     * Tabla pivote: cancion_lista (lista_id, cancion_id)
     *
     * Se usa syncWithoutDetaching() para añadir sin duplicar,
     * y detach() para quitar una canción específica.
     */
    public function canciones()
    {
        return $this->belongsToMany(
            Canciones::class,
            'cancion_lista', // tabla pivote
            'lista_id',      // FK de esta tabla en la pivote
            'cancion_id'     // FK de la tabla relacionada en la pivote
        );
    }
}
