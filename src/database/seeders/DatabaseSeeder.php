<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
   public function run(): void
{
    // Crear usuario necesario para incidencias
    \App\Models\User::factory()->create([
        'name' => 'Usuario de prueba',
        'email' => 'test@example.com',
    ]);

    $this->call([
        AulasSeeder::class,
        TiposEquipamientoSeeder::class,
        EquipamientosSeeder::class,
        IncidenciasSeeder::class,
    ]);
}
}