<?php

namespace App\Repositories;

use App\Models\Producto;
use App\Repositories\Interfaces\MenuRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class MenuRepository implements MenuRepositoryInterface
{
    public function getAll(): Collection
    {
        return Producto::with('categoria')->orderBy('nombre')->get();
    }

    public function getAllWithCategoria(): Collection
    {
        return Producto::with('categoria')->orderBy('categoria_id')->orderBy('nombre')->get();
    }

    public function findById(int $id): ?Producto
    {
        return Producto::find($id);
    }

    public function getByCategoria(int $categoriaId): Collection
    {
        return Producto::where('categoria_id', $categoriaId)->orderBy('nombre')->get();
    }

    public function getDisponibles(): Collection
    {
        return Producto::with('categoria')
            ->where('disponible', true)
            ->orderBy('categoria_id')
            ->orderBy('nombre')
            ->get();
    }

    public function create(array $data): Producto
    {
        return Producto::create($data);
    }

    public function update(Producto $producto, array $data): Producto
    {
        $producto->update($data);
        return $producto->fresh();
    }

    public function delete(Producto $producto): bool
    {
        return $producto->delete();
    }
}