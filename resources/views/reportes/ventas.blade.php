<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Reporte de Ventas
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Filtros --}}
            <form method="GET" class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 p-4">
                <div class="flex gap-4 items-end flex-wrap">
                    <div>
                        <label class="block text-xs font-medium text-gray-500 uppercase mb-1">Desde</label>
                        <input type="date" name="fecha_inicio" value="{{ request('fecha_inicio') }}"
                               class="border border-gray-300 rounded px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 uppercase mb-1">Hasta</label>
                        <input type="date" name="fecha_fin" value="{{ request('fecha_fin') }}"
                               class="border border-gray-300 rounded px-3 py-2 text-sm">
                    </div>
                    <button type="submit" class="bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-2 px-4 rounded text-sm">
                        Generar
                    </button>
                    <a href="{{ route('reportes.ventas') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">
                        Limpiar
                    </a>
                    <div class="flex gap-2 ml-auto">
                        <a href="{{ route('reportes.ventas.pdf', request()->only(['fecha_inicio', 'fecha_fin'])) }}"
                           class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded text-sm">
                            PDF
                        </a>
                        <a href="{{ route('reportes.ventas.excel', request()->only(['fecha_inicio', 'fecha_fin'])) }}"
                           class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded text-sm">
                            Excel
                        </a>
                    </div>
                </div>
            </form>

            {{-- Resumen --}}
            @if(!empty($reporte['facturas']))
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                        <div class="text-xs text-gray-500 uppercase tracking-wider">Total Ventas</div>
                        <div class="mt-1 text-xl font-bold text-green-600">Bs. {{ number_format($reporte['total_ventas'], 2) }}</div>
                    </div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                        <div class="text-xs text-gray-500 uppercase tracking-wider">Subtotal</div>
                        <div class="mt-1 text-xl font-bold text-gray-900">Bs. {{ number_format($reporte['total_subtotal'], 2) }}</div>
                    </div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                        <div class="text-xs text-gray-500 uppercase tracking-wider">IVA</div>
                        <div class="mt-1 text-xl font-bold text-gray-900">Bs. {{ number_format($reporte['total_impuesto'], 2) }}</div>
                    </div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                        <div class="text-xs text-gray-500 uppercase tracking-wider">Numero Facturas</div>
                        <div class="mt-1 text-xl font-bold text-gray-900">{{ $reporte['numero_facturas'] }}</div>
                    </div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                        <div class="text-xs text-gray-500 uppercase tracking-wider">Promedio/Factura</div>
                        <div class="mt-1 text-xl font-bold text-gray-900">
                            Bs. {{ $reporte['numero_facturas'] > 0 ? number_format($reporte['total_ventas'] / $reporte['numero_facturas'], 2) : '0.00' }}
                        </div>
                    </div>
                </div>

                {{-- Metodo de pago breakdown --}}
                <div class="grid grid-cols-3 gap-4 mb-6">
                    @foreach(['efectivo' => 'Efectivo', 'tarjeta' => 'Tarjeta', 'mixto' => 'Mixto'] as $key => $label)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                            <div class="text-xs text-gray-500 uppercase tracking-wider">{{ $label }}</div>
                            <div class="mt-1 text-lg font-bold text-gray-900">
                                Bs. {{ number_format($reporte['por_metodo'][$key] ?? 0, 2) }}
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Tabla --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Detalle de Facturas</h3>
                    </div>
                    <div class="p-6 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Factura</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mesa</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mozo</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Metodo</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">IVA</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($reporte['facturas'] as $factura)
                                    <tr>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $factura->numero_factura }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-500">{{ $factura->fecha->format('d/m/Y H:i') }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-500">Mesa {{ $factura->pedido->mesa->numero ?? '-' }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-500">{{ $factura->pedido->user->name ?? '-' }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-500">{{ ucfirst($factura->metodo_pago) }}</td>
                                        <td class="px-4 py-3 text-sm text-right text-gray-900">Bs. {{ number_format($factura->subtotal, 2) }}</td>
                                        <td class="px-4 py-3 text-sm text-right text-gray-500">Bs. {{ number_format($factura->impuesto, 2) }}</td>
                                        <td class="px-4 py-3 text-sm text-right font-bold text-gray-900">Bs. {{ number_format($factura->total, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-12 text-center">
                    <p class="text-gray-500">Seleccione un rango de fechas y haga clic en "Generar" para ver el reporte.</p>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>