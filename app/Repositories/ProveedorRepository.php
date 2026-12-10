<?php

namespace App\Repositories;

use App\Models\Proveedor;
use App\Repositories\Interfaces\ProveedorRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ProveedorRepository implements ProveedorRepositoryInterface
{
    public function all(): Collection
    {
        return Proveedor::orderBy('nombre')->get();
    }

    public function find(int $id): ?Proveedor
    {
        return Proveedor::find($id);
    }

    public function create(array $data): Proveedor
    {
        return Proveedor::create($data);
    }

    public function update(Proveedor $proveedor, array $data): Proveedor
    {
        $proveedor->update($data);
        return $proveedor->fresh();
    }

    public function delete(int $id): bool
    {
        return Proveedor::destroy($id) > 0;
    }

    public function activos(): Collection
    {
        return Proveedor::where('activo', true)->orderBy('nombre')->get();
    }

    public function buscar(string $query): Collection
    {
        return Proveedor::where('nombre', 'ilike', '%' . $query . '%')
            ->orderBy('nombre')
            ->get();
    }
}