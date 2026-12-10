<?php

namespace App\Events;

use App\Models\Factura;
use App\Models\Pedido;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PagoProcesado
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Factura $factura,
        public Pedido $pedido
    ) {}
}