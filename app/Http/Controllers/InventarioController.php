<?php

namespace App\Http\Controllers;

use App\Models\Ingrediente;
use App\Services\InventarioService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventarioController extends Controller
{
    public function __construct(
        private InventarioService $inventarioService
    ) {}

    public function index(Request $request): View
    {
        $ingredientes = Ingrediente::orderBy('nombre')->get();
        $alertasStock = $this->inventarioService->getAlertasStock();

        $movimientos = $this->inventarioService->getMovimientos(
            $request->get('ingrediente_id'),
            $request->get('fecha_inicio'),
            $request->get('fecha_fin')
        );

        return view('inventario.index', compact('ingredientes', 'alertasStock', 'movimientos'));
    }

    public function entrada(Request $request): RedirectResponse
    {
        $request->validate([
            'ingrediente_id' => ['required', 'integer', 'exists:ingredientes,id'],
            'cantidad' => ['required', 'numeric', 'min:0.001'],
            'observaciones' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $ingrediente = Ingrediente::findOrFail($request->ingrediente_id);
            $this->inventarioService->entrada(
                $ingrediente,
                (float) $request->cantidad,
                auth()->id(),
                $request->observaciones
            );

            return redirect()->back()
                ->with('success', 'Entrada registrada. Stock: ' . $ingrediente->stock_actual . ' ' . $ingrediente->unidad_medida);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    public function salida(Request $request): RedirectResponse
    {
        $request->validate([
            'ingrediente_id' => ['required', 'integer', 'exists:ingredientes,id'],
            'cantidad' => ['required', 'numeric', 'min:0.001'],
            'observaciones' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $ingrediente = Ingrediente::findOrFail($request->ingrediente_id);
            $this->inventarioService->salida(
                $ingrediente,
                (float) $request->cantidad,
                auth()->id(),
                $request->observaciones
            );

            return redirect()->back()
                ->with('success', 'Salida registrada. Stock: ' . $ingrediente->stock_actual . ' ' . $ingrediente->unidad_medida);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }
}