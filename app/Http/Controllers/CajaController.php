<?php

namespace App\Http\Controllers;

use App\Models\CajaRegistro;
use App\Models\Factura;
use App\Models\Pedido;
use App\Services\CajaService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CajaController extends Controller
{
    public function __construct(
        private CajaService $cajaService
    ) {}

    public function index(): View
    {
        $caja = $this->cajaService->getCajaAbierta(auth()->id());
        $pedidosPendientes = $this->cajaService->getPedidosPendientePago();

        return view('caja.index', compact('caja', 'pedidosPendientes'));
    }

    public function abrir(Request $request): RedirectResponse
    {
        $request->validate([
            'monto_inicial' => ['required', 'numeric', 'min:0'],
        ]);

        try {
            $this->cajaService->abrirCaja(auth()->id(), $request->monto_inicial);
            return redirect()->route('caja.index')
                ->with('success', 'Caja abierta exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    public function cerrar(Request $request): RedirectResponse
    {
        $caja = $this->cajaService->getCajaAbierta(auth()->id());

        if (!$caja) {
            return redirect()->route('caja.index')
                ->with('error', 'No tienes una caja abierta.');
        }

        $request->validate([
            'monto_final' => ['required', 'numeric', 'min:0'],
            'observaciones' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $this->cajaService->cerrarCaja($caja, $request->monto_final, $request->observaciones);
            return redirect()->route('caja.index')
                ->with('success', 'Caja cerrada exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    public function cobrar(Pedido $pedido): View
    {
        if ($pedido->estado !== Pedido::ESTADO_PENDIENTE_PAGO) {
            return redirect()->route('caja.index')
                ->with('error', 'Este pedido no esta pendiente de pago.');
        }

        $pedido->load(['mesa', 'user', 'detalles.producto']);

        return view('caja.cobrar', compact('pedido'));
    }

    public function procesarCobro(Request $request, Pedido $pedido): RedirectResponse
    {
        $request->validate([
            'metodo_pago' => ['required', 'string', 'in:efectivo,tarjeta,mixto'],
        ]);

        try {
            $factura = $this->cajaService->procesarPago($pedido, $request->metodo_pago, auth()->id());
            return redirect()->route('caja.factura', $factura)
                ->with('success', 'Pago procesado. Factura ' . $factura->numero_factura . ' generada.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    public function factura(Factura $factura): View
    {
        $factura->load(['pedido.mesa', 'pedido.detalles.producto', 'pedido.user']);

        return view('caja.factura', compact('factura'));
    }

    public function facturaPdf(Factura $factura)
    {
        $factura->load(['pedido.mesa', 'pedido.detalles.producto', 'pedido.user']);

        $pdf = Pdf::loadView('caja.factura-pdf', compact('factura'));

        return $pdf->download('factura-' . $factura->numero_factura . '.pdf');
    }

    public function cerrarForm(): View
    {
        $caja = $this->cajaService->getCajaAbierta(auth()->id());

        if (!$caja) {
            return redirect()->route('caja.index')
                ->with('error', 'No tienes una caja abierta.');
        }

        return view('caja.cerrar', compact('caja'));
    }

    public function movimientos(): View
    {
        $caja = $this->cajaService->getCajaAbierta(auth()->id());

        if (!$caja) {
            return redirect()->route('caja.index')
                ->with('error', 'No tienes una caja abierta.');
        }

        $movimientos = $this->cajaService->getMovimientosCaja($caja);

        return view('caja.movimientos', compact('caja', 'movimientos'));
    }

    public function historia(Request $request): View
    {
        $query = Factura::with(['pedido.mesa', 'pedido.user'])
            ->where('estado', Factura::ESTADO_EMITIDA)
            ->orderBy('fecha', 'desc');

        if ($request->filled('fecha_inicio')) {
            $query->whereDate('fecha', '>=', $request->fecha_inicio);
        }
        if ($request->filled('fecha_fin')) {
            $query->whereDate('fecha', '<=', $request->fecha_fin);
        }

        $facturas = $query->paginate(20);

        return view('caja.historia', compact('facturas'));
    }

    public function anular(Factura $factura): RedirectResponse
    {
        try {
            $this->cajaService->anularFactura($factura);
            return redirect()->back()
                ->with('success', 'Factura anulada correctamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }
}