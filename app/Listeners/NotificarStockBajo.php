<?php

namespace App\Listeners;

use App\Events\StockBajoAlert;
use Illuminate\Support\Facades\Log;

class NotificarStockBajo
{
    public function handle(StockBajoAlert $event): void
    {
        Log::warning('Alerta: Stock bajo', [
            'ingrediente_id' => $event->ingrediente->id,
            'nombre' => $event->ingrediente->nombre,
            'stock_actual' => $event->ingrediente->stock_actual,
            'stock_minimo' => $event->ingrediente->stock_minimo,
            'unidad_medida' => $event->ingrediente->unidad_medida,
        ]);
    }
}