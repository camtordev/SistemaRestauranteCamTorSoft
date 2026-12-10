@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Editar Pedido') }}</h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('pedidos.update', $pedido) }}">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <p class="text-sm text-gray-600 mb-2">
                                <span class="font-medium">Mesa:</span> {{ $pedido->mesa->numero }}
                            </p>
                            <div class="mb-4">
                                <x-input-label for="observaciones" value="Observaciones" />
                                <textarea id="observaciones" name="observaciones" rows="3"
                                          class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm">{{ old('observaciones', $pedido->observaciones) }}</textarea>
                            </div>

                            <p class="text-sm text-gray-600 mb-2">
                                <span class="font-medium">Items:</span> <span id="item-count" class="text-indigo-600 font-bold">0</span>
                            </p>
                            <p class="text-sm text-gray-600 mb-4">
                                <span class="font-medium">Subtotal:</span>
                                <span id="subtotal-display" class="text-green-600 font-bold">Bs. 0.00</span>
                            </p>

                            <button type="submit" id="btn-actualizar"
                                    class="w-full px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition disabled:opacity-50"
                                    disabled>
                                Actualizar Pedido
                            </button>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Items del Pedido</h3>

                            <div id="items-actuales" class="mb-6 p-4 bg-gray-50 rounded-lg">
                                @forelse($pedido->detalles as $detalle)
                                    <div class="flex items-center gap-3 mb-2" data-item-id="{{ $detalle->producto_id }}">
                                        <span class="text-sm font-medium text-gray-900 w-48 truncate">{{ $detalle->producto->nombre ?? 'Producto' }}</span>
                                        <input type="number" min="1" value="{{ $detalle->cantidad }}"
                                               class="w-16 border-gray-300 rounded-md shadow-sm text-sm text-center cantidad-item">
                                        <input type="text" value="{{ $detalle->observaciones }}"
                                               placeholder="Obs."
                                               class="flex-1 border-gray-300 rounded-md shadow-sm text-sm obs-item">
                                        <span class="text-sm text-gray-600 w-20 text-right">Bs. {{ number_format($detalle->precio_unit, 2) }}</span>
                                        <button type="button" onclick="this.closest('[data-item-id]').remove(); contarItems();"
                                                class="text-red-500 hover:text-red-700 text-xs">✕</button>
                                        <input type="hidden" name="items[][producto_id]" value="{{ $detalle->producto_id }}">
                                        <input type="hidden" name="items[][cantidad]" class="input-cantidad" value="{{ $detalle->cantidad }}">
                                        <input type="hidden" name="items[][observaciones]" class="input-obs" value="{{ $detalle->observaciones }}">
                                    </div>
                                @empty
                                    <p class="text-gray-500 text-sm text-center py-2">Sin productos</p>
                                @endforelse
                            </div>

                            <h4 class="text-base font-semibold text-gray-800 mb-3 border-t pt-4">Agregar más productos</h4>

                            @forelse($productos as $categoriaNombre => $items)
                                <div class="mb-6">
                                    <h5 class="text-sm font-semibold text-gray-600 uppercase tracking-wide mb-2">{{ $categoriaNombre }}</h5>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                        @foreach($items as $producto)
                                            <div class="border border-gray-200 rounded-lg p-3 hover:border-indigo-300 transition">
                                                <div class="flex justify-between items-start">
                                                    <div>
                                                        <p class="text-sm font-medium text-gray-900">{{ $producto->nombre }}</p>
                                                        <p class="text-xs font-bold text-indigo-600">Bs. {{ number_format($producto->precio, 2) }}</p>
                                                    </div>
                                                </div>
                                                <div class="mt-2 flex items-center gap-2">
                                                    <input type="number" min="1" value="1"
                                                           id="cantidad_{{ $producto->id }}"
                                                           class="w-16 border-gray-300 rounded-md shadow-sm text-sm text-center">
                                                    <input type="text"
                                                           id="obs_{{ $producto->id }}"
                                                           placeholder="Obs."
                                                           class="flex-1 border-gray-300 rounded-md shadow-sm text-sm">
                                                    <button type="button"
                                                            onclick="agregarItem({{ $producto->id }}, '{{ addslashes($producto->nombre) }}', {{ $producto->precio }})"
                                                            class="px-3 py-1 bg-indigo-100 text-indigo-700 text-xs font-medium rounded hover:bg-indigo-200">
                                                        +
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-500 text-center py-4">No hay productos disponibles.</p>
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
            items.push({ producto_id: productoId, nombre: productoNombre, cantidad, observaciones: obs, precio });
        }

        renderItems();
        actualizarTotales();

        document.getElementById('cantidad_' + productoId).value = 1;
        document.getElementById('obs_' + productoId).value = '';
    }

    function renderItems() {
        const container = document.getElementById('items-actuales');
        let html = '';

        document.querySelectorAll('[data-item-id]').forEach(row => {
            const cantidad = row.querySelector('.cantidad-item').value;
            const obs = row.querySelector('.obs-item').value;
            const nombre = row.querySelector('.text-gray-900').textContent;
            const precio = parseFloat(row.querySelector('.text-gray-600').textContent.replace('Bs. ', ''));

            html += `<div class="flex items-center gap-3 mb-2" data-item-id="${row.dataset.itemId}">
                <span class="text-sm font-medium text-gray-900 w-48 truncate">${nombre}</span>
                <input type="number" min="1" value="${cantidad}" class="w-16 border-gray-300 rounded-md shadow-sm text-sm text-center cantidad-item" onchange="updateHidden(this)">
                <input type="text" value="${obs}" class="flex-1 border-gray-300 rounded-md shadow-sm text-sm obs-item" onchange="updateHiddenObs(this)">
                <span class="text-sm text-gray-600 w-20 text-right">Bs. ${precio.toFixed(2)}</span>
                <button type="button" onclick="this.closest('[data-item-id]').remove(); contarItems();" class="text-red-500 hover:text-red-700 text-xs">✕</button>
            </div>`;
        });

        items.forEach((item, index) => {
            html += `<div class="flex items-center gap-3 mb-2" data-new-item="${index}">
                <span class="text-sm font-medium text-gray-900 w-48 truncate">${item.nombre}</span>
                <input type="number" min="1" value="${item.cantidad}" class="w-16 border-gray-300 rounded-md shadow-sm text-sm text-center cantidad-item" onchange="updateNewCantidad(${index}, this.value)">
                <input type="text" value="${item.observaciones || ''}" class="flex-1 border-gray-300 rounded-md shadow-sm text-sm obs-item" onchange="updateNewObs(${index}, this.value)">
                <span class="text-sm text-gray-600 w-20 text-right">Bs. ${item.precio.toFixed(2)}</span>
                <button type="button" onclick="this.closest('[data-new-item]').remove(); eliminarItem(${index});" class="text-red-500 hover:text-red-700 text-xs">✕</button>
                <input type="hidden" name="items[][producto_id]" value="${item.producto_id}">
                <input type="hidden" name="items[][cantidad]" class="input-cantidad" value="${item.cantidad}">
                <input type="hidden" name="items[][observaciones]" class="input-obs" value="${item.observaciones || ''}">
            </div>`;
        });

        container.innerHTML = html || '<p class="text-gray-500 text-sm text-center py-2">Sin productos</p>';
        contarItems();
    }

    function updateHidden(row) {
        const container = row.closest('[data-item-id]');
        const cantidad = row.value;
        container.querySelector('.input-cantidad').value = cantidad;
    }

    function updateNewCantidad(index, value) {
        items[index].cantidad = parseInt(value);
    }

    function updateNewObs(index, value) {
        items[index].observaciones = value;
    }

    function updateHiddenObs(row) {
        const container = row.closest('[data-item-id]');
        container.querySelector('.input-obs').value = row.value;
    }

    function eliminarItem(index) {
        items.splice(index, 1);
        renderItems();
        actualizarTotales();
    }

    function contarItems() {
        const existentes = document.querySelectorAll('[data-item-id]').length;
        const total = existentes + items.reduce((sum, i) => sum + i.cantidad, 0);
        document.getElementById('item-count').textContent = total;
        document.getElementById('btn-actualizar').disabled = existentes === 0 && items.length === 0;
    }

    function actualizarTotales() {
        let subtotal = 0;
        document.querySelectorAll('[data-item-id]').forEach(row => {
            const cantidad = parseInt(row.querySelector('.cantidad-item').value) || 0;
            const precio = parseFloat(row.querySelector('.text-gray-600').textContent.replace('Bs. ', '')) || 0;
            subtotal += cantidad * precio;
        });
        subtotal += items.reduce((sum, i) => sum + (i.cantidad * i.precio), 0);
        document.getElementById('subtotal-display').textContent = 'Bs. ' + subtotal.toFixed(2);
    }

    document.addEventListener('DOMContentLoaded', () => {
        renderItems();
        actualizarTotales();

        document.querySelectorAll('.cantidad-item, .obs-item').forEach(el => {
            el.addEventListener('change', () => { actualizarTotales(); });
        });
    });
</script>
@endsection