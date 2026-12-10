<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Historial de Facturas
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Filtros --}}
            <form method="GET" class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 p-4">
                <div class="flex gap-4 items-end">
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
                        Filtrar
                    </button>
                    <a href="{{ route('caja.historia') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">
                        Limpiar
                    </a>
                </div>
            </form>

            {{-- Lista --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Facturas Emitidas</h3>
                </div>
                <div class="p-6">
                    @if($facturas->isEmpty())
                        <p class="text-gray-500 text-center py-8">No hay facturas registradas.</p>
                    @else
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Factura</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pedido</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mesa</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Metodo</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($facturas as $factura)
                                    <tr>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $factura->numero_factura }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-500">{{ $factura->fecha->format('d/m/Y H:i') }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-500">#{{ $factura->pedido_id }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-500">Mesa {{ $factura->pedido->mesa->numero ?? '-' }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-500">{{ ucfirst($factura->metodo_pago) }}</td>
                                        <td class="px-4 py-3 text-sm">
                                            <span class="px-2 py-1 text-xs rounded-full {{ $factura->estado === 'emitida' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ ucfirst($factura->estado) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-900 text-right font-bold">Bs. {{ number_format($factura->total, 2) }}</td>
                                        <td class="px-4 py-3 text-right">
                                            <a href="{{ route('caja.factura-pdf', $factura) }}"
                                               class="text-indigo-600 hover:text-indigo-900 text-sm mr-2" target="_blank">
                                                PDF
                                            </a>
                                            @if($factura->estado === 'emitida')
                                                <form method="POST" action="{{ route('caja.anular', $factura) }}" class="inline"
                                                      onsubmit="return confirm('Anular esta factura?')">
                                                    @csrf
                                                    <button type="submit" class="text-red-600 hover:text-red-900 text-sm">Anular</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="mt-4">
                            {{ $facturas->withQueryString()->links() }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('caja.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">
                    Volver a Caja
                </a>
            </div>

        </div>
    </div>
</x-app-layout>