<?php

namespace App\Repositories\Interfaces;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Collection;

interface CategoriaRepositoryInterface
{
    public function getAll(): Collection;
    public function getAllActive(): Collection;
    public function findById(int $id): ?Categoria;
    public function create(array $data): Categoria;
    public function update(Categoria $categoria, array $data): Categoria;
    public function delete(Categoria $categoria): bool;
}