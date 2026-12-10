<?php

namespace App\Services;

use App\Events\PedidoListoServir;
use App\Models\Pedido;
use App\Models\PedidoDetalle;
use Illuminate\Database\Eloquent\Collection;

class CocinaService
{
    public function getPedidosEnPreparacion(): Collection
    {
        return Pedido::whereIn('estado', [
            Pedido::ESTADO_EN_PREPARACION,
        ])
            ->with(['detalles' => function ($q) {
                $q->orderBy('created_at', 'asc');
            }, 'detalles.producto', 'mesa'])
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public function getPedidosPendientes(): Collection
    {
        return Pedido::where('estado', Pedido::ESTADO_PENDIENTE)
            ->with(['detalles' => function ($q) {
                $q->orderBy('created_at', 'asc');
            }, 'detalles.producto', 'mesa'])
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public function marcarItemListo(PedidoDetalle $detalle): PedidoDetalle
    {
        $detalle->marcarListo();

        $pedido = $detalle->pedido()->with('detalles')->first();

        if ($pedido->detalles->every(fn($d) => $d->estado_cocina === PedidoDetalle::ESTADO_LISTO)) {
            $pedido->marcarListoServir();
            PedidoListoServir::dispatch($pedido->fresh());
        }

        return $detalle;
    }

    public function marcarItemPendiente(PedidoDetalle $detalle): PedidoDetalle
    {
        $detalle->update(['estado_cocina' => PedidoDetalle::ESTADO_PENDIENTE]);

        $pedido = $detalle->pedido;
        if ($pedido->estado === Pedido::ESTADO_LISTO_SERVIR) {
            $pedido->update(['estado' => Pedido::ESTADO_EN_PREPARACION]);
        }

        return $detalle;
    }

    public function aceptarPedido(Pedido $pedido): Pedido
    {
        if ($pedido->estado === Pedido::ESTADO_PENDIENTE) {
            $pedido->marcarEnPreparacion();
        }

        return $pedido;
    }
}
