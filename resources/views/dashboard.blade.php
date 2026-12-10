<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-900">
            {{ __('Dashboard') }}
            @if(isset($userRole))
                <span class="ml-2 text-sm font-normal text-gray-500">— {{ $userRole === 'admin' ? 'Administrador' : ($userRole === 'cajero' ? 'Cajero' : ($userRole === 'mesero' ? 'Mesero' : 'Cocina')) }}</span>
            @endif
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">{{ session('error') }}</div>
            @endif

            @if(auth()->user()->isAdmin())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
                    <div class="stat-card border-l-4 border-l-brand-500">
                        <div class="stat-label">Usuarios</div>
                        <div class="stat-value text-gray-900">{{ $stats['totalUsuarios'] ?? 0 }}</div>
                        <div class="mt-1 text-xs text-gray-500">{{ $stats['usuariosActivos'] ?? 0 }} activos</div>
                    </div>
                    <div class="stat-card border-l-4 border-l-blue-500">
                        <div class="stat-label">Mesas</div>
                        <div class="stat-value text-gray-900">{{ $stats['totalMesas'] ?? 0 }}</div>
                        <div class="mt-1 text-xs text-gray-500">{{ $stats['mesasLibres'] ?? 0 }} libres / {{ $stats['mesasOcupadas'] ?? 0 }} ocupadas</div>
                    </div>
                    <div class="stat-card border-l-4 border-l-emerald-500">
                        <div class="stat-label">Ventas Hoy</div>
                        <div class="stat-value text-emerald-600">Bs. {{ number_format($stats['ventasHoy'] ?? 0, 2) }}</div>
                        <div class="mt-1 text-xs text-gray-500">{{ $stats['pedidosHoy'] ?? 0 }} pedidos</div>
                    </div>
                    <div class="stat-card border-l-4 border-l-amber-500">
                        <div class="stat-label">Alertas</div>
                        <div class="stat-value text-amber-600">{{ $stats['alertasStock'] ?? 0 }}</div>
                        <div class="mt-1 text-xs text-gray-500">{{ $stats['pedidosPendientePago'] ?? 0 }} pend. de pago</div>
                    </div>
                </div>

            @elseif(auth()->user()->isCajero())
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
                    <div class="stat-card border-l-4 border-l-brand-500">
                        <div class="stat-label">Pendientes Pago</div>
                        <div class="stat-value text-brand-600">{{ $stats['totalPendientePago'] ?? 0 }}</div>
                    </div>
                    <div class="stat-card border-l-4 border-l-emerald-500">
                        <div class="stat-label">Ventas Hoy</div>
                        <div class="stat-value text-emerald-600">Bs. {{ number_format($stats['ventasHoy'] ?? 0, 2) }}</div>
                    </div>
                    <div class="stat-card border-l-4 border-l-blue-500">
                        <div class="stat-label">Facturas Hoy</div>
                        <div class="stat-value text-blue-600">{{ $stats['numeroFacturasHoy'] ?? 0 }}</div>
                    </div>
                </div>

                @if($stats['cajaAbierta'] ?? false)
                    <div class="mb-8 bg-emerald-50 border border-emerald-200 rounded-xl px-5 py-3 flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-3 h-3 bg-emerald-500 rounded-full animate-pulse"></div>
                            <span class="text-sm text-emerald-700 font-medium">Caja abierta — Ventas: Bs. {{ number_format($stats['cajaAbierta']->total_ventas, 2) }}</span>
                        </div>
                        <a href="{{ route('caja.index') }}" class="btn-primary text-xs">Ir a Caja</a>
                    </div>
                @endif

                @if(($stats['pedidosPendientePago'] ?? collect())->isNotEmpty())
                    <div class="card">
                        <div class="card-header flex items-center justify-between">
                            <h3 class="text-base font-semibold text-gray-900">Pedidos Pendientes de Pago</h3>
                            <span class="badge-amber">{{ $stats['totalPendientePago'] }}</span>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-container border-0 rounded-none">
                                <table class="table-base">
                                    <thead class="table-head">
                                        <tr>
                                            <th class="table-th">Mesa</th>
                                            <th class="table-th">Mozo</th>
                                            <th class="table-th">Total</th>
                                            <th class="table-th">Hora</th>
                                            <th class="table-th text-right">Accion</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach($stats['pedidosPendientePago'] as $pedido)
                                            <tr class="table-row">
                                                <td class="table-td font-medium">Mesa {{ $pedido->mesa->numero ?? '-' }}</td>
                                                <td class="table-td text-gray-500">{{ $pedido->user->name ?? '-' }}</td>
                                                <td class="table-td font-bold text-gray-900">Bs. {{ number_format($pedido->total, 2) }}</td>
                                                <td class="table-td text-gray-500">{{ $pedido->created_at->format('H:i') }}</td>
                                                <td class="table-td text-right"><a href="{{ route('caja.cobrar', $pedido) }}" class="btn-success text-xs py-1.5 px-3">Cobrar</a></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="card">
                        <div class="card-body text-center py-8"><p class="text-gray-500">No hay pedidos pendientes de pago.</p></div>
                    </div>
                @endif

            @elseif(auth()->user()->isMesero())
                <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">
                    <div class="stat-card border-l-4 border-l-emerald-500">
                        <div class="stat-label">Mesas Libres</div>
                        <div class="stat-value text-emerald-600">{{ $stats['mesasLibres'] ?? 0 }}</div>
                    </div>
                    <div class="stat-card border-l-4 border-l-red-500">
                        <div class="stat-label">Mesas Ocupadas</div>
                        <div class="stat-value text-red-600">{{ $stats['mesasOcupadas'] ?? 0 }}</div>
                    </div>
                    <div class="stat-card border-l-4 border-l-blue-500">
                        <div class="stat-label">Pedidos Hoy</div>
                        <div class="stat-value text-blue-600">{{ $stats['misPedidosHoy'] ?? 0 }}</div>
                    </div>
                    <div class="stat-card border-l-4 border-l-amber-500">
                        <div class="stat-label">Ventas Hoy</div>
                        <div class="stat-value text-amber-600">Bs. {{ number_format($stats['misVentasHoy'] ?? 0, 2) }}</div>
                    </div>
                </div>

                @if(($stats['misPedidos'] ?? collect())->isNotEmpty())
                    <div class="card">
                        <div class="card-header flex items-center justify-between">
                            <h3 class="text-base font-semibold text-gray-900">Mis Pedidos Activos</h3>
                            <a href="{{ route('pedidos.index') }}" class="text-brand-600 hover:text-brand-700 text-sm font-medium">Ver todos</a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-container border-0 rounded-none">
                                <table class="table-base">
                                    <thead class="table-head">
                                        <tr>
                                            <th class="table-th">#</th>
                                            <th class="table-th">Mesa</th>
                                            <th class="table-th">Estado</th>
                                            <th class="table-th text-right">Total</th>
                                            <th class="table-th text-right">Hora</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach($stats['misPedidos'] as $pedido)
                                            <tr class="table-row">
                                                <td class="table-td font-medium">#{{ $pedido->id }}</td>
                                                <td class="table-td">Mesa {{ $pedido->mesa->numero ?? '-' }}</td>
                                                <td class="table-td">
                                                    @php
                                                        $estadoBadges = ['pendiente'=>'badge-yellow', 'en_preparacion'=>'badge-blue', 'listo_servir'=>'badge-emerald', 'pendiente_pago'=>'badge-amber'];
                                                        $estadoLabels = ['pendiente'=>'Pendiente', 'en_preparacion'=>'En Preparacion', 'listo_servir'=>'Listo', 'pendiente_pago'=>'Pago Pend.'];
                                                    @endphp
                                                    <span class="{{ $estadoBadges[$pedido->estado] ?? 'badge-gray' }}">{{ $estadoLabels[$pedido->estado] ?? $pedido->estado }}</span>
                                                </td>
                                                <td class="table-td text-right font-semibold">Bs. {{ number_format($pedido->total, 2) }}</td>
                                                <td class="table-td text-right text-gray-500">{{ $pedido->created_at->format('H:i') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="card">
                        <div class="card-body text-center py-10">
                            <p class="text-gray-400 mb-3">No tienes pedidos activos</p>
                            <a href="{{ route('pedidos.create') }}" class="btn-primary">Nuevo Pedido</a>
                        </div>
                    </div>
                @endif

            @elseif(auth()->user()->isCocina())
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
                    <div class="stat-card border-l-4 border-l-amber-500">
                        <div class="stat-label">Pendientes</div>
                        <div class="stat-value text-amber-600">{{ $stats['totalPendientes'] ?? 0 }}</div>
                    </div>
                    <div class="stat-card border-l-4 border-l-blue-500">
                        <div class="stat-label">En Preparacion</div>
                        <div class="stat-value text-blue-600">{{ $stats['totalEnPreparacion'] ?? 0 }}</div>
                    </div>
                    <div class="stat-card border-l-4 border-l-emerald-500">
                        <div class="stat-label">Listos</div>
                        <div class="stat-value text-emerald-600">{{ $stats['totalListos'] ?? 0 }}</div>
                    </div>
                </div>

                @if(($stats['pedidosPendientes'] ?? collect())->isNotEmpty())
                    <div class="card mb-6">
                        <div class="card-header flex items-center justify-between">
                            <h3 class="text-base font-semibold text-amber-800">Pendientes</h3>
                            <span class="badge-amber">{{ $stats['pedidosPendientes']->count() }}</span>
                        </div>
                        <div class="card-body p-0">
                            <div class="divide-y divide-gray-100">
                                @foreach($stats['pedidosPendientes'] as $pedido)
                                    <div class="px-6 py-4 flex items-center justify-between hover:bg-amber-50/50">
                                        <div>
                                            <span class="font-semibold text-gray-900">Pedido #{{ $pedido->id }}</span>
                                            <span class="ml-2 text-sm text-gray-500">Mesa {{ $pedido->mesa->numero ?? '-' }}</span>
                                            <div class="mt-1 flex flex-wrap gap-1">
                                                @foreach($pedido->detalles as $d)
                                                    <span class="badge-gray text-xs">{{ $d->cantidad }}x {{ $d->producto->nombre ?? 'Producto' }}</span>
                                                @endforeach
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-xs text-gray-400 mb-1">{{ $pedido->created_at->format('H:i') }}</div>
                                            <a href="{{ route('cocina.index') }}" class="btn-warm text-xs py-1.5 px-3">Aceptar</a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                @if(($stats['pedidosEnPreparacion'] ?? collect())->isNotEmpty())
                    <div class="card">
                        <div class="card-header flex items-center justify-between">
                            <h3 class="text-base font-semibold text-blue-800">En Preparacion</h3>
                            <span class="badge-blue">{{ $stats['pedidosEnPreparacion']->count() }}</span>
                        </div>
                        <div class="card-body p-0">
                            <div class="divide-y divide-gray-100">
                                @foreach($stats['pedidosEnPreparacion'] as $pedido)
                                    <div class="px-6 py-4 hover:bg-blue-50/50">
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="font-semibold text-gray-900">Pedido #{{ $pedido->id }}</span>
                                            <span class="text-xs text-gray-400">Mesa {{ $pedido->mesa->numero ?? '-' }} · {{ $pedido->created_at->format('H:i') }}</span>
                                        </div>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($pedido->detalles as $d)
                                                <span class="{{ $d->estado_cocina === 'listo' ? 'badge-emerald' : 'badge-gray' }}">
                                                    {{ $d->cantidad }}x {{ $d->producto->nombre ?? 'Producto' }}
                                                    @if($d->estado_cocina === 'listo') ✓ @endif
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>