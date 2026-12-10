<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Reporte de Productos Mas Vendidos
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
                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded text-sm">
                        Generar
                    </button>
                    <div class="flex gap-2 ml-auto">
                        <a href="{{ route('reportes.productos.pdf', request()->only(['fecha_inicio', 'fecha_fin'])) }}"
                           class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded text-sm">
                            PDF
                        </a>
                        <a href="{{ route('reportes.productos.excel', request()->only(['fecha_inicio', 'fecha_fin'])) }}"
                           class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">
                            Excel
                        </a>
                    </div>
                </div>
            </form>

            @if($reporte['productos']->isNotEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Productos Mas Vendidos</h3>
                    </div>
                    <div class="p-6 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Producto</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Categoria</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Cant. Vendida</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Num. Pedidos</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Ventas Totales</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($reporte['productos'] as $index => $item)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-500">{{ $index + 1 }}</td>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $item['producto']->nombre ?? 'Producto' }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-500">{{ $item['producto']->categoria->nombre ?? '-' }}</td>
                                        <td class="px-4 py-3 text-sm text-right font-bold text-indigo-600">{{ $item['cantidad_vendida'] }}</td>
                                        <td class="px-4 py-3 text-sm text-right text-gray-900">{{ $item['numero_pedidos'] }}</td>
                                        <td class="px-4 py-3 text-sm text-right font-bold text-gray-900">Bs. {{ number_format($item['ventas_totales'], 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-12 text-center">
                    <p class="text-gray-500">No hay datos de ventas de productos para el periodo seleccionado.</p>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>