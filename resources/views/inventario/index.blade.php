<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Inventario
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

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

                {{-- Entrada de inventario --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                        <span class="text-green-600 mr-2">+</span> Entrada de Inventario
                    </h3>
                    <form method="POST" action="{{ route('inventario.entrada') }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-medium text-gray-500 uppercase mb-1">Ingrediente</label>
                            <select name="ingrediente_id" required
                                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                                <option value="">Seleccionar...</option>
                                @foreach($ingredientes as $ing)
                                    <option value="{{ $ing->id }}" {{ old('ingrediente_id') == $ing->id ? 'selected' : '' }}>
                                        {{ $ing->nombre }} ({{ $ing->stock_actual }} {{ $ing->unidad_medida }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 uppercase mb-1">Cantidad</label>
                            <input type="number" name="cantidad" step="0.001" min="0.001" required
                                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm" placeholder="0.000">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 uppercase mb-1">Observaciones</label>
                            <input type="text" name="observaciones" maxlength="500"
                                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm"
                                   placeholder="Compra, donacion, etc.">
                        </div>
                        <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded text-sm">
                            Registrar Entrada
                        </button>
                    </form>
                </div>

                {{-- Salida de inventario --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                        <span class="text-red-600 mr-2">-</span> Salida de Inventario
                    </h3>
                    <form method="POST" action="{{ route('inventario.salida') }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-medium text-gray-500 uppercase mb-1">Ingrediente</label>
                            <select name="ingrediente_id" required
                                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                                <option value="">Seleccionar...</option>
                                @foreach($ingredientes as $ing)
                                    <option value="{{ $ing->id }}" {{ old('ingrediente_id') == $ing->id ? 'selected' : '' }}>
                                        {{ $ing->nombre }} ({{ $ing->stock_actual }} {{ $ing->unidad_medida }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 uppercase mb-1">Cantidad</label>
                            <input type="number" name="cantidad" step="0.001" min="0.001" required
                                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm" placeholder="0.000">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 uppercase mb-1">Observaciones</label>
                            <input type="text" name="observaciones" maxlength="500"
                                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm"
                                   placeholder="Consumo, merma, etc.">
                        </div>
                        <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded text-sm">
                            Registrar Salida
                        </button>
                    </form>
                </div>

                {{-- Alertas y accesos rapidos --}}
                <div class="space-y-4">
                    {{-- Alertas --}}
                    @if($alertasStock->isNotEmpty())
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                            <h3 class="text-sm font-bold text-red-800 mb-2">Alertas de Stock</h3>
                            <ul class="space-y-1">
                                @foreach($alertasStock->take(5) as $ing)
                                    <li class="text-xs text-red-700 flex justify-between">
                                        <span>{{ $ing->nombre }}</span>
                                        <span>{{ number_format($ing->stock_actual, 3) }} / {{ number_format($ing->stock_minimo, 3) }} {{ $ing->unidad_medida }}</span>
                                    </li>
                                @endforeach
                            </ul>
                            @if($alertasStock->count() > 5)
                                <p class="text-xs text-red-600 mt-1">+ {{ $alertasStock->count() - 5 }} mas...</p>
                            @endif
                        </div>
                    @endif

                    {{-- Accesos rapidos --}}
                    <div class="bg-white border border-gray-200 rounded-lg p-4">
                        <h3 class="text-sm font-bold text-gray-700 mb-2">Administrar</h3>
                        <div class="flex gap-2">
                            <a href="{{ route('ingredientes.index') }}"
                               class="flex-1 bg-indigo-100 hover:bg-indigo-200 text-indigo-800 text-xs font-medium py-2 px-3 rounded text-center">
                                Ingredientes
                            </a>
                            <a href="{{ route('proveedores.index') }}"
                               class="flex-1 bg-indigo-100 hover:bg-indigo-200 text-indigo-800 text-xs font-medium py-2 px-3 rounded text-center">
                                Proveedores
                            </a>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Movimientos recientes --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900">Movimientos Recientes</h3>
                    <form method="GET" class="flex gap-2 items-center text-sm">
                        <select name="ingrediente_id" class="border border-gray-300 rounded px-2 py-1 text-xs">
                            <option value="">Todos</option>
                            @foreach($ingredientes as $ing)
                                <option value="{{ $ing->id }}" {{ request('ingrediente_id') == $ing->id ? 'selected' : '' }}>{{ $ing->nombre }}</option>
                            @endforeach
                        </select>
                        <input type="date" name="fecha_inicio" value="{{ request('fecha_inicio') }}"
                               class="border border-gray-300 rounded px-2 py-1 text-xs">
                        <input type="date" name="fecha_fin" value="{{ request('fecha_fin') }}"
                               class="border border-gray-300 rounded px-2 py-1 text-xs">
                        <button type="submit" class="bg-indigo-500 text-white px-3 py-1 rounded text-xs">Filtrar</button>
                        <a href="{{ route('inventario.index') }}" class="bg-gray-300 text-gray-700 px-3 py-1 rounded text-xs">Limpiar</a>
                    </form>
                </div>
                <div class="p-6">
                    @if($movimientos->isEmpty())
                        <p class="text-gray-500 text-center py-8">No hay movimientos registrados.</p>
                    @else
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipo</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ingrediente</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Cantidad</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Stock Anterior</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Stock Nuevo</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Usuario</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Obs.</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($movimientos as $mov)
                                    <tr class="{{ $mov->tipo === 'entrada' ? 'bg-green-50' : 'bg-red-50' }}">
                                        <td class="px-4 py-3 text-xs text-gray-500">{{ $mov->fecha->format('d/m H:i') }}</td>
                                        <td class="px-4 py-3 text-xs">
                                            <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $mov->tipo === 'entrada' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ ucfirst($mov->tipo) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-xs text-gray-900">{{ $mov->ingrediente->nombre ?? '-' }}</td>
                                        <td class="px-4 py-3 text-xs text-right font-bold {{ $mov->tipo === 'entrada' ? 'text-green-700' : 'text-red-700' }}">
                                            {{ $mov->tipo === 'entrada' ? '+' : '-' }}{{ number_format($mov->cantidad, 3) }}
                                        </td>
                                        <td class="px-4 py-3 text-xs text-right text-gray-500">{{ number_format($mov->stock_anterior, 3) }}</td>
                                        <td class="px-4 py-3 text-xs text-right text-gray-900">{{ number_format($mov->stock_nuevo, 3) }}</td>
                                        <td class="px-4 py-3 text-xs text-gray-500">{{ $mov->user->name ?? '-' }}</td>
                                        <td class="px-4 py-3 text-xs text-gray-400">{{ Str::limit($mov->observaciones, 20) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>