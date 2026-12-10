<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\PedidoDetalle;
use App\Services\CocinaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CocinaController extends Controller
{
    public function __construct(
        private CocinaService $cocinaService
    ) {}

    public function index(): View
    {
        $pedidosEnPreparacion = $this->cocinaService->getPedidosEnPreparacion();
        $pedidosPendientes = $this->cocinaService->getPedidosPendientes();

        return view('cocina.index', compact('pedidosEnPreparacion', 'pedidosPendientes'));
    }

    public function aceptar(Pedido $pedido): RedirectResponse
    {
        $this->cocinaService->aceptarPedido($pedido);

        return redirect()->route('cocina.index')
            ->with('success', 'Pedido #' . $pedido->id . ' aceptado y en preparacion.');
    }

    public function marcarListo(PedidoDetalle $detalle): RedirectResponse
    {
        $this->cocinaService->marcarItemListo($detalle);

        return redirect()->route('cocina.index')
            ->with('success', 'Item marcado como listo.');
    }

    public function marcarPendiente(PedidoDetalle $detalle): RedirectResponse
    {
        $this->cocinaService->marcarItemPendiente($detalle);

        return redirect()->route('cocina.index')
            ->with('success', 'Item vuelto a pendiente.');
    }

    public function toggleItem(PedidoDetalle $detalle): RedirectResponse
    {
        if ($detalle->estado_cocina === PedidoDetalle::ESTADO_LISTO) {
            $this->cocinaService->marcarItemPendiente($detalle);
        } else {
            $this->cocinaService->marcarItemListo($detalle);
        }

        return redirect()->route('cocina.index')
            ->with('success', 'Estado del item actualizado.');
    }
}
