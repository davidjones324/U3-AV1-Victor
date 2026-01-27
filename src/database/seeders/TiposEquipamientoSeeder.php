<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TiposEquipamientoSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tipos_equipamiento')->insert([
            ['nombre' => 'Proyector', 'descripcion' => 'Proyector de vídeo HD'],
            ['nombre' => 'PC', 'descripcion' => 'Ordenador de sobremesa'],
            ['nombre' => 'Pizarra Digital', 'descripcion' => 'Pizarra interactiva táctil']
        ]);
    }
}
