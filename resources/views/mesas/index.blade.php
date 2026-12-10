@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Gestión de Mesas') }}
    </h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-3 gap-4 mb-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 text-center">
                <div class="text-gray-500 text-xs uppercase tracking-wider">Total</div>
                <div class="mt-1 text-2xl font-bold text-gray-900">{{ $stats['total'] }}</div>
            </div>
            <div class="bg-green-50 overflow-hidden shadow-sm sm:rounded-lg p-4 text-center">
                <div class="text-green-600 text-xs uppercase tracking-wider">Libres</div>
                <div class="mt-1 text-2xl font-bold text-green-600">{{ $stats['libres'] }}</div>
            </div>
            <div class="bg-red-50 overflow-hidden shadow-sm sm:rounded-lg p-4 text-center">
                <div class="text-red-600 text-xs uppercase tracking-wider">Ocupadas</div>
                <div class="mt-1 text-2xl font-bold text-red-600">{{ $stats['ocupadas'] }}</div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Mesas del Restaurante</h3>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('mesas.create') }}"
                           class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none transition">
                            Nueva Mesa
                        </a>
                    @endif
                </div>

                <div id="mesas-table">
                    @include('mesas.table', ['mesas' => $mesas, 'stats' => $stats])
                </div>
            </div>
        </div>
    </div>
</div>
@endsection