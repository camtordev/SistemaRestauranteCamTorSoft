<?php

namespace App\Repositories\Interfaces;

use App\Models\Producto;
use Illuminate\Database\Eloquent\Collection;

interface MenuRepositoryInterface
{
    public function getAll(): Collection;
    public function getAllWithCategoria(): Collection;
    public function findById(int $id): ?Producto;
    public function getByCategoria(int $categoriaId): Collection;
    public function getDisponibles(): Collection;
    public function create(array $data): Producto;
    public function update(Producto $producto, array $data): Producto;
    public function delete(Producto $producto): bool;
}