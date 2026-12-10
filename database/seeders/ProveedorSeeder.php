<?php

namespace Database\Seeders;

use App\Models\Proveedor;
use Illuminate\Database\Seeder;

class ProveedorSeeder extends Seeder
{
    public function run(): void
    {
        $proveedores = [
            ['nombre' => 'Distribuidora Alimenticia del Centro', 'telefono' => '0212-555-0101', 'email' => 'contacto@distrialimenticia.com', 'direccion' => 'Av. Industrial 123, Caracas', 'activo' => true],
            ['nombre' => 'Frutas y Verduras Frescas C.A.', 'telefono' => '0212-555-0202', 'email' => 'ventas@fyvfrescas.com', 'direccion' => 'Av. Sucre 456, Caracas', 'activo' => true],
            ['nombre' => 'Carniceria El Gaucho', 'telefono' => '0212-555-0303', 'email' => 'info@carniceriaelgaucho.com', 'direccion' => 'Calle 5 #45-67, Caracas', 'activo' => true],
            ['nombre' => 'Mariscos del Litoral', 'telefono' => '0212-555-0404', 'email' => 'pedidos@mariscoslitoral.com', 'direccion' => 'Av. Costanera 789, Caracas', 'activo' => true],
            ['nombre' => 'Lacteos Valle Alto', 'telefono' => '0212-555-0505', 'email' => 'comercial@lacteosvalle.com', 'direccion' => 'Zona Industrial, Caracas', 'activo' => true],
            ['nombre' => 'Bebidas y Licores Universal', 'telefono' => '0212-555-0606', 'email' => 'ventas@bebidasuniversal.com', 'direccion' => 'Av. Bolivar 321, Caracas', 'activo' => true],
        ];

        foreach ($proveedores as $prov) {
            Proveedor::updateOrCreate(
                ['nombre' => $prov['nombre']],
                $prov
            );
        }
    }
}