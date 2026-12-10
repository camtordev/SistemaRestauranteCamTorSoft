<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Resumen Diario — {{ $resumen['fecha'] }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-xs text-gray-500 uppercase tracking-wider">Pedidos Hoy</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $resumen['pedidos_hoy'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-xs text-gray-500 uppercase tracking-wider">Ventas Hoy</div>
                    <div class="mt-2 text-3xl font-bold text-green-600">Bs. {{ number_format($resumen['ventas_hoy'], 2) }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-xs text-gray-500 uppercase tracking-wider">Facturas</div>
                    <div class="mt-2 text-3xl font-bold text-indigo-600">{{ $resumen['numero_facturas'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-xs text-gray-500 uppercase tracking-wider">Promedio/Factura</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">
                        Bs. {{ $resumen['numero_facturas'] > 0 ? number_format($resumen['ventas_hoy'] / $resumen['numero_facturas'], 2) : '0.00' }}
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Pedidos por estado --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Pedidos por Estado</h3>
                    @if($resumen['pedidos_por_estado']->isEmpty())
                        <p class="text-gray-500 text-center py-4">Sin pedidos hoy.</p>
                    @else
                        <table class="min-w-full">
                            @foreach($resumen['pedidos_por_estado'] as $estado => $cantidad)
                                <tr class="border-b border-gray-100">
                                    <td class="py-2 text-sm text-gray-900">{{ ucfirst(str_replace('_', ' ', $estado)) }}</td>
                                    <td class="py-2 text-sm text-right font-bold text-gray-900">{{ $cantidad }}</td>
                                </tr>
                            @endforeach
                        </table>
                    @endif
                </div>

                {{-- Ventas por metodo --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Ventas por Metodo de Pago</h3>
                    @if($resumen['ventas_por_metodo']->isEmpty())
                        <p class="text-gray-500 text-center py-4">Sin ventas hoy.</p>
                    @else
                        <table class="min-w-full">
                            @foreach(['efectivo', 'tarjeta', 'mixto'] as $metodo)
                                @if(($resumen['ventas_por_metodo'][$metodo] ?? 0) > 0)
                                    <tr class="border-b border-gray-100">
                                        <td class="py-2 text-sm text-gray-900">{{ ucfirst($metodo) }}</td>
                                        <td class="py-2 text-sm text-right font-bold text-green-600">Bs. {{ number_format($resumen['ventas_por_metodo'][$metodo], 2) }}</td>
                                    </tr>
                                @endif
                            @endforeach
                        </table>
                    @endif
                </div>
            </div>

            {{-- Ultimas facturas --}}
            @if($resumen['facturas']->isNotEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                    <div class="p-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Ultimas Facturas del Dia</h3>
                    </div>
                    <div class="p-6 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Factura</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Hora</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Metodo</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($resumen['facturas']->take(10) as $factura)
                                    <tr>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $factura->numero_factura }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-500">{{ $factura->fecha->format('H:i') }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-500">{{ ucfirst($factura->metodo_pago) }}</td>
                                        <td class="px-4 py-3 text-sm text-right font-bold text-gray-900">Bs. {{ number_format($factura->total, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>