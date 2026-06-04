<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\ListaDeReproduccion;

class ListasReproduccionesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('listas_de_reproduccion')->insert([
            ['id' => 1, 'nombre_lista' => 'Favoritos', 'usuario_id' => 2, 'fecha_creacion' => now(), 'privacidad' => 'privado', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'nombre_lista' => 'Pop Hits', 'usuario_id' => 2, 'fecha_creacion' => now(), 'privacidad' => 'público', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'nombre_lista' => 'Rock Clásico', 'usuario_id' => 2, 'fecha_creacion' => now(), 'privacidad' => 'público', 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('cancion_lista')->insert([
            ['lista_id' => 1, 'cancion_id' => 1],
            ['lista_id' => 1, 'cancion_id' => 2],
            ['lista_id' => 1, 'cancion_id' => 3],
            ['lista_id' => 1, 'cancion_id' => 4],
            ['lista_id' => 1, 'cancion_id' => 5],
            ['lista_id' => 1, 'cancion_id' => 6],
            ['lista_id' => 1, 'cancion_id' => 7],
            ['lista_id' => 1, 'cancion_id' => 8],
            ['lista_id' => 1, 'cancion_id' => 9],
            ['lista_id' => 1, 'cancion_id' => 10],

            ['lista_id' => 2, 'cancion_id' => 1],
            ['lista_id' => 2, 'cancion_id' => 2],
            ['lista_id' => 2, 'cancion_id' => 3],
            ['lista_id' => 2, 'cancion_id' => 4],
            ['lista_id' => 2, 'cancion_id' => 5],
            ['lista_id' => 2, 'cancion_id' => 6],
            ['lista_id' => 2, 'cancion_id' => 7],
            ['lista_id' => 2, 'cancion_id' => 8],

            ['lista_id' => 3, 'cancion_id' => 4],
            ['lista_id' => 3, 'cancion_id' => 5],
            ['lista_id' => 3, 'cancion_id' => 6],
            ['lista_id' => 3, 'cancion_id' => 7],
            ['lista_id' => 3, 'cancion_id' => 8],
            ['lista_id' => 3, 'cancion_id' => 9],
            ['lista_id' => 3, 'cancion_id' => 10],
            ['lista_id' => 3, 'cancion_id' => 1],
            ['lista_id' => 3, 'cancion_id' => 2],
            ['lista_id' => 3, 'cancion_id' => 3],
            ['lista_id' => 3, 'cancion_id' => 4],
            ['lista_id' => 3, 'cancion_id' => 5],
        ]);
    }
}
