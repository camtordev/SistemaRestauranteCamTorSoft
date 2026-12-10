<?php

namespace App\Http\Controllers;

use App\Models\CajaRegistro;
use App\Models\Factura;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $stats = match ($user->role) {
            'admin' => $this->adminStats(),
            'cajero' => $this->cajeroStats(),
            'mesero' => $this->meseroStats($user),
            'cocina' => $this->cocinaStats(),
            default => [],
        };

        return view('dashboard', [
            'stats' => $stats,
            'userRole' => $user->role,
        ]);
    }

    public function caja(): View
    {
        return view('dashboard', [
            'stats' => $this->cajeroStats(),
            'userRole' => 'cajero',
        ]);
    }

    public function mesero(): View
    {
        return view('dashboard', [
            'stats' => $this->meseroStats(auth()->user()),
            'userRole' => 'mesero',
        ]);
    }

    public function cocina(): View
    {
        return view('dashboard', [
            'stats' => $this->cocinaStats(),
            'userRole' => 'cocina',
        ]);
    }

    private function adminStats(): array
    {
        $ventasHoy = Factura::where('estado', Factura::ESTADO_EMITIDA)
            ->whereDate('fecha', today())->sum('total');
        $pedidosHoy = Pedido::whereDate('created_at', today())->count();
        $mesasLibres = Mesa::where('estado', 'libre')->count();
        $mesasOcupadas = Mesa::where('estado', 'ocupada')->count();
        $mesasTotales = Mesa::count();

        $pedidosPorEstado = Pedido::whereDate('created_at', today())
            ->selectRaw('estado, count(*) as cantidad')
            ->groupBy('estado')->pluck('cantidad', 'estado');

        $ingREDIENTESbajoStock = \App\Models\Ingrediente::whereColumn('stock_actual', '<=', 'stock_minimo')->count();
        $usuariosActivos = User::where('active', true)->count();

        return [
            'totalUsuarios' => User::count(),
            'usuariosActivos' => $usuariosActivos,
            'totalMesas' => $mesasTotales,
            'mesasLibres' => $mesasLibres,
            'mesasOcupadas' => $mesasOcupadas,
            'pedidosHoy' => $pedidosHoy,
            'pedidosActivos' => Pedido::whereIn('estado', ['pendiente', 'en_preparacion', 'listo_servir'])->count(),
            'ventasHoy' => $ventasHoy,
            'pedidosPendientePago' => Pedido::where('estado', 'pendiente_pago')->count(),
            'alertasStock' => $ingREDIENTESbajoStock,
            'pedidosPorEstado' => $pedidosPorEstado,
        ];
    }

    private function cajeroStats(): array
    {
        $pedidosPendientePago = Pedido::where('estado', 'pendiente_pago')
            ->with(['mesa', 'user'])
            ->orderBy('created_at', 'asc')
            ->get();

        $totalPendientePago = $pedidosPendientePago->sum('total');

        $cajaAbierta = CajaRegistro::where('user_id', auth()->id())
            ->where('estado', 'abierta')
            ->first();

        $ventasHoy = Factura::where('estado', Factura::ESTADO_EMITIDA)
            ->whereDate('fecha', today())
            ->whereHas('pedido', fn($q) => $q->where('user_id', auth()->id()))
            ->sum('total');

        return [
            'pedidosPendientePago' => $pedidosPendientePago,
            'totalPendientePago' => $totalPendientePago,
            'cajaAbierta' => $cajaAbierta,
            'ventasHoy' => $ventasHoy,
            'numeroFacturasHoy' => Factura::where('estado', Factura::ESTADO_EMITIDA)
                ->whereDate('fecha', today())
                ->whereHas('pedido', fn($q) => $q->where('user_id', auth()->id()))
                ->count(),
        ];
    }

    private function meseroStats(User $user): array
    {
        $mesasLibres = Mesa::where('estado', 'libre')->count();
        $mesasOcupadas = Mesa::where('estado', 'ocupada')->count();

        $misPedidosActivos = Pedido::where('user_id', $user->id)
            ->whereIn('estado', ['pendiente', 'en_preparacion', 'listo_servir'])
            ->with('mesa')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $misPedidosHoy = Pedido::where('user_id', $user->id)
            ->whereDate('created_at', today())
            ->count();

        $misVentasHoy = Pedido::where('user_id', $user->id)
            ->whereIn('estado', [Pedido::ESTADO_COMPLETADO, Pedido::ESTADO_PENDIENTE_PAGO])
            ->whereDate('created_at', today())
            ->sum('total');

        $misPedidosPendientesCobro = Pedido::where('user_id', $user->id)
            ->where('estado', 'pendiente_pago')
            ->with('mesa')
            ->get();

        return [
            'mesasLibres' => $mesasLibres,
            'mesasOcupadas' => $mesasOcupadas,
            'misPedidos' => $misPedidosActivos,
            'misPedidosHoy' => $misPedidosHoy,
            'misVentasHoy' => $misVentasHoy,
            'misPedidosPendientesCobro' => $misPedidosPendientesCobro,
        ];
    }

    private function cocinaStats(): array
    {
        $pedidosPendientes = Pedido::where('estado', Pedido::ESTADO_PENDIENTE)
            ->with(['detalles.producto', 'mesa', 'user'])
            ->orderBy('created_at', 'asc')
            ->get();

        $pedidosEnPreparacion = Pedido::where('estado', Pedido::ESTADO_EN_PREPARACION)
            ->with(['detalles.producto', 'mesa', 'user'])
            ->orderBy('created_at', 'asc')
            ->get();

        $pedidosListos = Pedido::where('estado', Pedido::ESTADO_LISTO_SERVIR)
            ->with(['mesa', 'user'])
            ->orderBy('updated_at', 'desc')
            ->limit(10)
            ->get();

        return [
            'pedidosPendientes' => $pedidosPendientes,
            'pedidosEnPreparacion' => $pedidosEnPreparacion,
            'pedidosListos' => $pedidosListos,
            'totalPendientes' => $pedidosPendientes->count(),
            'totalEnPreparacion' => $pedidosEnPreparacion->count(),
            'totalListos' => $pedidosListos->count(),
        ];
    }
}