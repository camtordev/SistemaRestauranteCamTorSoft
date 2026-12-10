<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Cobrar Pedido #{{ $pedido->id }} — Mesa {{ $pedido->mesa->numero }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Detalle del pedido --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Detalle del Pedido</h3>
                    </div>
                    <div class="p-4">
                        <table class="min-w-full">
                            <thead>
                                <tr>
                                    <th class="text-left text-xs font-medium text-gray-500 uppercase">Producto</th>
                                    <th class="text-center text-xs font-medium text-gray-500 uppercase">Cant.</th>
                                    <th class="text-right text-xs font-medium text-gray-500 uppercase">Precio</th>
                                    <th class="text-right text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($pedido->detalles as $detalle)
                                    <tr>
                                        <td class="py-2 text-sm text-gray-900">
                                            {{ $detalle->producto->nombre ?? 'Producto' }}
                                            @if($detalle->observaciones)
                                                <br><span class="text-xs text-gray-400">{{ $detalle->observaciones }}</span>
                                            @endif
                                        </td>
                                        <td class="py-2 text-sm text-gray-900 text-center">{{ $detalle->cantidad }}</td>
                                        <td class="py-2 text-sm text-gray-900 text-right">Bs. {{ number_format($detalle->precio_unit, 2) }}</td>
                                        <td class="py-2 text-sm text-gray-900 text-right">Bs. {{ number_format($detalle->cantidad * $detalle->precio_unit, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="border-t border-gray-200 mt-2 pt-2">
                                <tr>
                                    <td colspan="3" class="text-right text-sm text-gray-500">Subtotal:</td>
                                    <td class="text-right text-sm text-gray-900">Bs. {{ number_format($pedido->subtotal, 2) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-right text-sm text-gray-500">IVA (13%):</td>
                                    <td class="text-right text-sm text-gray-900">Bs. {{ number_format($pedido->impuesto, 2) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-right text-lg font-bold text-gray-900">Total:</td>
                                    <td class="text-right text-lg font-bold text-indigo-600">Bs. {{ number_format($pedido->total, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                {{-- Formulario de pago --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Metodo de Pago</h3>
                    </div>
                    <form method="POST" action="{{ route('caja.procesar-cobro', $pedido) }}" class="p-6 space-y-6">
                        @csrf

                        <div class="space-y-3">
                            <label class="block text-sm font-medium text-gray-700">Seleccionar metodo de pago:</label>
                            @foreach(['efectivo' => 'Efectivo', 'tarjeta' => 'Tarjeta', 'mixto' => 'Mixto (Efectivo + Tarjeta)'] as $value => $label)
                                <label class="flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 {{ old('metodo_pago') === $value ? 'bg-indigo-50 border-indigo-300' : '' }}">
                                    <input type="radio" name="metodo_pago" value="{{ $value }}"
                                           class="w-4 h-4 text-indigo-600 focus:ring-indigo-500"
                                           {{ old('metodo_pago') === $value ? 'checked' : '' }}
                                           required>
                                    <span class="ml-3 text-sm font-medium text-gray-900">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>

                        @error('metodo_pago')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror

                        <div class="flex gap-3">
                            <a href="{{ route('caja.index') }}"
                               class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-4 rounded text-center">
                                Cancelar
                            </a>
                            <button type="submit"
                                    class="flex-1 bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-4 rounded">
                                Confirmar Pago — Bs. {{ number_format($pedido->total, 2) }}
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>