<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMesaRequest;
use App\Http\Requests\UpdateMesaRequest;
use App\Models\Mesa;
use App\Services\MesaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MesaController extends Controller
{
    public function __construct(
        private MesaService $mesaService
    ) {}

    public function index(Request $request): View
    {
        $mesas = $this->mesaService->getAll();
        $stats = $this->mesaService->getEstadisticas();

        if ($request->ajax()) {
            return view('mesas.table', compact('mesas', 'stats'));
        }

        return view('mesas.index', compact('mesas', 'stats'));
    }

    public function create(): View
    {
        return view('mesas.create');
    }

    public function store(StoreMesaRequest $request): RedirectResponse
    {
        $this->mesaService->create($request->validated());

        return redirect()->route('mesas.index')
            ->with('success', 'Mesa creada correctamente.');
    }

    public function show(Mesa $mesa): View
    {
        return view('mesas.show', compact('mesa'));
    }

    public function edit(Mesa $mesa): View
    {
        return view('mesas.edit', compact('mesa'));
    }

    public function update(UpdateMesaRequest $request, Mesa $mesa): RedirectResponse
    {
        $this->mesaService->update($mesa, $request->validated());

        return redirect()->route('mesas.index')
            ->with('success', 'Mesa actualizada correctamente.');
    }

    public function destroy(Mesa $mesa): RedirectResponse
    {
        try {
            $this->mesaService->delete($mesa);
            return redirect()->route('mesas.index')
                ->with('success', 'Mesa eliminada correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('mesas.index')
                ->with('error', $e->getMessage());
        }
    }
}
