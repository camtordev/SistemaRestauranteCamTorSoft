<?php

namespace App\Listeners;

use App\Events\PedidoEnviadoCocina;
use Illuminate\Support\Facades\Log;

class NotificarPedidoEnviadoCocina
{
    public function handle(PedidoEnviadoCocina $event): void
    {
        Log::info('Pedido enviado a cocina', [
            'pedido_id' => $event->pedido->id,
            'mesa_id' => $event->pedido->mesa_id,
        ]);
    }
}