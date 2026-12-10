<?php

namespace App\Repositories;

use App\Models\Pedido;
use App\Repositories\Interfaces\PedidoRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class PedidoRepository implements PedidoRepositoryInterface
{
    public function getAll(): Collection
    {
        return Pedido::with(['mesa', 'user'])->orderBy('created_at', 'desc')->get();
    }

    public function findById(int $id): ?Pedido
    {
        return Pedido::with(['mesa', 'user', 'detalles.producto'])->find($id);
    }

    public function getByMesa(int $mesaId): Collection
    {
        return Pedido::where('mesa_id', $mesaId)
            ->with(['mesa', 'user', 'detalles.producto'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getActivos(): Collection
    {
        return Pedido::whereIn('estado', [
            Pedido::ESTADO_PENDIENTE,
            Pedido::ESTADO_EN_PREPARACION,
            Pedido::ESTADO_LISTO_SERVIR,
            Pedido::ESTADO_PENDIENTE_PAGO,
        ])
            ->with(['mesa', 'user'])
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public function getByUser(int $userId): Collection
    {
        return Pedido::where('user_id', $userId)
            ->with(['mesa', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getByEstado(string $estado): Collection
    {
        return Pedido::where('estado', $estado)
            ->with(['mesa', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function create(array $data): Pedido
    {
        return Pedido::create($data);
    }

    public function update(Pedido $pedido, array $data): Pedido
    {
        $pedido->update($data);
        return $pedido->fresh();
    }

    public function delete(Pedido $pedido): bool
    {
        return $pedido->delete();
    }

    public function filtrar(array $filters): Collection
    {
        $query = Pedido::with(['mesa', 'user']);

        if (!empty($filters['estado'])) {
            $query->where('estado', $filters['estado']);
        }

        if (!empty($filters['mesa_id'])) {
            $query->where('mesa_id', $filters['mesa_id']);
        }

        if (!empty($filters['fecha'])) {
            $query->whereDate('created_at', $filters['fecha']);
        }

        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function historial(array $filters): Collection
    {
        $query = Pedido::with(['mesa', 'user', 'detalles.producto']);

        if (!empty($filters['fecha_inicio'])) {
            $query->whereDate('created_at', '>=', $filters['fecha_inicio']);
        }

        if (!empty($filters['fecha_fin'])) {
            $query->whereDate('created_at', '<=', $filters['fecha_fin']);
        }

        if (!empty($filters['estado'])) {
            $query->where('estado', $filters['estado']);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }
}