<?php

namespace App\Services;

use App\Events\PagoProcesado;
use App\Models\CajaRegistro;
use App\Models\Factura;
use App\Models\Pedido;
use Illuminate\Support\Facades\DB;

class CajaService
{
    public function getCajaAbierta(int $userId): ?CajaRegistro
    {
        return CajaRegistro::where('user_id', $userId)
            ->where('estado', CajaRegistro::ESTADO_ABIERTA)
            ->orderBy('fecha_apertura', 'desc')
            ->first();
    }

    public function abrirCaja(int $userId, float $montoInicial): CajaRegistro
    {
        $abierta = $this->getCajaAbierta($userId);
        if ($abierta) {
            throw new \Exception('Ya tienes una caja abierta el dia de hoy.');
        }

        return CajaRegistro::create([
            'user_id' => $userId,
            'fecha_apertura' => now(),
            'monto_inicial' => $montoInicial,
            'total_ventas' => 0,
            'numero_transacciones' => 0,
            'estado' => CajaRegistro::ESTADO_ABIERTA,
        ]);
    }

    public function cerrarCaja(CajaRegistro $caja, float $montoFinal, ?string $observaciones = null): CajaRegistro
    {
        if ($caja->estado === CajaRegistro::ESTADO_CERRADA) {
            throw new \Exception('Esta caja ya esta cerrada.');
        }

        $caja->cerrar($montoFinal);

        if ($observaciones) {
            $caja->update(['observaciones' => $observaciones]);
        }

        return $caja;
    }

    public function getPedidosPendientePago(): \Illuminate\Database\Eloquent\Collection
    {
        return Pedido::where('estado', Pedido::ESTADO_PENDIENTE_PAGO)
            ->with(['mesa', 'user', 'detalles.producto'])
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public function procesarPago(Pedido $pedido, string $metodoPago, int $userId): Factura
    {
        if ($pedido->estado !== Pedido::ESTADO_PENDIENTE_PAGO) {
            throw new \Exception('Este pedido no esta en estado de pago pendiente.');
        }

        return DB::transaction(function () use ($pedido, $metodoPago, $userId) {
            $factura = Factura::create([
                'pedido_id' => $pedido->id,
                'numero_factura' => Factura::generarNumeroFactura(),
                'fecha' => now(),
                'subtotal' => $pedido->subtotal,
                'impuesto' => $pedido->impuesto,
                'total' => $pedido->total,
                'metodo_pago' => $metodoPago,
                'estado' => Factura::ESTADO_EMITIDA,
            ]);

$pedido->marcarCompletado();
            $pedido->mesa->marcarLibre();

            PagoProcesado::dispatch($factura, $pedido);

            return $factura;
        });
    }

    public function getMovimientosCaja(CajaRegistro $caja): array
    {
        $facturas = Factura::whereHas('pedido', function ($q) use ($caja) {
            $q->where('user_id', $caja->user_id);
        })
            ->whereDate('fecha', $caja->fecha_apertura->toDateString())
            ->where('estado', Factura::ESTADO_EMITIDA)
            ->with('pedido.mesa')
            ->get();

        return [
            'monto_inicial' => $caja->monto_inicial,
            'ventas' => $facturas,
            'total_ventas' => $caja->total_ventas,
            'numero_transacciones' => $caja->numero_transacciones,
            'efectivo' => $facturas->where('metodo_pago', 'efectivo')->sum('total'),
            'tarjeta' => $facturas->where('metodo_pago', 'tarjeta')->sum('total'),
            'mixto' => $facturas->where('metodo_pago', 'mixto')->sum('total'),
        ];
    }

    public function anularFactura(Factura $factura): void
    {
        if ($factura->estado === Factura::ESTADO_ANULADA) {
            throw new \Exception('Esta factura ya esta anulada.');
        }

        DB::transaction(function () use ($factura) {
            $factura->update(['estado' => Factura::ESTADO_ANULADA]);

            $pedido = $factura->pedido;
            if ($pedido) {
                $pedido->update(['estado' => Pedido::ESTADO_PENDIENTE_PAGO]);
                $pedido->mesa->marcarOcupada();
            }
        });
    }
}