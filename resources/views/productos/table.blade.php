<table class="min-w-full divide-y divide-gray-200">
    <thead class="bg-gray-50">
        <tr>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Producto</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Categoría</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Precio</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Acciones</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-gray-200">
        @forelse($productos as $producto)
            <tr class="{{ !$producto->disponible ? 'bg-gray-50 opacity-60' : '' }}">
                <td class="px-4 py-3">
                    <div class="flex items-center">
                        @if($producto->imagen)
                            <img src="{{ asset('storage/' . $producto->imagen) }}" alt="{{ $producto->nombre }}"
                                 class="w-10 h-10 rounded object-cover mr-3">
                        @else
                            <div class="w-10 h-10 rounded bg-gray-200 flex items-center justify-center mr-3 text-xs text-gray-400">Sin img</div>
                        @endif
                        <div>
                            <div class="text-sm font-medium text-gray-900">{{ $producto->nombre }}</div>
                            @if($producto->descripcion)
                                <div class="text-xs text-gray-500">{{ Str::limit($producto->descripcion, 60) }}</div>
                            @endif
                        </div>
                    </div>
                </td>
                <td class="px-4 py-3 text-sm text-gray-500">
                    <span class="px-2 py-0.5 text-xs rounded-full bg-gray-100 text-gray-700">
                        {{ $producto->categoria->nombre ?? '-' }}
                    </span>
                </td>
                <td class="px-4 py-3 text-sm font-medium text-gray-900">Bs. {{ number_format($producto->precio, 2) }}</td>
                <td class="px-4 py-3">
                    <form action="{{ route('productos.toggle', $producto) }}" method="POST">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-2 py-1 text-xs rounded-full cursor-pointer transition
                            @if($producto->disponible)
                                bg-green-100 text-green-800 hover:bg-green-200
                            @else
                                bg-red-100 text-red-800 hover:bg-red-200
                            @endif">
                            {{ $producto->disponible ? 'Disponible' : 'No disponible' }}
                        </button>
                    </form>
                </td>
                <td class="px-4 py-3 text-right text-sm font-medium">
                    <a href="{{ route('productos.edit', $producto) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Editar</a>
                    <form action="{{ route('productos.destroy', $producto) }}" method="POST" class="inline"
                          onsubmit="return confirm('¿Eliminar este producto?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="px-4 py-6 text-center text-gray-500">No hay productos registrados.</td>
            </tr>
        @endforelse
    </tbody>
</table>