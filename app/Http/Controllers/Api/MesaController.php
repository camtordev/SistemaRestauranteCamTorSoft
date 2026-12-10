<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mesa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MesaController extends Controller
{
    public function index(): JsonResponse
    {
        $mesas = Mesa::orderBy('numero')->get();

        return response()->json($mesas);
    }

    public function show(Mesa $mesa): JsonResponse
    {
        $mesa->load('pedidos.detalles.producto');

        return response()->json($mesa);
    }
}