<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
    @forelse($mesas as $mesa)
        <div class="relative border-2 rounded-lg p-4 text-center transition
            @if($mesa->estado === 'libre') border-green-300 bg-green-50 hover:bg-green-100
            @elseif($mesa->estado === 'ocupada') border-red-300 bg-red-50 hover:bg-red-100
            @else border-yellow-300 bg-yellow-50 hover:bg-yellow-100
            @endif">

            <div class="absolute top-2 right-2">
                @if($mesa->estado === 'libre')
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-200 text-green-800">Libre</span>
                @elseif($mesa->estado === 'ocupada')
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-200 text-red-800">Ocupada</span>
                @else
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-200 text-yellow-800">Reservada</span>
                @endif
            </div>

            <div class="text-2xl font-bold text-gray-800 mb-1">Mesa {{ $mesa->numero }}</div>
            <div class="text-sm text-gray-500 mb-1">
                <span class="uppercase text-xs">{{ $mesa->zona }}</span>
            </div>
            <div class="text-sm text-gray-600">
                <span>{{ $mesa->capacidad }} pers.</span>
            </div>

            @if(auth()->user()->isAdmin())
                <div class="mt-3 flex justify-center gap-1">
                    <a href="{{ route('mesas.edit', $mesa) }}"
                       class="px-2 py-1 text-xs bg-gray-200 hover:bg-gray-300 rounded text-gray-700">
                        Editar
                    </a>
                </div>
            @endif
        </div>
    @empty
        <div class="col-span-full text-center text-gray-500 py-8">
            No hay mesas registradas.
        </div>
    @endforelse
</div>