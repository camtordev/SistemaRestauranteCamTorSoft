<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use Illuminate\Http\JsonResponse;

class ProductoController extends Controller
{
    public function index(): JsonResponse
    {
        $productos = Producto::with('categoria')
            ->where('disponible', true)
            ->orderBy('categoria_id')
            ->orderBy('nombre')
            ->get();

        return response()->json($productos);
    }

    public function show(Producto $producto): JsonResponse
    {
        $producto->load('categoria');

        return response()->json($producto);
    }
}