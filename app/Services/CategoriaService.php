<?php

namespace App\Services;

use App\Models\Categoria;
use App\Repositories\Interfaces\CategoriaRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class CategoriaService
{
    public function __construct(
        private CategoriaRepositoryInterface $categoriaRepository
    ) {}

    public function getAll(): Collection
    {
        return $this->categoriaRepository->getAll();
    }

    public function getAllWithProductos(): Collection
    {
        return Categoria::with('productos')->orderBy('orden')->orderBy('nombre')->get();
    }

    public function findById(int $id): ?Categoria
    {
        return $this->categoriaRepository->findById($id);
    }

    public function create(array $data): Categoria
    {
        return $this->categoriaRepository->create($data);
    }

    public function update(Categoria $categoria, array $data): Categoria
    {
        return $this->categoriaRepository->update($categoria, $data);
    }

    public function delete(Categoria $categoria): bool
    {
        return $this->categoriaRepository->delete($categoria);
    }
}