<?php

namespace App\Services;

use App\Models\Ingrediente;
use App\Repositories\Interfaces\IngredienteRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class IngredienteService
{
    public function __construct(
        private IngredienteRepositoryInterface $ingredienteRepository
    ) {}

    public function all(): Collection
    {
        return $this->ingredienteRepository->all();
    }

    public function find(int $id): ?Ingrediente
    {
        return $this->ingredienteRepository->find($id);
    }

    public function crear(array $data): Ingrediente
    {
        return $this->ingredienteRepository->create($data);
    }

    public function actualizar(Ingrediente $ingrediente, array $data): Ingrediente
    {
        return $this->ingredienteRepository->update($ingrediente, $data);
    }

    public function eliminar(int $id): bool
    {
        return $this->ingredienteRepository->delete($id);
    }

    public function getBajoStock(): Collection
    {
        return $this->ingredienteRepository->getBajoStock();
    }

    public function getDisponibles(): Collection
    {
        return Ingrediente::where('disponible', true)->orderBy('nombre')->get();
    }

    public function buscar(string $query): Collection
    {
        return $this->ingredienteRepository->buscar($query);
    }
}