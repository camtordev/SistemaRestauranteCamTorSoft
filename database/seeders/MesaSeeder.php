<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MesaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mesas = [
            ['numero' => '1', 'capacidad' => 4, 'zona' => 'interior', 'estado' => 'libre'],
            ['numero' => '2', 'capacidad' => 4, 'zona' => 'interior', 'estado' => 'libre'],
            ['numero' => '3', 'capacidad' => 6, 'zona' => 'interior', 'estado' => 'libre'],
            ['numero' => '4', 'capacidad' => 2, 'zona' => 'interior', 'estado' => 'libre'],
            ['numero' => '5', 'capacidad' => 8, 'zona' => 'interior', 'estado' => 'libre'],
            ['numero' => '6', 'capacidad' => 4, 'zona' => 'exterior', 'estado' => 'libre'],
            ['numero' => '7', 'capacidad' => 4, 'zona' => 'exterior', 'estado' => 'libre'],
            ['numero' => '8', 'capacidad' => 6, 'zona' => 'exterior', 'estado' => 'libre'],
            ['numero' => 'B1', 'capacidad' => 2, 'zona' => 'bar', 'estado' => 'libre'],
            ['numero' => 'B2', 'capacidad' => 2, 'zona' => 'bar', 'estado' => 'libre'],
        ];

        foreach ($mesas as $mesa) {
            \App\Models\Mesa::updateOrCreate(
                ['numero' => $mesa['numero']],
                $mesa
            );
        }
    }
}
