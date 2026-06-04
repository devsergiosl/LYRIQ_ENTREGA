<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('users')->insert([
            [
                'name' => 'Administrador',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('12345'),
                'email_verified_at' => now(),
                'rol' => 'admin',
                'fecha_registro' => now(),
                'plan_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Usuario',
                'email' => 'usuario@gmail.com',
                'password' => Hash::make('12345'),
                'email_verified_at' => now(),
                'rol' => 'usuario',
                'fecha_registro' => now(),
                'plan_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}