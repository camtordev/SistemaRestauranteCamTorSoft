<?php

namespace App\Listeners;

use App\Events\PagoProcesado;
use Illuminate\Support\Facades\Log;

class NotificarPagoProcesado
{
    public function handle(PagoProcesado $event): void
    {
        Log::info('Pago procesado', [
            'factura_id' => $event->factura->id,
            'numero_factura' => $event->factura->numero_factura,
            'pedido_id' => $event->pedido->id,
            'total' => $event->factura->total,
            'metodo_pago' => $event->factura->metodo_pago,
        ]);
    }
}