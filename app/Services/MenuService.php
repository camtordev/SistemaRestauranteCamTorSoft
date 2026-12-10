<?php

namespace App\Services;

use App\Models\Categoria;
use App\Models\Producto;
use App\Repositories\Interfaces\MenuRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class MenuService
{
    public function __construct(
        private MenuRepositoryInterface $menuRepository
    ) {}

    public function getAll(): Collection
    {
        return $this->menuRepository->getAll();
    }

    public function getAllWithCategoria(): Collection
    {
        return $this->menuRepository->getAllWithCategoria();
    }

    public function findById(int $id): ?Producto
    {
        return $this->menuRepository->findById($id);
    }

    public function getByCategoria(int $categoriaId): Collection
    {
        return $this->menuRepository->getByCategoria($categoriaId);
    }

    public function getDisponibles(): Collection
    {
        return $this->menuRepository->getDisponibles();
    }

    public function getCategoriasActivas(): Collection
    {
        return Categoria::where('active', true)->orderBy('orden')->orderBy('nombre')->get();
    }

    public function getCategoriasConProductosDisponibles(): Collection
    {
        return Categoria::where('active', true)
            ->with(['productos' => function ($query) {
                $query->where('disponible', true)->orderBy('nombre');
            }])
            ->orderBy('orden')
            ->orderBy('nombre')
            ->get();
    }

    public function create(array $data): Producto
    {
        $data['disponible'] = $data['disponible'] ?? true;
        return $this->menuRepository->create($data);
    }

    public function update(Producto $producto, array $data): Producto
    {
        return $this->menuRepository->update($producto, $data);
    }

    public function delete(Producto $producto): bool
    {
        return $this->menuRepository->delete($producto);
    }

    public function toggleDisponibilidad(Producto $producto): void
    {
        $producto->toggleDisponibilidad();
    }
}