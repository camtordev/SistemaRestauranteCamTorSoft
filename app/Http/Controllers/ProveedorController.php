<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProveedorRequest;
use App\Http\Requests\UpdateProveedorRequest;
use App\Services\ProveedorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProveedorController extends Controller
{
    public function __construct(
        private ProveedorService $proveedorService
    ) {}

    public function index(): View
    {
        $proveedores = $this->proveedorService->all();

        return view('proveedores.index', compact('proveedores'));
    }

    public function create(): View
    {
        return view('proveedores.create');
    }

    public function store(StoreProveedorRequest $request): RedirectResponse
    {
        try {
            $this->proveedorService->crear($request->validated());
            return redirect()->route('proveedores.index')
                ->with('success', 'Proveedor creado correctamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

    public function edit(int $id): View
    {
        $proveedor = $this->proveedorService->find($id);

        if (!$proveedor) {
            return redirect()->route('proveedores.index')
                ->with('error', 'Proveedor no encontrado.');
        }

        return view('proveedores.edit', compact('proveedor'));
    }

    public function update(UpdateProveedorRequest $request, int $id): RedirectResponse
    {
        $proveedor = $this->proveedorService->find($id);

        if (!$proveedor) {
            return redirect()->route('proveedores.index')
                ->with('error', 'Proveedor no encontrado.');
        }

        try {
            $this->proveedorService->actualizar($proveedor, $request->validated());
            return redirect()->route('proveedores.index')
                ->with('success', 'Proveedor actualizado correctamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        $proveedor = $this->proveedorService->find($id);

        if (!$proveedor) {
            return redirect()->route('proveedores.index')
                ->with('error', 'Proveedor no encontrado.');
        }

        try {
            $this->proveedorService->eliminar($id);
            return redirect()->route('proveedores.index')
                ->with('success', 'Proveedor eliminado correctamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }
}