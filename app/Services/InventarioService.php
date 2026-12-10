<?php

namespace App\Services;

use App\Models\Ingrediente;
use App\Models\MovimientoInventario;
use Illuminate\Database\Eloquent\Collection;

class InventarioService
{
    public function entrada(Ingrediente $ingrediente, float $cantidad, int $userId, ?string $observaciones = null): MovimientoInventario
    {
        if ($cantidad <= 0) {
            throw new \Exception('La cantidad debe ser mayor a cero.');
        }

        return $ingrediente->ajustarStock($cantidad, MovimientoInventario::TIPO_ENTRADA, $userId, $observaciones);
    }

    public function salida(Ingrediente $ingrediente, float $cantidad, int $userId, ?string $observaciones = null): MovimientoInventario
    {
        if ($cantidad <= 0) {
            throw new \Exception('La cantidad debe ser mayor a cero.');
        }

        if ($ingrediente->stock_actual < $cantidad) {
            throw new \Exception('Stock insuficiente. Stock actual: ' . $ingrediente->stock_actual . ' ' . $ingrediente->unidad_medida);
        }

        return $ingrediente->ajustarStock($cantidad, MovimientoInventario::TIPO_SALIDA, $userId, $observaciones);
    }

    public function getMovimientos(?int $ingredienteId = null, ?string $fechaInicio = null, ?string $fechaFin = null): Collection
    {
        $query = MovimientoInventario::with(['ingrediente', 'user'])
            ->orderBy('fecha', 'desc');

        if ($ingredienteId) {
            $query->where('ingrediente_id', $ingredienteId);
        }

        if ($fechaInicio) {
            $query->whereDate('fecha', '>=', $fechaInicio);
        }

        if ($fechaFin) {
            $query->whereDate('fecha', '<=', $fechaFin);
        }

        return $query->get();
    }

    public function getAlertasStock(): Collection
    {
        return Ingrediente::whereColumn('stock_actual', '<=', 'stock_minimo')
            ->where('disponible', true)
            ->orderBy('stock_actual', 'asc')
            ->get();
    }
}