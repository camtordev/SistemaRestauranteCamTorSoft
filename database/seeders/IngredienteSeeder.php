<?php

namespace Database\Seeders;

use App\Models\Ingrediente;
use App\Models\Proveedor;
use Illuminate\Database\Seeder;

class IngredienteSeeder extends Seeder
{
    public function run(): void
    {
        $proveedores = Proveedor::pluck('id', 'nombre');

        $ingredientes = [
            ['nombre' => 'Carne de Res (kg)', 'unidad_medida' => 'kg', 'stock_actual' => 25.0, 'stock_minimo' => 10.0, 'precio_unitario' => 12.50],
            ['nombre' => 'Pechuga de Pollo (kg)', 'unidad_medida' => 'kg', 'stock_actual' => 20.0, 'stock_minimo' => 8.0, 'precio_unitario' => 8.00],
            ['nombre' => 'Arroz (kg)', 'unidad_medida' => 'kg', 'stock_actual' => 50.0, 'stock_minimo' => 15.0, 'precio_unitario' => 2.50],
            ['nombre' => 'Frijoles Negros (kg)', 'unidad_medida' => 'kg', 'stock_actual' => 30.0, 'stock_minimo' => 10.0, 'precio_unitario' => 3.00],
            ['nombre' => 'Papas (kg)', 'unidad_medida' => 'kg', 'stock_actual' => 40.0, 'stock_minimo' => 15.0, 'precio_unitario' => 1.80],
            ['nombre' => 'Cebolla (kg)', 'unidad_medida' => 'kg', 'stock_actual' => 15.0, 'stock_minimo' => 5.0, 'precio_unitario' => 2.20],
            ['nombre' => 'Tomate (kg)', 'unidad_medida' => 'kg', 'stock_actual' => 12.0, 'stock_minimo' => 5.0, 'precio_unitario' => 2.80],
            ['nombre' => 'Ajo (kg)', 'unidad_medida' => 'kg', 'stock_actual' => 5.0, 'stock_minimo' => 2.0, 'precio_unitario' => 6.00],
            ['nombre' => 'Queso parmesano (kg)', 'unidad_medida' => 'kg', 'stock_actual' => 4.0, 'stock_minimo' => 1.5, 'precio_unitario' => 18.00],
            ['nombre' => 'Leche (lt)', 'unidad_medida' => 'lt', 'stock_actual' => 30.0, 'stock_minimo' => 10.0, 'precio_unitario' => 1.50],
            ['nombre' => 'Huevos (doc)', 'unidad_medida' => 'pieza', 'stock_actual' => 20.0, 'stock_minimo' => 8.0, 'precio_unitario' => 4.50],
            ['nombre' => 'Pollo Entero (kg)', 'unidad_medida' => 'kg', 'stock_actual' => 15.0, 'stock_minimo' => 5.0, 'precio_unitario' => 6.50],
            ['nombre' => 'Pescado Blanco (kg)', 'unidad_medida' => 'kg', 'stock_actual' => 8.0, 'stock_minimo' => 3.0, 'precio_unitario' => 14.00],
            ['nombre' => 'Camarones (kg)', 'unidad_medida' => 'kg', 'stock_actual' => 5.0, 'stock_minimo' => 2.0, 'precio_unitario' => 22.00],
            ['nombre' => 'Pasta Seca (kg)', 'unidad_medida' => 'kg', 'stock_actual' => 20.0, 'stock_minimo' => 8.0, 'precio_unitario' => 4.00],
            ['nombre' => 'Harina de Trigo (kg)', 'unidad_medida' => 'kg', 'stock_actual' => 35.0, 'stock_minimo' => 10.0, 'precio_unitario' => 2.00],
            ['nombre' => 'Aceite Vegetal (lt)', 'unidad_medida' => 'lt', 'stock_actual' => 20.0, 'stock_minimo' => 8.0, 'precio_unitario' => 3.50],
            ['nombre' => 'Manteca (kg)', 'unidad_medida' => 'kg', 'stock_actual' => 10.0, 'stock_minimo' => 3.0, 'precio_unitario' => 5.00],
            ['nombre' => 'Azucar (kg)', 'unidad_medida' => 'kg', 'stock_actual' => 25.0, 'stock_minimo' => 10.0, 'precio_unitario' => 1.80],
            ['nombre' => 'Sal (kg)', 'unidad_medida' => 'kg', 'stock_actual' => 15.0, 'stock_minimo' => 5.0, 'precio_unitario' => 0.80],
            ['nombre' => 'Especias Varias (paq)', 'unidad_medida' => 'pieza', 'stock_actual' => 12.0, 'stock_minimo' => 4.0, 'precio_unitario' => 5.50],
            ['nombre' => 'Limon (kg)', 'unidad_medida' => 'kg', 'stock_actual' => 8.0, 'stock_minimo' => 3.0, 'precio_unitario' => 2.00],
            ['nombre' => 'Aguacate (kg)', 'unidad_medida' => 'kg', 'stock_actual' => 6.0, 'stock_minimo' => 3.0, 'precio_unitario' => 4.50],
            ['nombre' => 'Pan para Hamburguesas (paq)', 'unidad_medida' => 'pieza', 'stock_actual' => 15.0, 'stock_minimo' => 5.0, 'precio_unitario' => 3.00],
            ['nombre' => 'Gaseosas (uni)', 'unidad_medida' => 'pieza', 'stock_actual' => 48.0, 'stock_minimo' => 20.0, 'precio_unitario' => 1.50],
        ];

        foreach ($ingredientes as $ing) {
            $created = Ingrediente::updateOrCreate(
                ['nombre' => $ing['nombre']],
                $ing
            );

            $randomProveedores = $proveedores->random(min(2, $proveedores->count()));
            $syncData = [];
            foreach ($randomProveedores as $provNombre) {
                $syncData[$provNombre] = [
                    'precio_compra' => $ing['precio_unitario'] * 0.7,
                    'tiempo_entrega_dias' => rand(1, 5),
                ];
            }
            $created->proveedores()->sync($syncData);
        }
    }
}