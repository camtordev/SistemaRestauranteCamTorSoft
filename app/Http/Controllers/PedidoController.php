<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePedidoRequest;
use App\Http\Requests\UpdatePedidoRequest;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\Producto;
use App\Services\PedidoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PedidoController extends Controller
{
    public function __construct(
        private PedidoService $pedidoService
    ) {}

    public function index(Request $request): View
    {
        $user = auth()->user();

        $filters = [
            'estado' => $request->get('estado'),
            'mesa_id' => $request->get('mesa_id'),
            'fecha' => $request->get('fecha'),
            'user_id' => $user->isMesero() ? $user->id : $request->get('user_id'),
        ];

        $pedidos = $this->pedidoService->filtrar($filters);
        $mesas = Mesa::orderBy('numero')->get();

        return view('pedidos.index', compact('pedidos', 'mesas', 'filters'));
    }

    public function create(): View
    {
        $mesasLibres = Mesa::where('estado', Mesa::ESTADO_LIBRE)->orderBy('numero')->get();
        $productos = Producto::with('categoria')
            ->where('disponible', true)
            ->orderBy('categoria_id')
            ->orderBy('nombre')
            ->get()
            ->groupBy('categoria.nombre');

        return view('pedidos.create', compact('mesasLibres', 'productos'));
    }

    public function store(StorePedidoRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $items = $request->input('items', []);

        if (empty($items)) {
            return redirect()->back()->with('error', 'Debes agregar al menos un producto al pedido.');
        }

        try {
            $pedido = $this->pedidoService->crearPedido(
                mesaId: $data['mesa_id'],
                userId: auth()->id(),
                items: $items,
                observaciones: $request->input('observaciones')
            );

            return redirect()->route('pedidos.show', $pedido)
                ->with('success', 'Pedido creado correctamente. Ya puedes enviarlo a cocina.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al crear el pedido: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(Pedido $pedido): View
    {
        $pedido->load(['mesa', 'user', 'detalles.producto']);

        return view('pedidos.show', compact('pedido'));
    }

    public function edit(Pedido $pedido): View
    {
        if (!$pedido->puedeModificarse()) {
            return redirect()->route('pedidos.show', $pedido)
                ->with('error', 'Este pedido ya no puede ser modificado.');
        }

        $pedido->load(['detalles.producto']);
        $mesas = Mesa::orderBy('numero')->get();
        $productos = Producto::with('categoria')
            ->where('disponible', true)
            ->orderBy('categoria_id')
            ->orderBy('nombre')
            ->get()
            ->groupBy('categoria.nombre');

        return view('pedidos.edit', compact('pedido', 'mesas', 'productos'));
    }

    public function update(UpdatePedidoRequest $request, Pedido $pedido): RedirectResponse
    {
        if (!$pedido->puedeModificarse()) {
            return redirect()->route('pedidos.show', $pedido)
                ->with('error', 'Este pedido ya no puede ser modificado.');
        }

        $items = $request->input('items', []);

        if (empty($items) && !$request->has('observaciones')) {
            return redirect()->back()->with('error', 'Debes agregar al menos un producto al pedido.');
        }

        $this->pedidoService->actualizarPedido($pedido, $items, $request->input('observaciones'));

        return redirect()->route('pedidos.show', $pedido)
            ->with('success', 'Pedido actualizado correctamente.');
    }

    public function destroy(Pedido $pedido): RedirectResponse
    {
        if (!$pedido->puedeCancelarse()) {
            return redirect()->route('pedidos.index')
                ->with('error', 'Este pedido no puede ser cancelado.');
        }

        $this->pedidoService->cancelarPedido($pedido);

        return redirect()->route('pedidos.index')
            ->with('success', 'Pedido cancelado correctamente.');
    }

    public function enviarCocina(Pedido $pedido): RedirectResponse
    {
        if (!$pedido->puedeModificarse()) {
            return redirect()->back()->with('error', 'Este pedido no puede enviarse a cocina.');
        }

        $this->pedidoService->enviarACocina($pedido);

        return redirect()->route('pedidos.show', $pedido)
            ->with('success', 'Pedido enviado a cocina.');
    }

    public function historial(Request $request): View
    {
        $filters = [
            'fecha_inicio' => $request->get('fecha_inicio'),
            'fecha_fin' => $request->get('fecha_fin'),
            'estado' => $request->get('estado'),
        ];

        $pedidos = $this->pedidoService->historial($filters);

        return view('pedidos.historial', compact('pedidos', 'filters'));
    }

    public function porMesa(Mesa $mesa): View
    {
        $pedidosActivos = Pedido::where('mesa_id', $mesa->id)
            ->whereIn('estado', ['pendiente', 'en_preparacion', 'listo_servir'])
            ->with(['detalles.producto', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pedidos.por-mesa', compact('mesa', 'pedidosActivos'));
    }
}
