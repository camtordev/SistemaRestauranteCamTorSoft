<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Movimientos de Caja — {{ $caja->fecha_apertura->format('d/m/Y') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Resumen --}}
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                    <div class="text-xs text-gray-500 uppercase tracking-wider">Monto Inicial</div>
                    <div class="mt-1 text-xl font-bold text-gray-900">Bs. {{ number_format($movimientos['monto_inicial'], 2) }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                    <div class="text-xs text-gray-500 uppercase tracking-wider">Total Ventas</div>
                    <div class="mt-1 text-xl font-bold text-green-600">Bs. {{ number_format($movimientos['total_ventas'], 2) }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                    <div class="text-xs text-gray-500 uppercase tracking-wider">Transacciones</div>
                    <div class="mt-1 text-xl font-bold text-gray-900">{{ $movimientos['numero_transacciones'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                    <div class="text-xs text-gray-500 uppercase tracking-wider">Efectivo</div>
                    <div class="mt-1 text-xl font-bold text-blue-600">Bs. {{ number_format($movimientos['efectivo'], 2) }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                    <div class="text-xs text-gray-500 uppercase tracking-wider">Tarjeta</div>
                    <div class="mt-1 text-xl font-bold text-purple-600">Bs. {{ number_format($movimientos['tarjeta'], 2) }}</div>
                </div>
            </div>

            {{-- Detalle de ventas --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Detalle de Transacciones</h3>
                </div>
                <div class="p-6">
                    @if($movimientos['ventas']->isEmpty())
                        <p class="text-gray-500 text-center py-8">No hay transacciones registradas hoy.</p>
                    @else
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Factura</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Hora</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Metodo</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pedido</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mesa</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($movimientos['ventas'] as $factura)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-900">{{ $factura->numero_factura }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-500">{{ $factura->fecha->format('H:i') }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-500">{{ ucfirst($factura->metodo_pago) }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-500">#{{ $factura->pedido_id }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-500">Mesa {{ $factura->pedido->mesa->numero ?? '-' }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-900 text-right font-bold">Bs. {{ number_format($factura->total, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>

            <div class="mt-4 flex justify-between">
                <a href="{{ route('caja.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                    Volver
                </a>
                <a href="{{ route('caja.historia') }}" class="text-indigo-600 hover:text-indigo-900 font-medium">
                    Ver historial completo →
                </a>
            </div>

        </div>
    </div>
</x-app-layout>