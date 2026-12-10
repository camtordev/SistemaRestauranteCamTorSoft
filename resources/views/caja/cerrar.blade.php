<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Cerrar Caja
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">

            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Cerrar Caja</h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Resumen del dia: {{ $caja->fecha_apertura->format('d/m/Y H:i') }} —
                        Ventas: {{ $caja->numero_transacciones }} transacciones / Bs. {{ number_format($caja->total_ventas, 2) }}
                    </p>
                </div>

                <form method="POST" action="{{ route('caja.cerrar') }}" class="p-6 space-y-6">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Monto en Caja (Bs.)</label>
                        <input type="number" name="monto_final" step="0.01" min="0"
                               class="w-full border border-gray-300 rounded px-3 py-2 text-lg font-bold"
                               placeholder="0.00" required>
                        <p class="text-xs text-gray-500 mt-1">Monto total en caja (efectivo inicial + ventas en efectivo)</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Observaciones (opcional)</label>
                        <textarea name="observaciones" rows="3" maxlength="500"
                                  class="w-full border border-gray-300 rounded px-3 py-2 text-sm"
                                  placeholder="Notas sobre el cierre de caja..."></textarea>
                    </div>

                    <div class="flex gap-3">
                        <a href="{{ route('caja.index') }}"
                           class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-4 rounded text-center">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="flex-1 bg-red-500 hover:bg-red-600 text-white font-bold py-3 px-4 rounded">
                            Confirmar Cierre
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>