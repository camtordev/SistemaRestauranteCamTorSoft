<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Proveedores
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex justify-end mb-4">
                <a href="{{ route('proveedores.create') }}"
                   class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded text-sm">
                    + Nuevo Proveedor
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($proveedores->isEmpty())
                        <p class="text-gray-500 text-center py-8">No hay proveedores registrados.</p>
                    @else
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Telefono</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Direccion</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Estado</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($proveedores as $prov)
                                    <tr>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $prov->nombre }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-500">{{ $prov->telefono ?? '-' }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-500">{{ $prov->email ?? '-' }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-500">{{ Str::limit($prov->direccion, 40) ?? '-' }}</td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="px-2 py-1 text-xs rounded-full {{ $prov->activo ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                                {{ $prov->activo ? 'Activo' : 'Inactivo' }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <a href="{{ route('proveedores.edit', $prov) }}"
                                               class="text-indigo-600 hover:text-indigo-900 text-sm mr-2">Editar</a>
                                            <form method="POST" action="{{ route('proveedores.destroy', $prov) }}" class="inline"
                                                  onsubmit="return confirm('Eliminar este proveedor?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 text-sm">Eliminar</button>
                                            </form>
                                        </td>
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