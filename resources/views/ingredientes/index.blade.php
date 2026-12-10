<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Ingredientes
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Alertas de stock bajo --}}
            @if($alertasStock->isNotEmpty())
                <div class="mb-4 bg-red-50 border border-red-200 rounded-lg p-4">
                    <h3 class="text-sm font-bold text-red-800 mb-2">Alertas de Stock Bajo</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($alertasStock as $ing)
                            <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded">
                                {{ $ing->nombre }}: {{ $ing->stock_actual }} / {{ $ing->stock_minimo }} {{ $ing->unidad_medida }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Toolbar --}}
            <div class="flex justify-between items-center mb-4">
                <div class="flex gap-2">
                    <a href="{{ route('inventario.index') }}" class="bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-2 px-4 rounded text-sm">
                        Ir a Inventario
                    </a>
                </div>
                <a href="{{ route('ingredientes.create') }}"
                   class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded text-sm">
                    + Nuevo Ingrediente
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($ingredientes->isEmpty())
                        <p class="text-gray-500 text-center py-8">No hay ingredientes registrados.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Unidad</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Stock Actual</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Stock Min.</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Precio Unit.</th>
                                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Estado</th>
                                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($ingredientes as $ing)
                                        <tr class="{{ $ing->estaBajoStock() ? 'bg-red-50' : '' }}">
                                            <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $ing->nombre }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-500">{{ $ing->unidad_medida }}</td>
                                            <td class="px-4 py-3 text-sm text-right font-bold {{ $ing->estaBajoStock() ? 'text-red-600' : 'text-gray-900' }}">
                                                {{ number_format($ing->stock_actual, 3) }}
                                            </td>
                                            <td class="px-4 py-3 text-sm text-right text-gray-500">{{ number_format($ing->stock_minimo, 3) }}</td>
                                            <td class="px-4 py-3 text-sm text-right text-gray-900">Bs. {{ number_format($ing->precio_unitario, 2) }}</td>
                                            <td class="px-4 py-3 text-center">
                                                <span class="px-2 py-1 text-xs rounded-full {{ $ing->disponible ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                                    {{ $ing->disponible ? 'Activo' : 'Inactivo' }}
                                                </span>
                                                @if($ing->estaBajoStock())
                                                    <span class="ml-1 px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Bajo Stock</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                <a href="{{ route('ingredientes.edit', $ing) }}"
                                                   class="text-indigo-600 hover:text-indigo-900 text-sm mr-2">Editar</a>
                                                <form method="POST" action="{{ route('ingredientes.destroy', $ing) }}" class="inline"
                                                      onsubmit="return confirm('Eliminar este ingrediente?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900 text-sm">Eliminar</button>
                                                </form>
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