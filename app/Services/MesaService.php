<?php

namespace App\Services;

use App\Models\Mesa;
use App\Repositories\Interfaces\MesaRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class MesaService
{
    public function __construct(
        private MesaRepositoryInterface $mesaRepository
    ) {}

    public function getAll(): Collection
    {
        return $this->mesaRepository->getAll();
    }

    public function findById(int $id): ?Mesa
    {
        return $this->mesaRepository->findById($id);
    }

    public function getLibres(): Collection
    {
        return $this->mesaRepository->getLibres();
    }

    public function getByZona(string $zona): Collection
    {
        return $this->mesaRepository->getByZona($zona);
    }

    public function create(array $data): Mesa
    {
        $data['estado'] = $data['estado'] ?? Mesa::ESTADO_LIBRE;
        return $this->mesaRepository->create($data);
    }

    public function update(Mesa $mesa, array $data): Mesa
    {
        return $this->mesaRepository->update($mesa, $data);
    }

    public function delete(Mesa $mesa): bool
    {
        if (!$mesa->estaLibre()) {
            throw new \Exception('No se puede eliminar una mesa que no está libre.');
        }
        return $this->mesaRepository->delete($mesa);
    }

    public function getEstadisticas(): array
    {
        $total = Mesa::count();
        $libres = Mesa::where('estado', Mesa::ESTADO_LIBRE)->count();
        $ocupadas = Mesa::where('estado', Mesa::ESTADO_OCUPADA)->count();
        $reservadas = Mesa::where('estado', Mesa::ESTADO_RESERVADA)->count();

        return [
            'total' => $total,
            'libres' => $libres,
            'ocupadas' => $ocupadas,
            'reservadas' => $reservadas,
        ];
    }
}