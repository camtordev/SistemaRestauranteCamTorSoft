<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIngredienteRequest;
use App\Http\Requests\UpdateIngredienteRequest;
use App\Services\IngredienteService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class IngredienteController extends Controller
{
    public function __construct(
        private IngredienteService $ingredienteService
    ) {}

    public function index(): View
    {
        $ingredientes = $this->ingredienteService->all();
        $alertasStock = $this->ingredienteService->getBajoStock();

        return view('ingredientes.index', compact('ingredientes', 'alertasStock'));
    }

    public function create(): View
    {
        return view('ingredientes.create');
    }

    public function store(StoreIngredienteRequest $request): RedirectResponse
    {
        try {
            $this->ingredienteService->crear($request->validated());
            return redirect()->route('ingredientes.index')
                ->with('success', 'Ingrediente creado correctamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

    public function edit(int $id): View
    {
        $ingrediente = $this->ingredienteService->find($id);

        if (!$ingrediente) {
            return redirect()->route('ingredientes.index')
                ->with('error', 'Ingrediente no encontrado.');
        }

        return view('ingredientes.edit', compact('ingrediente'));
    }

    public function update(UpdateIngredienteRequest $request, int $id): RedirectResponse
    {
        $ingrediente = $this->ingredienteService->find($id);

        if (!$ingrediente) {
            return redirect()->route('ingredientes.index')
                ->with('error', 'Ingrediente no encontrado.');
        }

        try {
            $this->ingredienteService->actualizar($ingrediente, $request->validated());
            return redirect()->route('ingredientes.index')
                ->with('success', 'Ingrediente actualizado correctamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        $ingrediente = $this->ingredienteService->find($id);

        if (!$ingrediente) {
            return redirect()->route('ingredientes.index')
                ->with('error', 'Ingrediente no encontrado.');
        }

        try {
            $this->ingredienteService->eliminar($id);
            return redirect()->route('ingredientes.index')
                ->with('success', 'Ingrediente eliminado correctamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }
}