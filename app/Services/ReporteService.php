<?php

namespace App\Services;

use App\Models\Factura;
use App\Models\Ingrediente;
use App\Models\MovimientoInventario;
use App\Models\Pedido;
use App\Models\PedidoDetalle;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;

class ReporteService
{
    public function reporteVentas(?string $fechaInicio, ?string $fechaFin, ?int $userId = null): array
    {
        $query = Factura::where('estado', Factura::ESTADO_EMITIDA)
            ->whereHas('pedido', function ($q) use ($userId) {
                if ($userId) {
                    $q->where('user_id', $userId);
                }
            });

        if ($fechaInicio) {
            $query->whereDate('fecha', '>=', $fechaInicio);
        }
        if ($fechaFin) {
            $query->whereDate('fecha', '<=', $fechaFin);
        }

        $facturas = $query->with(['pedido.mesa', 'pedido.user'])->get();

        $totalVentas = $facturas->sum('total');
        $totalImpuesto = $facturas->sum('impuesto');
        $totalSubtotal = $facturas->sum('subtotal');

        $porMetodo = $facturas->groupBy('metodo_pago')->map(fn($g) => $g->sum('total'));
        $porDia = $facturas->groupBy(fn($f) => $f->fecha->format('Y-m-d'))
            ->map(fn($g) => ['cantidad' => $g->count(), 'total' => $g->sum('total')]);

        return [
            'facturas' => $facturas,
            'total_ventas' => $totalVentas,
            'total_impuesto' => $totalImpuesto,
            'total_subtotal' => $totalSubtotal,
            'numero_facturas' => $facturas->count(),
            'por_metodo' => $porMetodo,
            'por_dia' => $porDia,
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
            'user_id' => $userId,
        ];
    }

    public function reporteInventario(): array
    {
        $ingredientes = Ingrediente::orderBy('nombre')->get();

        $bajoStock = $ingredientes->filter(fn($i) => $i->estaBajoStock());
        $sinStock = $ingredientes->filter(fn($i) => $i->stock_actual == 0);

        $valorTotal = $ingredientes->sum(fn($i) => $i->stock_actual * $i->precio_unitario);

        $movimientos = MovimientoInventario::with(['ingrediente', 'user'])
            ->whereDate('fecha', today())
            ->orderBy('fecha', 'desc')
            ->get();

        return [
            'ingredientes' => $ingredientes,
            'total_ingredientes' => $ingredientes->count(),
            'bajo_stock' => $bajoStock,
            'sin_stock' => $sinStock,
            'valor_total_inventario' => $valorTotal,
            'movimientos_hoy' => $movimientos,
        ];
    }

    public function reporteProductos(?string $fechaInicio, ?string $fechaFin): array
    {
        $query = PedidoDetalle::whereHas('pedido', function ($q) use ($fechaInicio, $fechaFin) {
            $q->whereIn('estado', [Pedido::ESTADO_COMPLETADO, Pedido::ESTADO_PENDIENTE_PAGO]);
            if ($fechaInicio) {
                $q->whereDate('created_at', '>=', $fechaInicio);
            }
            if ($fechaFin) {
                $q->whereDate('created_at', '<=', $fechaFin);
            }
        })
            ->with('producto');

        $detalles = $query->get();

        $productos = $detalles->groupBy('producto_id')->map(function ($items, $productoId) {
            $producto = $items->first()->producto;
            return [
                'producto' => $producto,
                'cantidad_vendida' => $items->sum('cantidad'),
                'ventas_totales' => $items->sum(fn($i) => $i->cantidad * $i->precio_unit),
                'numero_pedidos' => $items->count(),
            ];
        })->sortByDesc('cantidad_vendida')->values();

        return [
            'productos' => $productos,
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
        ];
    }

    public function reporteMeseros(?string $fechaInicio, ?string $fechaFin): array
    {
        $query = Pedido::whereIn('estado', [Pedido::ESTADO_COMPLETADO, Pedido::ESTADO_PENDIENTE_PAGO])
            ->with('user');

        if ($fechaInicio) {
            $query->whereDate('created_at', '>=', $fechaInicio);
        }
        if ($fechaFin) {
            $query->whereDate('created_at', '<=', $fechaFin);
        }

        $pedidos = $query->get();

        $meseros = $pedidos->groupBy('user_id')->map(function ($items, $userId) {
            $user = $items->first()->user;
            return [
                'user' => $user,
                'numero_pedidos' => $items->count(),
                'ventas_totales' => $items->sum('total'),
                'promedio_venta' => $items->count() > 0 ? $items->sum('total') / $items->count() : 0,
            ];
        })->sortByDesc('ventas_totales')->values();

        return [
            'meseros' => $meseros,
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
        ];
    }

    public function resumenDiario(): array
    {
        $pedidosHoy = Pedido::whereDate('created_at', today())->get();
        $facturasHoy = Factura::where('estado', Factura::ESTADO_EMITIDA)
            ->whereDate('fecha', today())->get();

        $pedidosPorEstado = $pedidosHoy->groupBy('estado')->map->count();

        $ventasMetodo = $facturasHoy->groupBy('metodo_pago')->map->sum('total');

        return [
            'fecha' => today()->format('d/m/Y'),
            'pedidos_hoy' => $pedidosHoy->count(),
            'ventas_hoy' => $facturasHoy->sum('total'),
            'pedidos_por_estado' => $pedidosPorEstado,
            'ventas_por_metodo' => $ventasMetodo,
            'numero_facturas' => $facturasHoy->count(),
            'facturas' => $facturasHoy,
        ];
    }
}