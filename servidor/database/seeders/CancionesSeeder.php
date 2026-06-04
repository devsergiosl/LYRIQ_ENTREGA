<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CancionesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('canciones')->insert([
            ['titulo' => 'PERREOXOXO', 'album' => 'MOR, Vol. 1', 'artista_id' => 1, 'genero_id' => 5, 'anio_lanzamiento' => 2022, 'duracion' => '00:03:45', 'numero_reproducciones' => 400000000, 'created_at' => now(), 'updated_at' => now()],
            ['titulo' => 'Que raro', 'album' => '19', 'artista_id' => 1, 'genero_id' => 5, 'anio_lanzamiento' => 2016, 'duracion' => '00:03:30', 'numero_reproducciones' => 450000000, 'created_at' => now(), 'updated_at' => now()],
            ['titulo' => 'Ojitos Lindos', 'album' => 'Un Verano Sin Ti', 'artista_id' => 5, 'genero_id' => 1, 'anio_lanzamiento' => 2022, 'duracion' => '00:04:20', 'numero_reproducciones' => 770000000, 'created_at' => now(), 'updated_at' => now()],
            ['titulo' => 'Efecto', 'album' => 'Un Verano Sin Ti', 'artista_id' => 2, 'genero_id' => 5, 'anio_lanzamiento' => 2022, 'duracion' => '00:03:30', 'numero_reproducciones' => 690000000, 'created_at' => now(), 'updated_at' => now()],
            ['titulo' => 'We Are the Champions', 'album' => 'News of the World', 'artista_id' => 4, 'genero_id' => 1, 'anio_lanzamiento' => 1977, 'duracion' => '00:03:00', 'numero_reproducciones' => 920000000, 'created_at' => now(), 'updated_at' => now()],
            ['titulo' => 'Somebody to Love', 'album' => 'A Day at the Races', 'artista_id' => 4, 'genero_id' => 1, 'anio_lanzamiento' => 1976, 'duracion' => '00:04:56', 'numero_reproducciones' => 780000000, 'created_at' => now(), 'updated_at' => now()],
            ['titulo' => 'Soldadito Marinero', 'album' => 'Lo Más Lejos A Tu Lado', 'artista_id' => 5, 'genero_id' => 1, 'anio_lanzamiento' => 2003, 'duracion' => '00:04:20', 'numero_reproducciones' => 600000000, 'created_at' => now(), 'updated_at' => now()],
            ['titulo' => 'Por la boca vive el pez', 'album' => 'Por la boca vive el pez', 'artista_id' => 5, 'genero_id' => 1, 'anio_lanzamiento' => 2006, 'duracion' => '00:04:30', 'numero_reproducciones' => 580000000, 'created_at' => now(), 'updated_at' => now()],
            ['titulo' => 'Bailando por ahí', 'album' => 'Electro Latino', 'artista_id' => 6, 'genero_id' => 6, 'anio_lanzamiento' => 2011, 'duracion' => '00:03:40', 'numero_reproducciones' => 500000000, 'created_at' => now(), 'updated_at' => now()],
            ['titulo' => 'Mal de amores', 'album' => 'Mal de amores', 'artista_id' => 6, 'genero_id' => 6, 'anio_lanzamiento' => 2015, 'duracion' => '00:03:20', 'numero_reproducciones' => 520000000, 'created_at' => now(), 'updated_at' => now()],
            ['titulo' => 'Un violinista en tu tejado', 'album' => 'Mientras No Cueste Trabajo', 'artista_id' => 7, 'genero_id' => 2, 'anio_lanzamiento' => 2006, 'duracion' => '00:04:10', 'numero_reproducciones' => 430000000, 'created_at' => now(), 'updated_at' => now()],
            ['titulo' => 'Caminando por la vida', 'album' => 'Que el cielo espere sentao', 'artista_id' => 7, 'genero_id' => 2, 'anio_lanzamiento' => 2005, 'duracion' => '00:03:50', 'numero_reproducciones' => 480000000, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
