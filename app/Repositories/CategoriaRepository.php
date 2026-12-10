<?php

namespace App\Repositories;

use App\Models\Categoria;
use App\Repositories\Interfaces\CategoriaRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class CategoriaRepository implements CategoriaRepositoryInterface
{
    public function getAll(): Collection
    {
        return Categoria::orderBy('orden')->orderBy('nombre')->get();
    }

    public function getAllActive(): Collection
    {
        return Categoria::where('active', true)->orderBy('orden')->orderBy('nombre')->get();
    }

    public function findById(int $id): ?Categoria
    {
        return Categoria::find($id);
    }

    public function create(array $data): Categoria
    {
        return Categoria::create($data);
    }

    public function update(Categoria $categoria, array $data): Categoria
    {
        $categoria->update($data);
        return $categoria->fresh();
    }

    public function delete(Categoria $categoria): bool
    {
        return $categoria->delete();
    }
}