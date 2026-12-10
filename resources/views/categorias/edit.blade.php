@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Editar Categoría') }}</h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <form method="POST" action="{{ route('categorias.update', $categoria) }}">
                    @csrf @method('PUT')
                    <div class="space-y-6">
                        <div>
                            <x-input-label for="nombre" value="Nombre" />
                            <x-text-input id="nombre" name="nombre" type="text" class="mt-1 block w-full" :value="old('nombre', $categoria->nombre)" required />
                            <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="descripcion" value="Descripción" />
                            <textarea id="descripcion" name="descripcion" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="3">{{ old('descripcion', $categoria->descripcion) }}</textarea>
                            <x-input-error :messages="$errors->get('descripcion')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="orden" value="Orden de aparición" />
                            <x-text-input id="orden" name="orden" type="number" class="mt-1 block w-full" :value="old('orden', $categoria->orden)" min="0" />
                            <x-input-error :messages="$errors->get('orden')" class="mt-2" />
                        </div>
                        <div class="flex items-center">
                            <input id="active" name="active" type="checkbox" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" {{ $categoria->active ? 'checked' : '' }}>
                            <label for="active" class="ml-2 text-sm text-gray-600">Categoría activa</label>
                        </div>
                    </div>
                    <div class="flex justify-end mt-6">
                        <a href="{{ route('categorias.index') }}" class="px-4 py-2 text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50 mr-3">Cancelar</a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection