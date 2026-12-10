<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            ['nombre' => 'Entradas', 'descripcion' => 'Para compartir antes del plato principal', 'orden' => 1, 'active' => true],
            ['nombre' => 'Caldos y Sopas', 'descripcion' => 'Caldos calentitos y reconfortantes', 'orden' => 2, 'active' => true],
            ['nombre' => 'Ensaladas', 'descripcion' => 'Frescas y saludables', 'orden' => 3, 'active' => true],
            ['nombre' => 'Platos Fuertes', 'descripcion' => 'Principales del dia', 'orden' => 4, 'active' => true],
            ['nombre' => 'Pastas', 'descripcion' => 'Italianas y frescas', 'orden' => 5, 'active' => true],
            ['nombre' => 'Carnes', 'descripcion' => 'Cortes selectos a la parrilla', 'orden' => 6, 'active' => true],
            ['nombre' => 'Pollo', 'descripcion' => 'Preparaciones con pollo', 'orden' => 7, 'active' => true],
            ['nombre' => 'Pescados y Mariscos', 'descripcion' => 'Del mar a tu mesa', 'orden' => 8, 'active' => true],
            ['nombre' => 'Bebidas Frias', 'descripcion' => 'Refrescante y delicioso', 'orden' => 9, 'active' => true],
            ['nombre' => 'Bebidas Calientes', 'descripcion' => 'Cafes y tes', 'orden' => 10, 'active' => true],
            ['nombre' => 'Postres', 'descripcion' => 'Dulce final', 'orden' => 11, 'active' => true],
            ['nombre' => 'Aperitivos', 'descripcion' => 'Para picar entre comidas', 'orden' => 12, 'active' => true],
        ];

        foreach ($categorias as $cat) {
            Categoria::updateOrCreate(
                ['nombre' => $cat['nombre']],
                $cat
            );
        }
    }
}