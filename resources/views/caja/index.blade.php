<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Caja
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Caja status --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 border-b border-gray-200 {{ $caja ? 'bg-green-50' : 'bg-gray-50' }}">
                    @if($caja)
                        <div class="flex justify-between items-center">
                            <div>
                                <h3 class="text-lg font-medium text-green-800">Caja Abierta</h3>
                                <p class="text-sm text-green-600 mt-1">
                                    Apertura: {{ $caja->fecha_apertura->format('d/m/Y H:i') }} |
                                    Monto inicial: Bs. {{ number_format($caja->monto_inicial, 2) }} |
                                    Ventas: Bs. {{ number_format($caja->total_ventas, 2) }} ({{ $caja->numero_transacciones }} transacciones)
                                </p>
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ route('caja.movimientos') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded text-sm">
                                    Ver Movimientos
                                </a>
                                <form method="GET" action="{{ route('caja.cerrar.form') }}">
                                    <button class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded text-sm">
                                        Cerrar Caja
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="flex justify-between items-center">
                            <div>
                                <h3 class="text-lg font-medium text-gray-800">Caja Cerrada</h3>
                                <p class="text-sm text-gray-600 mt-1">Abre la caja para comenzar a cobrar.</p>
                            </div>
                            <form method="POST" action="{{ route('caja.abrir') }}" class="flex gap-2">
                                @csrf
                                <input type="number" name="monto_inicial" placeholder="Monto inicial (Bs.)"
                                       class="border border-gray-300 rounded px-3 py-2 text-sm w-40" step="0.01" min="0" required>
                                <button class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded text-sm">
                                    Abrir Caja
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Pedidos pendientes de pago --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-medium text-gray-900">Pedidos Pendientes de Pago ({{ $pedidosPendientes->count() }})</h3>
                        <a href="{{ route('caja.historia') }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                            Ver Historial de Facturas
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    @if($pedidosPendientes->isEmpty())
                        <p class="text-gray-500 text-center py-8">No hay pedidos pendientes de pago.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pedido</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mesa</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mozo</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hora</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Accion</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($pedidosPendientes as $pedido)
                                        <tr>
                                            <td class="px-4 py-3 text-sm font-medium text-gray-900">#{{ $pedido->id }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-900">Mesa {{ $pedido->mesa->numero ?? '-' }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-500">{{ $pedido->user->name ?? '-' }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-900 font-bold">Bs. {{ number_format($pedido->total, 2) }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-500">{{ $pedido->created_at->format('H:i') }}</td>
                                            <td class="px-4 py-3 text-right">
                                                <a href="{{ route('caja.cobrar', $pedido) }}"
                                                   class="bg-green-500 hover:bg-green-600 text-white font-bold py-1 px-3 rounded text-xs">
                                                    Cobrar
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>