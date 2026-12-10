@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Pedido #' . $pedido->id) }}
    </h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">{{ session('error') }}</div>
        @endif

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">
                            Mesa {{ $pedido->mesa->numero ?? '-' }}
                            <span class="ml-2 text-sm font-normal text-gray-500">
                                — Mesero: {{ $pedido->user->name ?? '-' }}
                            </span>
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            {{ $pedido->created_at->format('d/m/Y H:i') }}
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        @php
                            $estadoColors = [
                                'pendiente' => 'bg-yellow-100 text-yellow-800',
                                'en_preparacion' => 'bg-blue-100 text-blue-800',
                                'listo_servir' => 'bg-green-100 text-green-800',
                                'pendiente_pago' => 'bg-orange-100 text-orange-800',
                                'completado' => 'bg-gray-100 text-gray-800',
                                'cancelado' => 'bg-red-100 text-red-800',
                            ];
                        @endphp
                        <span class="px-3 py-1 text-sm rounded-full {{ $estadoColors[$pedido->estado] ?? 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst(str_replace('_', ' ', $pedido->estado)) }}
                        </span>
                    </div>
                </div>

                @if($pedido->observaciones)
                    <p class="text-sm text-gray-600 mb-4 italic">Obs: {{ $pedido->observaciones }}</p>
                @endif

                <table class="min-w-full divide-y divide-gray-200 mb-6">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Producto</th>
                            <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Cant.</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">P. Unit.</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Estado Cocina</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($pedido->detalles as $detalle)
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-900">
                                    <div>{{ $detalle->producto->nombre ?? 'Producto' }}</div>
                                    @if($detalle->observaciones)
                                        <div class="text-xs text-gray-400 italic">{{ $detalle->observaciones }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center text-sm text-gray-700">{{ $detalle->cantidad }}</td>
                                <td class="px-4 py-3 text-right text-sm text-gray-700">Bs. {{ number_format($detalle->precio_unit, 2) }}</td>
                                <td class="px-4 py-3 text-right text-sm font-medium text-gray-900">Bs. {{ number_format($detalle->cantidad * $detalle->precio_unit, 2) }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 text-xs rounded-full
                                        @if($detalle->estado_cocina === 'pendiente') bg-yellow-100 text-yellow-800
                                        @elseif($detalle->estado_cocina === 'en_preparacion') bg-blue-100 text-blue-800
                                        @else bg-green-100 text-green-800 @endif">
                                        {{ ucfirst($detalle->estado_cocina) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-4 text-center text-gray-500">Sin productos.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="flex justify-end">
                    <div class="w-64">
                        <div class="flex justify-between text-sm text-gray-600 mb-1">
                            <span>Subtotal:</span>
                            <span>Bs. {{ number_format($pedido->subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm text-gray-600 mb-1">
                            <span>IVA (13%):</span>
                            <span>Bs. {{ number_format($pedido->impuesto, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-base font-bold text-gray-900 pt-2 border-t">
                            <span>Total:</span>
                            <span>Bs. {{ number_format($pedido->total, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-6 bg-gray-50 border-t flex justify-between items-center">
                <a href="{{ route('pedidos.index') }}" class="text-gray-600 hover:text-gray-900 text-sm">
                    ← Volver a Pedidos
                </a>
                <div class="flex gap-3">
                    @if($pedido->puedeModificarse() && auth()->user()->isMesero())
                        <a href="{{ route('pedidos.edit', $pedido) }}"
                           class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700">
                            Editar Pedido
                        </a>
                        <form action="{{ route('pedidos.enviar-cocina', $pedido) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md text-sm hover:bg-green-700">
                                Enviar a Cocina
                            </button>
                        </form>
                    @endif
                    @if($pedido->puedeCancelarse())
                        <form action="{{ route('pedidos.destroy', $pedido) }}" method="POST"
                              onsubmit="return confirm('¿Cancelar este pedido?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md text-sm hover:bg-red-700">
                                Cancelar Pedido
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection