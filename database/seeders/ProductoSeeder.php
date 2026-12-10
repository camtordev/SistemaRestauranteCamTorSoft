<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $categoriaIds = Categoria::pluck('id', 'nombre');

        $productos = [
            'Entradas' => [
                ['nombre' => 'Tequeños de Queso', 'descripcion' => '6 tequeños accompanied de salsa guacamoli', 'precio' => 8.50, 'disponible' => true],
                ['nombre' => 'Tabla de Quesos', 'descripcion' => 'Seleccion de quesos con frutas y nueces', 'precio' => 15.00, 'disponible' => true],
                ['nombre' => 'Croquetas de Jamon', 'descripcion' => '8 croquetas accompanied de mayonesa', 'precio' => 9.00, 'disponible' => true],
                ['nombre' => 'Carpaccio de Res', 'descripcion' => 'Finas laminas con rucula y parmesano', 'precio' => 14.00, 'disponible' => true],
            ],
            'Caldos y Sopas' => [
                ['nombre' => 'Sopa de Pollo', 'descripcion' => 'Con fideos y verduras', 'precio' => 6.00, 'disponible' => true],
                ['nombre' => 'Sopa de Mari', 'descripcion' => 'Con mariscos y azafran', 'precio' => 9.00, 'disponible' => true],
                ['nombre' => 'Sopa de Res', 'descripcion' => 'Con vegetales y pidio', 'precio' => 8.00, 'disponible' => true],
            ],
            'Ensaladas' => [
                ['nombre' => 'Ensalada Cesar', 'descripcion' => 'Lechuga romana, crutones, parmesano', 'precio' => 10.00, 'disponible' => true],
                ['nombre' => 'Ensalada de Atun', 'descripcion' => 'Atun, huevo, aguacate, tomate', 'precio' => 12.00, 'disponible' => true],
                ['nombre' => 'Ensalada de Quinoa', 'descripcion' => 'Quinoa, aguacate, cherry tomatoes', 'precio' => 11.00, 'disponible' => true],
            ],
            'Platos Fuertes' => [
                ['nombre' => 'Rice and Beans', 'descripcion' => 'Arroz con frijoles y carne seca', 'precio' => 12.00, 'disponible' => true],
                ['nombre' => 'Pabellon Criollo', 'descripcion' => 'Rice, black beans, shredded beef, plantain', 'precio' => 14.00, 'disponible' => true],
                ['nombre' => 'Mondongo', 'descripcion' => 'Sopa de mondongo con verduras', 'precio' => 11.00, 'disponible' => true],
            ],
            'Pastas' => [
                ['nombre' => 'Espagueti a la Bolognesa', 'descripcion' => 'Salsa boloñesa casera', 'precio' => 13.00, 'disponible' => true],
                ['nombre' => 'Fettuccine Alfredo', 'descripcion' => 'Salsa cremosa de queso', 'precio' => 14.00, 'disponible' => true],
                ['nombre' => 'Ravioles de Ricotta', 'descripcion' => 'Rellenos de ricotta con salsa tomate', 'precio' => 15.00, 'disponible' => true],
            ],
            'Carnes' => [
                ['nombre' => 'Rib Eye 400g', 'descripcion' => 'A la parrilla con chimichurri', 'precio' => 28.00, 'disponible' => true],
                ['nombre' => 'Sirloin 300g', 'descripcion' => 'Jugoso y a tu gusto', 'precio' => 24.00, 'disponible' => true],
                ['nombre' => 'T Bone 500g', 'descripcion' => 'Clasico cuts for sharing', 'precio' => 32.00, 'disponible' => true],
                ['nombre' => 'Churrasco', 'descripcion' => 'Corte Argentino con ensalada', 'precio' => 26.00, 'disponible' => true],
            ],
            'Pollo' => [
                ['nombre' => 'Pollo a la Plancha', 'descripcion' => 'Pechuga con ensalada', 'precio' => 16.00, 'disponible' => true],
                ['nombre' => 'Pollo Frito', 'descripcion' => 'Crujiente con papas fritas', 'precio' => 14.00, 'disponible' => true],
                ['nombre' => 'Chicken Parmesan', 'descripcion' => 'Con espagueti y salsa', 'precio' => 17.00, 'disponible' => true],
            ],
            'Pescados y Mariscos' => [
                ['nombre' => 'Pargo Rojo Entera', 'descripcion' => 'Frita o al horno', 'precio' => 25.00, 'disponible' => true],
                ['nombre' => 'Camarones al Ajillo', 'descripcion' => '12 camarones con arroz', 'precio' => 22.00, 'disponible' => true],
                ['nombre' => 'Paella de Mariscos', 'descripcion' => 'Para 2 personas', 'precio' => 35.00, 'disponible' => true],
                ['nombre' => 'Fish and Chips', 'descripcion' => 'Basa empanizada con papas', 'precio' => 16.00, 'disponible' => true],
            ],
            'Bebidas Frias' => [
                ['nombre' => 'Limonada Natural', 'descripcion' => 'Con hielo y menta', 'precio' => 3.50, 'disponible' => true],
                ['nombre' => 'Jugo de Naranja', 'descripcion' => 'Natural y fresco', 'precio' => 4.00, 'disponible' => true],
                ['nombre' => 'Coca Cola / Pepsi', 'descripcion' => 'Lata 355ml', 'precio' => 2.00, 'disponible' => true],
                ['nombre' => 'Malteada de Chocolate', 'descripcion' => 'Crema y chocolate', 'precio' => 6.00, 'disponible' => true],
                ['nombre' => 'Agua Mineral', 'descripcion' => 'Con gas / sin gas', 'precio' => 2.50, 'disponible' => true],
            ],
            'Bebidas Calientes' => [
                ['nombre' => 'Cafe Negro', 'descripcion' => 'Americano pequeno', 'precio' => 2.50, 'disponible' => true],
                ['nombre' => 'Cappuccino', 'descripcion' => 'Con espuma de leche', 'precio' => 4.00, 'disponible' => true],
                ['nombre' => 'Te de Manzanilla', 'descripcion' => 'Con miel y limon', 'precio' => 3.00, 'disponible' => true],
                ['nombre' => 'Chocolate Caliente', 'descripcion' => 'Con crema', 'precio' => 4.50, 'disponible' => true],
            ],
            'Postres' => [
                ['nombre' => 'Tres Leches', 'descripcion' => 'Bizcocho remojado en tres leches', 'precio' => 7.00, 'disponible' => true],
                ['nombre' => 'Tiramisu', 'descripcion' => 'Clasico italiano', 'precio' => 8.00, 'disponible' => true],
                ['nombre' => 'Helado de Vainilla', 'descripcion' => '2 bolas con coulis', 'precio' => 5.00, 'disponible' => true],
                ['nombre' => 'Cheesecake', 'descripcion' => 'New York style', 'precio' => 8.50, 'disponible' => true],
                ['nombre' => 'Brownie con Helado', 'descripcion' => 'Tibio con bola de vainilla', 'precio' => 7.50, 'disponible' => true],
            ],
            'Aperitivos' => [
                ['nombre' => 'Papas Fritas', 'descripcion' => 'Con ketchup', 'precio' => 4.00, 'disponible' => true],
                ['nombre' => 'Onion Rings', 'descripcion' => 'Crujientes aros', 'precio' => 5.00, 'disponible' => true],
                ['nombre' => 'Alitas Buffalo', 'descripcion' => '6 alitas picantes', 'precio' => 9.00, 'disponible' => true],
                ['nombre' => 'Guacamole con Totopos', 'descripcion' => 'Casero y fresco', 'precio' => 7.00, 'disponible' => true],
            ],
        ];

        foreach ($productos as $categoriaNombre => $items) {
            if (!isset($categoriaIds[$categoriaNombre])) {
                continue;
            }

            $categoriaId = $categoriaIds[$categoriaNombre];

            foreach ($items as $producto) {
                Producto::updateOrCreate(
                    ['nombre' => $producto['nombre']],
                    [
                        'categoria_id' => $categoriaId,
                        'nombre' => $producto['nombre'],
                        'descripcion' => $producto['descripcion'],
                        'precio' => $producto['precio'],
                        'disponible' => $producto['disponible'],
                    ]
                );
            }
        }
    }
}