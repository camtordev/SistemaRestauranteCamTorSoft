<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Factura {{ $factura->numero_factura }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-center">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Pago Confirmado</h3>
                    <p class="text-gray-600">Factura <strong>{{ $factura->numero_factura }}</strong></p>
                    <p class="text-gray-600">Total: <strong class="text-indigo-600">Bs. {{ number_format($factura->total, 2) }}</strong></p>
                    <p class="text-gray-500 text-sm">Metodo de pago: {{ ucfirst($factura->metodo_pago) }}</p>
                    <p class="text-gray-500 text-sm">{{ $factura->fecha->format('d/m/Y H:i') }}</p>
                </div>

                <div class="p-6 border-t border-gray-200">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Detalle</h4>
                    <table class="min-w-full mb-4">
                        <thead>
                            <tr>
                                <th class="text-left text-xs font-medium text-gray-500 uppercase">Producto</th>
                                <th class="text-center text-xs font-medium text-gray-500 uppercase">Cant.</th>
                                <th class="text-right text-xs font-medium text-gray-500 uppercase">Precio</th>
                                <th class="text-right text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($factura->pedido->detalles as $detalle)
                                <tr>
                                    <td class="py-2 text-sm text-gray-900">{{ $detalle->producto->nombre ?? 'Producto' }}</td>
                                    <td class="py-2 text-sm text-gray-900 text-center">{{ $detalle->cantidad }}</td>
                                    <td class="py-2 text-sm text-gray-900 text-right">Bs. {{ number_format($detalle->precio_unit, 2) }}</td>
                                    <td class="py-2 text-sm text-gray-900 text-right">Bs. {{ number_format($detalle->cantidad * $detalle->precio_unit, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="border-t border-gray-200 mt-2 pt-2">
                            <tr>
                                <td colspan="3" class="text-right text-sm text-gray-500">Subtotal:</td>
                                <td class="text-right text-sm text-gray-900">Bs. {{ number_format($factura->subtotal, 2) }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-right text-sm text-gray-500">IVA (13%):</td>
                                <td class="text-right text-sm text-gray-900">Bs. {{ number_format($factura->impuesto, 2) }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-right text-lg font-bold text-gray-900">Total:</td>
                                <td class="text-right text-lg font-bold text-indigo-600">Bs. {{ number_format($factura->total, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="p-6 border-t border-gray-200 flex gap-3">
                    <a href="{{ route('caja.index') }}"
                       class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-4 rounded text-center">
                        Volver a Caja
                    </a>
                    <a href="{{ route('caja.factura-pdf', $factura) }}"
                       class="flex-1 bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-3 px-4 rounded text-center">
                        Descargar PDF
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>