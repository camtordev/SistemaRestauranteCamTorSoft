@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Pedidos') }}</h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">{{ session('error') }}</div>
        @endif

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-4 bg-white border-b border-gray-200">
                <form method="GET" action="{{ route('pedidos.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
                        <select name="estado" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                            <option value="">Todos</option>
                            @foreach(['pendiente','en_preparacion','listo_servir','pendiente_pago','completado','cancelado'] as $estado)
                                <option value="{{ $estado }}" {{ ($filters['estado'] ?? '') == $estado ? 'selected' : '' }}>
                                    {{ ucfirst(str_replace('_', ' ', $estado)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Mesa</label>
                        <select name="mesa_id" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                            <option value="">Todas</option>
                            @foreach($mesas as $mesa)
                                <option value="{{ $mesa->id }}" {{ ($filters['mesa_id'] ?? '') == $mesa->id ? 'selected' : '' }}>
                                    Mesa {{ $mesa->numero }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Fecha</label>
                        <input type="date" name="fecha" value="{{ $filters['fecha'] ?? '' }}" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                    </div>
                    <div class="flex items-end gap-2">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700">Filtrar</button>
                        <a href="{{ route('pedidos.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-sm hover:bg-gray-300">Limpiar</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Pedidos</h3>
                    @if(auth()->user()->isMesero() || auth()->user()->isAdmin())
                        <a href="{{ route('pedidos.create') }}"
                           class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition">
                            Nuevo Pedido
                        </a>
                    @endif
                </div>

                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mesa</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mesero</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($pedidos as $pedido)
                            <tr>
                                <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $pedido->id }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900">Mesa {{ $pedido->mesa->numero ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm text-gray-500">{{ $pedido->user->name ?? '-' }}</td>
                                <td class="px-4 py-3">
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
                                    <span class="px-2 py-1 text-xs rounded-full {{ $estadoColors[$pedido->estado] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst(str_replace('_', ' ', $pedido->estado)) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm font-medium text-gray-900">Bs. {{ number_format($pedido->total, 2) }}</td>
                                <td class="px-4 py-3 text-sm text-gray-500">{{ $pedido->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3 text-right text-sm font-medium">
                                    <a href="{{ route('pedidos.show', $pedido) }}" class="text-indigo-600 hover:text-indigo-900 mr-2">Ver</a>
                                    @if($pedido->puedeModificarse())
                                        <a href="{{ route('pedidos.edit', $pedido) }}" class="text-indigo-600 hover:text-indigo-900 mr-2">Editar</a>
                                    @endif
                                    @if($pedido->puedeCancelarse())
                                        <form action="{{ route('pedidos.destroy', $pedido) }}" method="POST" class="inline"
                                              onsubmit="return confirm('¿Cancelar este pedido?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">Cancelar</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-gray-500">No hay pedidos registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection