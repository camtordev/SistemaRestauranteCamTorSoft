<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = Pedido::with(['mesa', 'user', 'detalles.producto'])
            ->orderBy('created_at', 'desc');

        if ($user->role === 'mesero') {
            $query->where('user_id', $user->id);
        }

        $pedidos = $query->limit(50)->get();

        return response()->json($pedidos);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'mesa_id' => ['required', 'integer', 'exists:mesas,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.producto_id' => ['required', 'integer', 'exists:productos,id'],
            'items.*.cantidad' => ['required', 'integer', 'min:1'],
            'observaciones' => ['nullable', 'string'],
        ]);

        $mesaId = $request->mesa_id;
        $items = $request->items;
        $observaciones = $request->observaciones;

        $mesa = \App\Models\Mesa::findOrFail($mesaId);

        if (!$mesa->estaLibre()) {
            return response()->json(['message' => 'La mesa no esta libre'], 422);
        }

        $pedido = \App\Models\Pedido::create([
            'mesa_id' => $mesaId,
            'user_id' => $request->user()->id,
            'estado' => \App\Models\Pedido::ESTADO_PENDIENTE,
            'observaciones' => $observaciones,
        ]);

        $subtotal = 0;

        foreach ($items as $item) {
            $producto = Producto::findOrFail($item['producto_id']);

            \App\Models\PedidoDetalle::create([
                'pedido_id' => $pedido->id,
                'producto_id' => $producto->id,
                'cantidad' => $item['cantidad'],
                'precio_unit' => $producto->precio,
                'observaciones' => $item['observaciones'] ?? null,
                'estado_cocina' => \App\Models\PedidoDetalle::ESTADO_PENDIENTE,
            ]);

            $subtotal += $producto->precio * $item['cantidad'];
        }

        $impuesto = round($subtotal * 0.13, 2);
        $total = $subtotal + $impuesto;

        $pedido->update([
            'subtotal' => $subtotal,
            'impuesto' => $impuesto,
            'total' => $total,
        ]);

        $mesa->marcarOcupada();

        $pedido->load(['mesa', 'user', 'detalles.producto']);

        return response()->json($pedido, 201);
    }

    public function show(Pedido $pedido): JsonResponse
    {
        $pedido->load(['mesa', 'user', 'detalles.producto']);

        return response()->json($pedido);
    }

    public function update(Request $request, Pedido $pedido): JsonResponse
    {
        if ($pedido->estado !== \App\Models\Pedido::ESTADO_PENDIENTE) {
            return response()->json(['message' => 'No se puede modificar este pedido'], 422);
        }

        $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.producto_id' => ['required', 'integer', 'exists:productos,id'],
            'items.*.cantidad' => ['required', 'integer', 'min:1'],
        ]);

        $items = $request->items;

        $pedido->detalles()->delete();

        $subtotal = 0;

        foreach ($items as $item) {
            $producto = Producto::findOrFail($item['producto_id']);

            \App\Models\PedidoDetalle::create([
                'pedido_id' => $pedido->id,
                'producto_id' => $producto->id,
                'cantidad' => $item['cantidad'],
                'precio_unit' => $producto->precio,
                'observaciones' => $item['observaciones'] ?? null,
                'estado_cocina' => \App\Models\PedidoDetalle::ESTADO_PENDIENTE,
            ]);

            $subtotal += $producto->precio * $item['cantidad'];
        }

        $impuesto = round($subtotal * 0.13, 2);
        $total = $subtotal + $impuesto;

        $pedido->update([
            'subtotal' => $subtotal,
            'impuesto' => $impuesto,
            'total' => $total,
        ]);

        $pedido->load(['mesa', 'user', 'detalles.producto']);

        return response()->json($pedido);
    }

    public function destroy(Pedido $pedido): JsonResponse
    {
        if (!in_array($pedido->estado, [\App\Models\Pedido::ESTADO_PENDIENTE, \App\Models\Pedido::ESTADO_EN_PREPARACION])) {
            return response()->json(['message' => 'No se puede cancelar este pedido'], 422);
        }

        $pedido->update(['estado' => \App\Models\Pedido::ESTADO_CANCELADO]);
        $pedido->mesa->marcarLibre();

        return response()->json(['message' => 'Pedido cancelado']);
    }

    public function enviarCocina(Pedido $pedido): JsonResponse
    {
        if ($pedido->estado !== \App\Models\Pedido::ESTADO_PENDIENTE) {
            return response()->json(['message' => 'No se puede enviar a cocina'], 422);
        }

        if ($pedido->detalles->isEmpty()) {
            return response()->json(['message' => 'No hay productos en el pedido'], 422);
        }

        $pedido->update(['estado' => \App\Models\Pedido::ESTADO_EN_PREPARACION]);

        return response()->json($pedido->fresh(['mesa', 'user', 'detalles.producto']));
    }
}