<?php

namespace App\Repositories\Interfaces;

use App\Models\Ingrediente;
use Illuminate\Database\Eloquent\Collection;

interface IngredienteRepositoryInterface
{
    public function all(): Collection;
    public function find(int $id): ?Ingrediente;
    public function create(array $data): Ingrediente;
    public function update(Ingrediente $ingrediente, array $data): Ingrediente;
    public function delete(int $id): bool;
    public function getBajoStock(): Collection;
    public function buscar(string $query): Collection;
}