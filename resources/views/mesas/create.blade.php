@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Nueva Mesa') }}
    </h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <form method="POST" action="{{ route('mesas.store') }}">
                    @csrf

                    <div class="space-y-6">
                        <div>
                            <x-input-label for="numero" value="Número de Mesa" />
                            <x-text-input id="numero" name="numero" type="text" class="mt-1 block w-full" :value="old('numero')" required autofocus placeholder="Ej: 1, 2A, 10B" />
                            <x-input-error :messages="$errors->get('numero')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="capacidad" value="Capacidad (personas)" />
                            <x-text-input id="capacidad" name="capacidad" type="number" class="mt-1 block w-full" :value="old('capacidad', 4)" min="1" max="50" required />
                            <x-input-error :messages="$errors->get('capacidad')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="zona" value="Zona" />
                            <select id="zona" name="zona" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="interior" {{ old('zona') === 'interior' ? 'selected' : '' }}>Interior</option>
                                <option value="exterior" {{ old('zona') === 'exterior' ? 'selected' : '' }}>Exterior</option>
                                <option value="bar" {{ old('zona') === 'bar' ? 'selected' : '' }}>Bar</option>
                            </select>
                            <x-input-error :messages="$errors->get('zona')" class="mt-2" />
                        </div>
                    </div>

                    <div class="flex justify-end mt-6">
                        <a href="{{ route('mesas.index') }}" class="px-4 py-2 text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50 mr-3">
                            Cancelar
                        </a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none transition">
                            Guardar Mesa
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection