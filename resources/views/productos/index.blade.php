@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Menu</h2>
            <p class="text-sm text-gray-500 mt-0.5">Gestion de productos y categorias</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('menu.vista-mesero') }}" class="btn-secondary text-xs">Vista Mozo</a>
            <a href="{{ route('categorias.index') }}" class="btn-secondary text-xs">Categorias</a>
            <a href="{{ route('productos.create') }}" class="btn-primary text-xs">+ Nuevo Producto</a>
        </div>
    </div>
@endsection

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @if(session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">{{ session('error') }}</div>
        @endif

        @if(isset($productos) && $productos->count() > 0)
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-container border-0 rounded-none">
                        @include('productos.table')
                    </div>
                </div>
            </div>
        @else
            <div class="card">
                <div class="card-body text-center py-12">
                    <p class="text-gray-400 mb-3">No hay productos registrados</p>
                    <a href="{{ route('productos.create') }}" class="btn-primary">+ Crear Producto</a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection