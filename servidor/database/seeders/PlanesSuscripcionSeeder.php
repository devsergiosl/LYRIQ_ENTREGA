<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlanesSuscripcionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('planes_suscripcion')->insert([
            ['nombre' => 'Básico', 'precio' => 5.99, 'duracion' => 30, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Estándar', 'precio' => 9.99, 'duracion' => 30, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Premium', 'precio' => 14.99, 'duracion' => 30, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Familiar', 'precio' => 19.99, 'duracion' => 30, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
