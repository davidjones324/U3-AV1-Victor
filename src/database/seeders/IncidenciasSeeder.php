<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IncidenciasSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('incidencias')->insert([
            [
                'equipamiento_id' => 1,
                'user_id' => 1,
                'titulo' => 'El proyector no enciende',
                'descripcion' => 'El proyector del Aula 101 no responde al botón de encendido.',
                'estado' => 'abierta',
                'fecha_reporte' => now()
            ]
        ]);
    }
}
