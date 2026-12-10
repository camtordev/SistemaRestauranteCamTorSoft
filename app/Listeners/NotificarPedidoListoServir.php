<?php

namespace App\Listeners;

use App\Events\PedidoListoServir;
use Illuminate\Support\Facades\Log;

class NotificarPedidoListoServir
{
    public function handle(PedidoListoServir $event): void
    {
        Log::info('Pedido listo para servir', [
            'pedido_id' => $event->pedido->id,
            'mesa_id' => $event->pedido->mesa_id,
        ]);
    }
}