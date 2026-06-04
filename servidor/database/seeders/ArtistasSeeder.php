<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ArtistasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('artistas')->insert([
            ['nombre' => 'Feid', 'nacionalidad' => 'Colombia', 'genero_id' => 5, 'discografica' => 'Universal Music', 'numero_albumes' => 6, 'seguidores' => 5000000, 'anos_activo' => 10, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Bad Bunny', 'nacionalidad' => 'Puerto Rico', 'genero_id' => 5, 'discografica' => 'Rimas Music', 'numero_albumes' => 5, 'seguidores' => 8000000, 'anos_activo' => 9, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Melendi', 'nacionalidad' => 'España', 'genero_id' => 2, 'discografica' => 'Warner Music', 'numero_albumes' => 9, 'seguidores' => 3000000, 'anos_activo' => 20, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Queen', 'nacionalidad' => 'Reino Unido', 'genero_id' => 1, 'discografica' => 'EMI', 'numero_albumes' => 15, 'seguidores' => 10000000, 'anos_activo' => 50, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Fito y Fitipaldis', 'nacionalidad' => 'España', 'genero_id' => 1, 'discografica' => 'Warner Music', 'numero_albumes' => 7, 'seguidores' => 2500000, 'anos_activo' => 25, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Juan Magan', 'nacionalidad' => 'España', 'genero_id' => 6, 'discografica' => 'Sony Music', 'numero_albumes' => 4, 'seguidores' => 2000000, 'anos_activo' => 15, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'El Canto del Loco', 'nacionalidad' => 'España', 'genero_id' => 1, 'discografica' => 'Sony BMG', 'numero_albumes' => 6, 'seguidores' => 2200000, 'anos_activo' => 12, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}