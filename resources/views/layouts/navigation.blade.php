<nav x-data="{ open: false }" class="bg-gradient-to-r from-brand-800 to-brand-700 shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center space-x-8">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 group">
                    <div class="w-9 h-9 bg-white rounded-lg flex items-center justify-center shadow-sm group-hover:shadow-md transition-shadow">
                        <svg class="w-5 h-5 text-brand-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                        </svg>
                    </div>
                    <span class="text-lg font-bold text-white tracking-tight">CamTorSoft</span>
                </a>

                <div class="hidden sm:flex sm:items-center sm:space-x-1">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'text-white bg-white/20' : 'text-white/70 hover:text-white hover:bg-white/10' }} px-3 py-2 rounded-lg text-sm font-medium transition-colors">Dashboard</a>
                            <a href="{{ route('usuarios.index') }}" class="{{ request()->routeIs('usuarios.*') ? 'text-white bg-white/20' : 'text-white/70 hover:text-white hover:bg-white/10' }} px-3 py-2 rounded-lg text-sm font-medium transition-colors">Usuarios</a>
                            <a href="{{ route('mesas.index') }}" class="{{ request()->routeIs('mesas.*') ? 'text-white bg-white/20' : 'text-white/70 hover:text-white hover:bg-white/10' }} px-3 py-2 rounded-lg text-sm font-medium transition-colors">Mesas</a>
                            <a href="{{ route('productos.index') }}" class="{{ request()->routeIs('productos.*') ? 'text-white bg-white/20' : 'text-white/70 hover:text-white hover:bg-white/10' }} px-3 py-2 rounded-lg text-sm font-medium transition-colors">Menu</a>
                            <a href="{{ route('inventario.index') }}" class="{{ request()->routeIs('inventario.*') ? 'text-white bg-white/20' : 'text-white/70 hover:text-white hover:bg-white/10' }} px-3 py-2 rounded-lg text-sm font-medium transition-colors">Inventario</a>
                            <a href="{{ route('reportes.index') }}" class="{{ request()->routeIs('reportes.*') ? 'text-white bg-white/20' : 'text-white/70 hover:text-white hover:bg-white/10' }} px-3 py-2 rounded-lg text-sm font-medium transition-colors">Reportes</a>
                        @endif
                        @if(auth()->user()->isMesero())
                            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'text-white bg-white/20' : 'text-white/70 hover:text-white hover:bg-white/10' }} px-3 py-2 rounded-lg text-sm font-medium transition-colors">Dashboard</a>
                            <a href="{{ route('mesas.index') }}" class="{{ request()->routeIs('mesas.*') ? 'text-white bg-white/20' : 'text-white/70 hover:text-white hover:bg-white/10' }} px-3 py-2 rounded-lg text-sm font-medium transition-colors">Mesas</a>
                            <a href="{{ route('pedidos.index') }}" class="{{ request()->routeIs('pedidos.*') ? 'text-white bg-white/20' : 'text-white/70 hover:text-white hover:bg-white/10' }} px-3 py-2 rounded-lg text-sm font-medium transition-colors">Pedidos</a>
                            <a href="{{ route('menu.vista-mesero') }}" class="{{ request()->routeIs('menu.*') ? 'text-white bg-white/20' : 'text-white/70 hover:text-white hover:bg-white/10' }} px-3 py-2 rounded-lg text-sm font-medium transition-colors">Menu</a>
                        @endif
                        @if(auth()->user()->isCocina())
                            <a href="{{ route('cocina.index') }}" class="{{ request()->routeIs('cocina.*') ? 'text-white bg-white/20' : 'text-white/70 hover:text-white hover:bg-white/10' }} px-3 py-2 rounded-lg text-sm font-medium transition-colors">Cocina</a>
                        @endif
                        @if(auth()->user()->isCajero())
                            <a href="{{ route('caja.index') }}" class="{{ request()->routeIs('caja.*') ? 'text-white bg-white/20' : 'text-white/70 hover:text-white hover:bg-white/10' }} px-3 py-2 rounded-lg text-sm font-medium transition-colors">Caja</a>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:space-x-3">
                <div class="flex items-center space-x-3 px-4 py-1.5 bg-white/10 rounded-full">
                    <div class="w-7 h-7 bg-white/20 rounded-full flex items-center justify-center">
                        <span class="text-xs font-bold text-white">{{ substr(Auth::user()->name ?? 'U', 0, 2) }}</span>
                    </div>
                    <span class="text-sm font-medium text-white">{{ Auth::user()->name ?? '' }}</span>
                    <span class="text-xs text-white/60">|</span>
                    <span class="text-xs text-white/60 uppercase tracking-wider">{{ auth()->user()?->role ?? '' }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button class="flex items-center px-3 py-2 text-white/70 hover:text-white hover:bg-white/10 rounded-lg text-sm transition-colors">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Salir
                    </button>
                </form>
            </div>

            <div class="flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-white/70 hover:text-white hover:bg-white/10 transition-colors">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="sm:hidden bg-brand-900 border-t border-white/10">
        <div class="px-4 py-3 border-b border-white/10 bg-white/5">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                    <span class="text-xs font-bold text-white">{{ substr(Auth::user()->name ?? 'U', 0, 2) }}</span>
                </div>
                <div>
                    <div class="text-sm font-medium text-white">{{ Auth::user()->name ?? '' }}</div>
                    <div class="text-xs text-white/60 uppercase tracking-wider">{{ auth()->user()?->role ?? '' }}</div>
                </div>
            </div>
        </div>
        <div class="pt-2 pb-3 space-y-1">
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('dashboard') }}" class="block px-4 py-2.5 text-white/80 hover:text-white hover:bg-white/10 text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-white/10 text-white' : '' }}">Dashboard</a>
                    <a href="{{ route('usuarios.index') }}" class="block px-4 py-2.5 text-white/80 hover:text-white hover:bg-white/10 text-sm font-medium {{ request()->routeIs('usuarios.*') ? 'bg-white/10 text-white' : '' }}">Usuarios</a>
                    <a href="{{ route('mesas.index') }}" class="block px-4 py-2.5 text-white/80 hover:text-white hover:bg-white/10 text-sm font-medium {{ request()->routeIs('mesas.*') ? 'bg-white/10 text-white' : '' }}">Mesas</a>
                    <a href="{{ route('productos.index') }}" class="block px-4 py-2.5 text-white/80 hover:text-white hover:bg-white/10 text-sm font-medium {{ request()->routeIs('productos.*') ? 'bg-white/10 text-white' : '' }}">Menu</a>
                    <a href="{{ route('inventario.index') }}" class="block px-4 py-2.5 text-white/80 hover:text-white hover:bg-white/10 text-sm font-medium {{ request()->routeIs('inventario.*') ? 'bg-white/10 text-white' : '' }}">Inventario</a>
                    <a href="{{ route('reportes.index') }}" class="block px-4 py-2.5 text-white/80 hover:text-white hover:bg-white/10 text-sm font-medium {{ request()->routeIs('reportes.*') ? 'bg-white/10 text-white' : '' }}">Reportes</a>
                @endif
                @if(auth()->user()->isMesero())
                    <a href="{{ route('mesas.index') }}" class="block px-4 py-2.5 text-white/80 hover:text-white hover:bg-white/10 text-sm font-medium">Mesas</a>
                    <a href="{{ route('pedidos.index') }}" class="block px-4 py-2.5 text-white/80 hover:text-white hover:bg-white/10 text-sm font-medium">Pedidos</a>
                    <a href="{{ route('menu.vista-mesero') }}" class="block px-4 py-2.5 text-white/80 hover:text-white hover:bg-white/10 text-sm font-medium">Menu</a>
                @endif
                @if(auth()->user()->isCocina())
                    <a href="{{ route('cocina.index') }}" class="block px-4 py-2.5 text-white/80 hover:text-white hover:bg-white/10 text-sm font-medium">Cocina</a>
                @endif
                @if(auth()->user()->isCajero())
                    <a href="{{ route('caja.index') }}" class="block px-4 py-2.5 text-white/80 hover:text-white hover:bg-white/10 text-sm font-medium">Caja</a>
                @endif
                <div class="border-t border-white/10 pt-2 mt-2">
                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 text-white/70 hover:text-white hover:bg-white/10 text-sm">Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="block w-full text-left px-4 py-2.5 text-white/70 hover:text-white hover:bg-white/10 text-sm">Salir</button>
                    </form>
                </div>
            @endauth
        </div>
    </div>
</nav>