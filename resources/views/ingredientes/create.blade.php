<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nuevo Ingrediente
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('ingredientes.store') }}" class="p-6 space-y-6">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nombre *</label>
                        <input type="text" name="nombre" value="{{ old('nombre') }}" required maxlength="150"
                               class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                        @error('nombre') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Descripcion</label>
                        <textarea name="descripcion" rows="2" maxlength="500"
                                  class="w-full border border-gray-300 rounded px-3 py-2 text-sm">{{ old('descripcion') }}</textarea>
                        @error('descripcion') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Unidad de Medida *</label>
                            <select name="unidad_medida" required
                                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                                <option value="">Seleccionar...</option>
                                @foreach(['kg', 'g', 'lt', 'ml', 'pieza'] as $u)
                                    <option value="{{ $u }}" {{ old('unidad_medida') === $u ? 'selected' : '' }}>{{ $u }}</option>
                                @endforeach
                            </select>
                            @error('unidad_medida') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Precio Unitario (Bs.)</label>
                            <input type="number" name="precio_unitario" value="{{ old('precio_unitario', 0) }}"
                                   step="0.01" min="0" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                            @error('precio_unitario') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Stock Actual</label>
                            <input type="number" name="stock_actual" value="{{ old('stock_actual', 0) }}"
                                   step="0.001" min="0" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                            @error('stock_actual') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Stock Minimo *</label>
                            <input type="number" name="stock_minimo" value="{{ old('stock_minimo', 0) }}"
                                   step="0.001" min="0" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                            @error('stock_minimo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="disponible" value="1" checked
                                   class="rounded border-gray-300 text-indigo-600 shadow-sm">
                            <span class="ml-2 text-sm text-gray-700">Ingrediente activo/disponible</span>
                        </label>
                    </div>

                    <div class="flex gap-3">
                        <a href="{{ route('ingredientes.index') }}"
                           class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-center">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="flex-1 bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded">
                            Crear
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>