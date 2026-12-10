<?php

namespace Tests\Unit;

use App\Models\Pedido;
use App\Models\PedidoDetalle;
use App\Models\Producto;
use App\Models\Mesa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PedidoTest extends TestCase
{
    use RefreshDatabase;

    public function test_pedido_calcula_totales_correctamente(): void
    {
        $mesa = Mesa::create([
            'numero' => '99',
            'capacidad' => 4,
            'zona' => 'interior',
            'estado' => 'libre',
        ]);

        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'role' => 'mesero',
            'active' => true,
        ]);

        $categoria = \App\Models\Categoria::create([
            'nombre' => 'Test Categoria',
            'orden' => 1,
            'active' => true,
        ]);

        $producto = Producto::create([
            'categoria_id' => $categoria->id,
            'nombre' => 'Test Product',
            'precio' => 10.00,
            'disponible' => true,
        ]);

        $pedido = Pedido::create([
            'mesa_id' => $mesa->id,
            'user_id' => $user->id,
            'estado' => Pedido::ESTADO_PENDIENTE,
        ]);

        PedidoDetalle::create([
            'pedido_id' => $pedido->id,
            'producto_id' => $producto->id,
            'cantidad' => 2,
            'precio_unit' => 10.00,
            'estado_cocina' => PedidoDetalle::ESTADO_PENDIENTE,
        ]);

        $pedido->load('detalles');
        $pedido->calcularTotales();

        $this->assertEquals(20.00, $pedido->subtotal);
        $this->assertEquals(2.60, $pedido->impuesto);
        $this->assertEquals(22.60, $pedido->total);
    }

    public function test_pedido_cambia_estado_correctamente(): void
    {
        $mesa = Mesa::create([
            'numero' => '100',
            'capacidad' => 4,
            'zona' => 'interior',
            'estado' => 'libre',
        ]);

        $user = User::create([
            'name' => 'Test User 2',
            'email' => 'test2@example.com',
            'password' => bcrypt('password'),
            'role' => 'mesero',
            'active' => true,
        ]);

        $pedido = Pedido::create([
            'mesa_id' => $mesa->id,
            'user_id' => $user->id,
            'estado' => Pedido::ESTADO_PENDIENTE,
            'subtotal' => 0,
            'impuesto' => 0,
            'total' => 0,
        ]);

        $this->assertEquals(Pedido::ESTADO_PENDIENTE, $pedido->estado);

        $pedido->marcarEnPreparacion();
        $this->assertEquals(Pedido::ESTADO_EN_PREPARACION, $pedido->fresh()->estado);

        $pedido->marcarListoServir();
        $this->assertEquals(Pedido::ESTADO_LISTO_SERVIR, $pedido->fresh()->estado);

        $pedido->marcarPendientePago();
        $this->assertEquals(Pedido::ESTADO_PENDIENTE_PAGO, $pedido->fresh()->estado);

        $pedido->marcarCompletado();
        $this->assertEquals(Pedido::ESTADO_COMPLETADO, $pedido->fresh()->estado);
    }

    public function test_mesa_cambia_estado_correctamente(): void
    {
        $mesa = Mesa::create([
            'numero' => '101',
            'capacidad' => 4,
            'zona' => 'interior',
            'estado' => 'libre',
        ]);

        $this->assertTrue($mesa->estaLibre());

        $mesa->marcarOcupada();
        $this->assertTrue($mesa->estaOcupada());

        $mesa->marcarLibre();
        $this->assertTrue($mesa->estaLibre());
    }
}