<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AulasSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('aulas')->insert([
            [
                'nombre' => 'Aula 101',
                'edificio' => 'A',
                'planta' => '1',
                'capacidad' => 30,
                'descripcion' => 'Aula con proyector y pizarra digital'
            ],
            [
                'nombre' => 'Aula 202',
                'edificio' => 'B',
                'planta' => '2',
                'capacidad' => 25,
                'descripcion' => 'Aula de informática'
            ]
        ]);
    }
}
