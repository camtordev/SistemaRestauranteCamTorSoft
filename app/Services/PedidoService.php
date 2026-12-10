<?php

namespace App\Services;

use App\Events\PedidoCreado;
use App\Events\PedidoEnviadoCocina;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\PedidoDetalle;
use App\Models\Producto;
use App\Repositories\Interfaces\PedidoRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class PedidoService
{
    public function __construct(
        private PedidoRepositoryInterface $pedidoRepository
    ) {}

    public function crearPedido(int $mesaId, int $userId, array $items, ?string $observaciones = null): Pedido
    {
        return DB::transaction(function () use ($mesaId, $userId, $items, $observaciones) {
            $mesa = Mesa::findOrFail($mesaId);

            if (!$mesa->estaLibre()) {
                throw new \Exception('La mesa seleccionada no est\u{00E1} libre.');
            }

            $pedido = $this->pedidoRepository->create([
                'mesa_id' => $mesaId,
                'user_id' => $userId,
                'estado' => Pedido::ESTADO_PENDIENTE,
                'observaciones' => $observaciones,
            ]);

            foreach ($items as $item) {
                $producto = Producto::findOrFail($item['producto_id']);

                PedidoDetalle::create([
                    'pedido_id' => $pedido->id,
                    'producto_id' => $producto->id,
                    'cantidad' => $item['cantidad'],
                    'precio_unit' => $producto->precio,
                    'observaciones' => $item['observaciones'] ?? null,
                    'estado_cocina' => PedidoDetalle::ESTADO_PENDIENTE,
                ]);
            }

            $pedido->load('detalles');
            $pedido->calcularTotales();
            $mesa->marcarOcupada();

            PedidoCreado::dispatch($pedido);

            return $pedido;
        });
    }

    public function actualizarPedido(Pedido $pedido, array $items, ?string $observaciones = null): Pedido
    {
        return DB::transaction(function () use ($pedido, $items, $observaciones) {
            if ($observaciones !== null) {
                $pedido->update(['observaciones' => $observaciones]);
            }

            if (!empty($items)) {
                $pedido->detalles()->delete();

                foreach ($items as $item) {
                    $producto = Producto::findOrFail($item['producto_id']);

                    PedidoDetalle::create([
                        'pedido_id' => $pedido->id,
                        'producto_id' => $producto->id,
                        'cantidad' => $item['cantidad'],
                        'precio_unit' => $producto->precio,
                        'observaciones' => $item['observaciones'] ?? null,
                        'estado_cocina' => PedidoDetalle::ESTADO_PENDIENTE,
                    ]);
                }
            }

            $pedido->load('detalles');
            $pedido->calcularTotales();

            return $pedido;
        });
    }

    public function enviarACocina(Pedido $pedido): void
    {
        if ($pedido->detalles->isEmpty()) {
            throw new \Exception('No se puede enviar un pedido sin productos.');
        }

        $pedido->marcarEnPreparacion();
        PedidoEnviadoCocina::dispatch($pedido);
    }

    public function cancelarPedido(Pedido $pedido): void
    {
        DB::transaction(function () use ($pedido) {
            $pedido->marcarCancelado();
            $pedido->mesa->marcarLibre();
        });
    }

    public function filtrar(array $filters): Collection
    {
        return $this->pedidoRepository->filtrar($filters);
    }

    public function historial(array $filters): Collection
    {
        return $this->pedidoRepository->historial($filters);
    }

    public function getActivos(): Collection
    {
        return $this->pedidoRepository->getActivos();
    }

    public function getByUser(int $userId): Collection
    {
        return $this->pedidoRepository->getByUser($userId);
    }
}
