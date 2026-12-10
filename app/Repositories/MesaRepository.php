<?php

namespace App\Repositories;

use App\Models\Mesa;
use App\Repositories\Interfaces\MesaRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class MesaRepository implements MesaRepositoryInterface
{
    public function getAll(): Collection
    {
        return Mesa::orderBy('numero')->get();
    }

    public function findById(int $id): ?Mesa
    {
        return Mesa::find($id);
    }

    public function getLibres(): Collection
    {
        return Mesa::where('estado', Mesa::ESTADO_LIBRE)->orderBy('numero')->get();
    }

    public function getByZona(string $zona): Collection
    {
        return Mesa::where('zona', $zona)->orderBy('numero')->get();
    }

    public function create(array $data): Mesa
    {
        return Mesa::create($data);
    }

    public function update(Mesa $mesa, array $data): Mesa
    {
        $mesa->update($data);
        return $mesa->fresh();
    }

    public function delete(Mesa $mesa): bool
    {
        return $mesa->delete();
    }
}