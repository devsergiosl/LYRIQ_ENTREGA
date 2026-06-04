<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenerosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('generos')->insert([
            ['nombre' => 'Rock', 'descripcion' => 'Género con guitarras eléctricas', 'subgenero' => 'Hard Rock', 'origen' => 'EE.UU.', 'popularidad' => 90, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Pop', 'descripcion' => 'Música comercial y pegadiza', 'subgenero' => 'Synthpop', 'origen' => 'Reino Unido', 'popularidad' => 95, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Jazz', 'descripcion' => 'Música improvisada', 'subgenero' => 'Bebop', 'origen' => 'EE.UU.', 'popularidad' => 80, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Hip-Hop', 'descripcion' => 'Rap y ritmos urbanos', 'subgenero' => 'Trap', 'origen' => 'EE.UU.', 'popularidad' => 85, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Reggaetón', 'descripcion' => 'Fusión de reggae y hip-hop', 'subgenero' => 'Dembow', 'origen' => 'Puerto Rico', 'popularidad' => 88, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Electrónica', 'descripcion' => 'Música generada digitalmente', 'subgenero' => 'House', 'origen' => 'Europa', 'popularidad' => 92, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}