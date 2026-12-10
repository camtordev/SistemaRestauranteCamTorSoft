<?php

namespace App\Repositories\Interfaces;

use App\Models\Proveedor;
use Illuminate\Database\Eloquent\Collection;

interface ProveedorRepositoryInterface
{
    public function all(): Collection;
    public function find(int $id): ?Proveedor;
    public function create(array $data): Proveedor;
    public function update(Proveedor $proveedor, array $data): Proveedor;
    public function delete(int $id): bool;
    public function activos(): Collection;
    public function buscar(string $query): Collection;
}