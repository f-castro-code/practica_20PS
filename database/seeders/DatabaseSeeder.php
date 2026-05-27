<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
public function run(): void
{
    // 1. Crear el usuario Administrador específico
    User::factory()->create([
        'name' => 'Omar Administrador',
        'email' => 'omarqm@tucorreo.com', // Laravel usa email por defecto, asumiremos este
        'password' => Hash::make('Omar411*'),
        'role' => 'admin',
    ]);

    // 2. Crear 4 usuarios de prueba con el Rol Usuario
    User::factory(4)->create([
        'role' => 'usuario',
    ]);
}
}
