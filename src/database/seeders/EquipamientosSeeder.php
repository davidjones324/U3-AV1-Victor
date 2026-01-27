<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EquipamientosSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('equipamientos')->insert([
            [
                'tipo_equipamiento_id' => 1,
                'aula_id' => 1,
                'marca' => 'Epson',
                'modelo' => 'X200',
                'numero_serie' => 'PRJ-001',
                'fecha_instalacion' => '2024-01-10',
                'estado' => 'operativo'
            ],
            [
                'tipo_equipamiento_id' => 2,
                'aula_id' => 2,
                'marca' => 'HP',
                'modelo' => 'EliteDesk 800',
                'numero_serie' => 'PC-12345',
                'fecha_instalacion' => '2024-02-15',
                'estado' => 'operativo'
            ]
        ]);
    }
}
