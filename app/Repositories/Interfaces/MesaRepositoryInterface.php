<?php

namespace App\Repositories\Interfaces;

use App\Models\Mesa;
use Illuminate\Database\Eloquent\Collection;

interface MesaRepositoryInterface
{
    public function getAll(): Collection;
    public function findById(int $id): ?Mesa;
    public function getLibres(): Collection;
    public function getByZona(string $zona): Collection;
    public function create(array $data): Mesa;
    public function update(Mesa $mesa, array $data): Mesa;
    public function delete(Mesa $mesa): bool;
}