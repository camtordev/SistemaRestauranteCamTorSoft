<?php

namespace App\Repositories;

use App\Models\Ingrediente;
use App\Repositories\Interfaces\IngredienteRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class IngredienteRepository implements IngredienteRepositoryInterface
{
    public function all(): Collection
    {
        return Ingrediente::orderBy('nombre')->get();
    }

    public function find(int $id): ?Ingrediente
    {
        return Ingrediente::find($id);
    }

    public function create(array $data): Ingrediente
    {
        return Ingrediente::create($data);
    }

    public function update(Ingrediente $ingrediente, array $data): Ingrediente
    {
        $ingrediente->update($data);
        return $ingrediente->fresh();
    }

    public function delete(int $id): bool
    {
        return Ingrediente::destroy($id) > 0;
    }

    public function getBajoStock(): Collection
    {
        return Ingrediente::whereColumn('stock_actual', '<=', 'stock_minimo')
            ->where('disponible', true)
            ->orderBy('nombre')
            ->get();
    }

    public function buscar(string $query): Collection
    {
        return Ingrediente::where('nombre', 'ilike', '%' . $query . '%')
            ->orderBy('nombre')
            ->get();
    }
}