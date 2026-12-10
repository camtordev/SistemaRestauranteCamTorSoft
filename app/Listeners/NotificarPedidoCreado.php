<?php

namespace App\Listeners;

use App\Events\PedidoCreado;
use Illuminate\Support\Facades\Log;

class NotificarPedidoCreado
{
    public function handle(PedidoCreado $event): void
    {
        Log::info('Pedido creado', [
            'pedido_id' => $event->pedido->id,
            'mesa_id' => $event->pedido->mesa_id,
            'user_id' => $event->pedido->user_id,
            'total' => $event->pedido->total,
        ]);
    }
}