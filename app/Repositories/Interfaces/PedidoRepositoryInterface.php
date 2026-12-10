<?php

namespace App\Repositories\Interfaces;

use App\Models\Pedido;
use Illuminate\Database\Eloquent\Collection;

interface PedidoRepositoryInterface
{
    public function getAll(): Collection;
    public function findById(int $id): ?Pedido;
    public function getByMesa(int $mesaId): Collection;
    public function getActivos(): Collection;
    public function getByUser(int $userId): Collection;
    public function getByEstado(string $estado): Collection;
    public function create(array $data): Pedido;
    public function update(Pedido $pedido, array $data): Pedido;
    public function delete(Pedido $pedido): bool;
    public function filtrar(array $filters): Collection;
    public function historial(array $filters): Collection;
}