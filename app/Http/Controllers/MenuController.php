<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use App\Models\Producto;
use App\Models\Categoria;
use App\Services\MenuService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function __construct(
        private MenuService $menuService
    ) {}

    public function index(Request $request): View
    {
        $productos = $this->menuService->getAllWithCategoria();
        $categorias = $this->menuService->getCategoriasActivas();

        if ($request->ajax()) {
            return view('productos.table', compact('productos', 'categorias'));
        }

        return view('productos.index', compact('productos', 'categorias'));
    }

    public function create(): View
    {
        $categorias = $this->menuService->getCategoriasActivas();

        return view('productos.create', compact('categorias'));
    }

    public function store(StoreProductoRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        $this->menuService->create($data);

        return redirect()->route('productos.index')
            ->with('success', 'Producto creado correctamente.');
    }

    public function edit(Producto $producto): View
    {
        $categorias = $this->menuService->getCategoriasActivas();

        return view('productos.edit', compact('producto', 'categorias'));
    }

    public function update(UpdateProductoRequest $request, Producto $producto): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('imagen')) {
            if ($producto->imagen) {
                Storage::disk('public')->delete($producto->imagen);
            }
            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        $this->menuService->update($producto, $data);

        return redirect()->route('productos.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Producto $producto): RedirectResponse
    {
        if ($producto->imagen) {
            Storage::disk('public')->delete($producto->imagen);
        }

        $this->menuService->delete($producto);

        return redirect()->route('productos.index')
            ->with('success', 'Producto eliminado correctamente.');
    }

    public function toggleDisponibilidad(Producto $producto): RedirectResponse
    {
        $this->menuService->toggleDisponibilidad($producto);

        $msg = $producto->disponible ? 'Producto activado.' : 'Producto desactivado.';

        return redirect()->back()->with('success', $msg);
    }

    public function vistaMesero(): View
    {
        $categorias = $this->menuService->getCategoriasConProductosDisponibles();

        return view('menu.vista-mesero', compact('categorias'));
    }
}
