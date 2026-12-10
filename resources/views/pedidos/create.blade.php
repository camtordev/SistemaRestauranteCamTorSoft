@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Nuevo Pedido') }}</h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('error'))
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('pedidos.store') }}" id="pedido-form">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Datos del Pedido</h3>

                            <div class="mb-4">
                                <x-input-label for="mesa_id" value="Mesa *" />
                                <select id="mesa_id" name="mesa_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm">
                                    <option value="">-- Seleccionar Mesa --</option>
                                    @forelse($mesasLibres as $mesa)
                                        <option value="{{ $mesa->id }}" {{ old('mesa_id') == $mesa->id ? 'selected' : '' }}>
                                            Mesa {{ $mesa->numero }} ({{ $mesa->capacidad }} pers., {{ $mesa->zona }})
                                        </option>
                                    @empty
                                        <option value="" disabled>No hay mesas libres</option>
                                    @endforelse
                                </select>
                                @error('mesa_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-4">
                                <x-input-label for="observaciones" value="Observaciones" />
                                <textarea id="observaciones" name="observaciones" rows="3"
                                          class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm"
                                          placeholder="Notas adicionales...">{{ old('observaciones') }}</textarea>
                            </div>

                            <div class="mb-4">
                                <p class="text-sm text-gray-600">
                                    <span class="font-medium">Items agregados:</span>
                                    <span id="item-count" class="text-indigo-600 font-bold">0</span>
                                </p>
                                <p class="text-sm text-gray-600">
                                    <span class="font-medium">Subtotal:</span>
                                    <span id="subtotal-display" class="text-green-600 font-bold">Bs. 0.00</span>
                                </p>
                            </div>

                            <button type="submit" id="btn-crear"
                                    class="w-full px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition disabled:opacity-50 disabled:cursor-not-allowed"
                                    disabled>
                                Crear Pedido
                            </button>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Seleccionar Productos</h3>

                            @forelse($productos as $categoriaNombre => $items)
                                <div class="mb-6">
                                    <h4 class="text-base font-semibold text-gray-800 mb-2 uppercase text-sm tracking-wide border-b pb-1">
                                        {{ $categoriaNombre }}
                                    </h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                        @foreach($items as $producto)
                                            <div class="border border-gray-200 rounded-lg p-3 hover:border-indigo-300 transition">
                                                <div class="flex justify-between items-start">
                                                    <div class="flex-1 min-w-0">
                                                        <p class="text-sm font-medium text-gray-900">{{ $producto->nombre }}</p>
                                                        @if($producto->descripcion)
                                                            <p class="text-xs text-gray-500 mt-0.5">{{ Str::limit($producto->descripcion, 60) }}</p>
                                                        @endif
                                                        <p class="text-sm font-bold text-indigo-600 mt-1">Bs. {{ number_format($producto->precio, 2) }}</p>
                                                    </div>
                                                    @if($producto->imagen)
                                                        <img src="{{ asset('storage/' . $producto->imagen) }}"
                                                             class="w-12 h-12 rounded object-cover ml-2 flex-shrink-0">
                                                    @endif
                                                </div>
                                                <div class="mt-2 flex items-center gap-2">
                                                    <input type="number" min="1" value="1"
                                                           id="cantidad_{{ $producto->id }}"
                                                           class="w-16 border-gray-300 rounded-md shadow-sm text-sm text-center">
                                                    <input type="text"
                                                           id="obs_{{ $producto->id }}"
                                                           placeholder="Obs. (opcional)"
                                                           class="flex-1 border-gray-300 rounded-md shadow-sm text-sm">
                                                    <button type="button"
                                                            onclick="agregarItem({{ $producto->id }}, '{{ addslashes($producto->nombre) }}', {{ $producto->precio }})"
                                                            class="px-3 py-1 bg-indigo-100 text-indigo-700 text-xs font-medium rounded hover:bg-indigo-200 transition">
                                                        +
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-500 text-center py-8">No hay productos disponibles.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    let items = [];

    function agregarItem(productoId, productoNombre, precio) {
        const cantidad = parseInt(document.getElementById('cantidad_' + productoId).value) || 1;
        const obs = document.getElementById('obs_' + productoId).value.trim();

        const existe = items.find(i => i.producto_id === productoId);
        if (existe) {
            existe.cantidad += cantidad;
        } else {
            items.push({
                producto_id: productoId,
                cantidad: cantidad,
                observaciones: obs,
                precio: precio
            });
        }

        renderItems();
        actualizarTotales();

        document.getElementById('cantidad_' + productoId).value = 1;
        document.getElementById('obs_' + productoId).value = '';
    }

    function eliminarItem(index) {
        items.splice(index, 1);
        renderItems();
        actualizarTotales();
    }

    function renderItems() {
        const tbody = document.getElementById('items-table-body');
        if (!tbody) return;

        tbody.innerHTML = items.map((item, index) => `
            <tr class="border-b border-gray-100">
                <td class="py-2 text-sm text-gray-900">${item.nombre}</td>
                <td class="py-2 text-center">
                    <button type="button" onclick="cambiarCantidad(${index}, -1)" class="px-1 text-gray-500 hover:text-gray-700">−</button>
                    <span class="mx-1 text-sm font-medium">${item.cantidad}</span>
                    <button type="button" onclick="cambiarCantidad(${index}, 1)" class="px-1 text-gray-500 hover:text-gray-700">+</button>
                </td>
                <td class="py-2 text-right text-sm text-gray-700">Bs. ${(item.cantidad * item.precio).toFixed(2)}</td>
                <td class="py-2 text-right">
                    <button type="button" onclick="eliminarItem(${index})" class="text-red-500 hover:text-red-700 text-xs">✕</button>
                </td>
            </tr>
        `).join('');

        document.getElementById('item-count').textContent = items.reduce((sum, i) => sum + i.cantidad, 0);
    }

    function cambiarCantidad(index, delta) {
        items[index].cantidad = Math.max(1, items[index].cantidad + delta);
        renderItems();
        actualizarTotales();
    }

    function actualizarTotales() {
        const subtotal = items.reduce((sum, i) => sum + (i.cantidad * i.precio), 0);
        document.getElementById('subtotal-display').textContent = 'Bs. ' + subtotal.toFixed(2);
        document.getElementById('btn-crear').disabled = items.length === 0;
    }
</script>

@endsection