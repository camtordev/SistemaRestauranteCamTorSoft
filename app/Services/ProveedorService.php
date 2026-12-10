<?php

namespace App\Services;

use App\Models\Proveedor;
use App\Repositories\Interfaces\ProveedorRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ProveedorService
{
    public function __construct(
        private ProveedorRepositoryInterface $proveedorRepository
    ) {}

    public function all(): Collection
    {
        return $this->proveedorRepository->all();
    }

    public function find(int $id): ?Proveedor
    {
        return $this->proveedorRepository->find($id);
    }

    public function crear(array $data): Proveedor
    {
        return $this->proveedorRepository->create($data);
    }

    public function actualizar(Proveedor $proveedor, array $data): Proveedor
    {
        return $this->proveedorRepository->update($proveedor, $data);
    }

    public function eliminar(int $id): bool
    {
        return $this->proveedorRepository->delete($id);
    }

    public function activos(): Collection
    {
        return $this->proveedorRepository->activos();
    }

    public function buscar(string $query): Collection
    {
        return $this->proveedorRepository->buscar($query);
    }
}