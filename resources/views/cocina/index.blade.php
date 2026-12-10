<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Panel de Cocina
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Pendientes por aceptar --}}
                <div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-4 border-b border-gray-200 bg-yellow-50">
                            <h3 class="text-lg font-medium text-yellow-800">
                                Pendientes
                                <span class="ml-2 text-sm font-normal">({{ $pedidosPendientes->count() }})</span>
                            </h3>
                        </div>
                        <div class="p-4 space-y-4 max-h-screen overflow-y-auto">
                            @forelse($pedidosPendientes as $pedido)
                                <div class="border border-yellow-200 rounded-lg p-4 bg-yellow-50">
                                    <div class="flex justify-between items-start mb-3">
                                        <div>
                                            <span class="font-bold text-gray-900">Pedido #{{ $pedido->id }}</span>
                                            <span class="ml-2 text-sm text-gray-600">Mesa {{ $pedido->mesa->numero ?? '-' }}</span>
                                        </div>
                                        <span class="text-xs text-gray-500">{{ $pedido->created_at->format('H:i') }}</span>
                                    </div>
                                    <ul class="mb-3 space-y-1">
                                        @foreach($pedido->detalles as $detalle)
                                            <li class="text-sm text-gray-700 flex justify-between">
                                                <span>{{ $detalle->cantidad }}x {{ $detalle->producto->nombre ?? 'Producto' }}
                                                    @if($detalle->observaciones)
                                                        <span class="text-xs text-gray-400">({{ $detalle->observaciones }})</span>
                                                    @endif
                                                </span>
                                            </li>
                                        @endforeach
                                    </ul>
                                    @if($pedido->observaciones)
                                        <p class="text-xs text-gray-500 mb-3 italic">Nota: {{ $pedido->observaciones }}</p>
                                    @endif
                                    <form method="POST" action="{{ route('cocina.aceptar', $pedido) }}">
                                        @csrf
                                        <button class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded text-sm">
                                            Aceptar y Preparar
                                        </button>
                                    </form>
                                </div>
                            @empty
                                <p class="text-gray-400 text-center py-8">No hay pedidos pendientes.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- En preparacion --}}
                <div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-4 border-b border-gray-200 bg-blue-50">
                            <h3 class="text-lg font-medium text-blue-800">
                                En Preparacion
                                <span class="ml-2 text-sm font-normal">({{ $pedidosEnPreparacion->count() }})</span>
                            </h3>
                        </div>
                        <div class="p-4 space-y-4 max-h-screen overflow-y-auto">
                            @forelse($pedidosEnPreparacion as $pedido)
                                <div class="border border-blue-200 rounded-lg p-4 bg-blue-50">
                                    <div class="flex justify-between items-start mb-3">
                                        <div>
                                            <span class="font-bold text-gray-900">Pedido #{{ $pedido->id }}</span>
                                            <span class="ml-2 text-sm text-gray-600">Mesa {{ $pedido->mesa->numero ?? '-' }}</span>
                                        </div>
                                        <span class="text-xs text-gray-500">{{ $pedido->created_at->format('H:i') }}</span>
                                    </div>
                                    <ul class="space-y-2">
                                        @foreach($pedido->detalles as $detalle)
                                            <li class="flex items-center justify-between py-2 px-3 rounded border {{ $detalle->estado_cocina === 'listo' ? 'bg-green-100 border-green-300' : 'bg-white border-gray-200' }}">
                                                <div>
                                                    <span class="text-sm font-medium {{ $detalle->estado_cocina === 'listo' ? 'text-green-800 line-through' : 'text-gray-900' }}">
                                                        {{ $detalle->cantidad }}x {{ $detalle->producto->nombre ?? 'Producto' }}
                                                    </span>
                                                    @if($detalle->observaciones)
                                                        <br><span class="text-xs text-gray-400">Nota: {{ $detalle->observaciones }}</span>
                                                    @endif
                                                </div>
                                                <form method="POST" action="{{ route('cocina.toggle-item', $detalle) }}">
                                                    @csrf
                                                    <button class="text-xs font-bold px-3 py-1 rounded {{ $detalle->estado_cocina === 'listo' ? 'bg-gray-300 text-gray-700 hover:bg-gray-400' : 'bg-green-500 text-white hover:bg-green-600' }}">
                                                        {{ $detalle->estado_cocina === 'listo' ? 'Desmarcar' : 'Listo' }}
                                                    </button>
                                                </form>
                                            </li>
                                        @endforeach
                                    </ul>
                                    @if($pedido->observaciones)
                                        <p class="text-xs text-gray-500 mt-3 italic">Nota general: {{ $pedido->observaciones }}</p>
                                    @endif
                                </div>
                            @empty
                                <p class="text-gray-400 text-center py-8">No hay pedidos en preparacion.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        setInterval(function () {
            fetch(window.location.href)
                .then(r => r.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newContent = doc.querySelector('.max-w-7xl');
                    if (newContent) {
                        document.querySelector('.max-w-7xl').innerHTML = newContent.innerHTML;
                    }
                });
        }, 15000);
    </script>
    @endpush
</x-app-layout>
