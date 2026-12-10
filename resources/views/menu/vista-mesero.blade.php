@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Menú del Restaurante') }}
    </h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <a href="{{ route('productos.index') }}"
               class="inline-flex items-center px-3 py-2 text-sm text-indigo-600 hover:text-indigo-900">
                ← Volver a Gestión
            </a>
        </div>

        @forelse($categorias as $categoria)
            <div class="mb-8">
                <h3 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b-2 border-indigo-200">
                    {{ $categoria->nombre }}
                    @if($categoria->descripcion)
                        <span class="ml-2 text-sm font-normal text-gray-500">— {{ $categoria->descripcion }}</span>
                    @endif
                </h3>

                @if($categoria->productos->isEmpty())
                    <p class="text-gray-400 italic ml-2">Sin productos en esta categoría.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($categoria->productos as $producto)
                            <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
                                <div class="flex items-start gap-3">
                                    @if($producto->imagen)
                                        <img src="{{ asset('storage/' . $producto->imagen) }}"
                                             alt="{{ $producto->nombre }}"
                                             class="w-16 h-16 rounded-lg object-cover flex-shrink-0">
                                    @else
                                        <div class="w-16 h-16 rounded-lg bg-gray-100 flex items-center justify-center text-xs text-gray-400 flex-shrink-0">Sin img</div>
                                    @endif
                                    <div class="flex-1 min-w-0">
                                        <h4 class="font-semibold text-gray-900 truncate">{{ $producto->nombre }}</h4>
                                        @if($producto->descripcion)
                                            <p class="text-sm text-gray-500 mt-0.5 line-clamp-2">{{ $producto->descripcion }}</p>
                                        @endif
                                        <p class="text-lg font-bold text-indigo-600 mt-1">Bs. {{ number_format($producto->precio, 2) }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @empty
            <div class="text-center text-gray-500 py-12">
                No hay productos disponibles en el menú.
            </div>
        @endforelse
    </div>
</div>
@endsection