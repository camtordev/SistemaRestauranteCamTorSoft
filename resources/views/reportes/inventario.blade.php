<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Reporte de Inventario
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Resumen --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                    <div class="text-xs text-gray-500 uppercase tracking-wider">Total Ingredientes</div>
                    <div class="mt-1 text-xl font-bold text-gray-900">{{ $reporte['total_ingredientes'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                    <div class="text-xs text-gray-500 uppercase tracking-wider">Valor Total Inventario</div>
                    <div class="mt-1 text-xl font-bold text-green-600">Bs. {{ number_format($reporte['valor_total_inventario'], 2) }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                    <div class="text-xs text-gray-500 uppercase tracking-wider">Bajo Stock</div>
                    <div class="mt-1 text-xl font-bold text-yellow-600">{{ $reporte['bajo_stock']->count() }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                    <div class="text-xs text-gray-500 uppercase tracking-wider">Sin Stock</div>
                    <div class="mt-1 text-xl font-bold text-red-600">{{ $reporte['sin_stock']->count() }}</div>
                </div>
            </div>

            {{-- Acciones --}}
            <div class="flex gap-2 mb-6">
                <a href="{{ route('reportes.inventario.pdf') }}"
                   class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded text-sm">
                    Exportar PDF
                </a>
                <a href="{{ route('reportes.inventario.excel') }}"
                   class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded text-sm">
                    Exportar Excel
                </a>
            </div>

            {{-- Tabla --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Stock Actual de Ingredientes</h3>
                </div>
                <div class="p-6 overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ingrediente</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Unidad</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Stock Actual</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Stock Min.</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Precio Unit.</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Valor Total</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($reporte['ingredientes'] as $ing)
                                <tr class="{{ $ing->estaBajoStock() ? 'bg-red-50' : '' }}">
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $ing->nombre }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-500">{{ $ing->unidad_medida }}</td>
                                    <td class="px-4 py-3 text-sm text-right font-bold {{ $ing->estaBajoStock() ? 'text-red-600' : 'text-gray-900' }}">
                                        {{ number_format($ing->stock_actual, 3) }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-right text-gray-500">{{ number_format($ing->stock_minimo, 3) }}</td>
                                    <td class="px-4 py-3 text-sm text-right text-gray-900">Bs. {{ number_format($ing->precio_unitario, 2) }}</td>
                                    <td class="px-4 py-3 text-sm text-right text-gray-900">Bs. {{ number_format($ing->stock_actual * $ing->precio_unitario, 2) }}</td>
                                    <td class="px-4 py-3 text-center">
                                        @if($ing->stock_actual == 0)
                                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Sin Stock</span>
                                        @elseif($ing->estaBajoStock())
                                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Bajo Stock</span>
                                        @else
                                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">OK</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Movimientos de hoy --}}
            @if($reporte['movimientos_hoy']->isNotEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                    <div class="p-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Movimientos de Hoy</h3>
                    </div>
                    <div class="p-6 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Hora</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipo</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ingrediente</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Cantidad</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Usuario</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Obs.</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($reporte['movimientos_hoy'] as $mov)
                                    <tr class="{{ $mov->tipo === 'entrada' ? 'bg-green-50' : 'bg-red-50' }}">
                                        <td class="px-4 py-3 text-xs text-gray-500">{{ $mov->fecha->format('H:i') }}</td>
                                        <td class="px-4 py-3 text-xs">
                                            <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $mov->tipo === 'entrada' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ ucfirst($mov->tipo) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-xs text-gray-900">{{ $mov->ingrediente->nombre }}</td>
                                        <td class="px-4 py-3 text-xs text-right font-bold {{ $mov->tipo === 'entrada' ? 'text-green-700' : 'text-red-700' }}">
                                            {{ $mov->tipo === 'entrada' ? '+' : '-' }}{{ number_format($mov->cantidad, 3) }}
                                        </td>
                                        <td class="px-4 py-3 text-xs text-gray-500">{{ $mov->user->name }}</td>
                                        <td class="px-4 py-3 text-xs text-gray-400">{{ $mov->observaciones ?? '-' }}</td>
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