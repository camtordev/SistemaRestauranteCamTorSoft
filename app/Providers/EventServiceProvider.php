<?php

namespace App\Providers;

use App\Events\PedidoCreado;
use App\Events\PedidoEnviadoCocina;
use App\Events\PedidoListoServir;
use App\Events\PagoProcesado;
use App\Events\StockBajoAlert;
use App\Listeners\NotificarPedidoCreado;
use App\Listeners\NotificarPedidoEnviadoCocina;
use App\Listeners\NotificarPedidoListoServir;
use App\Listeners\NotificarPagoProcesado;
use App\Listeners\NotificarStockBajo;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        PedidoCreado::class => [
            NotificarPedidoCreado::class,
        ],
        PedidoEnviadoCocina::class => [
            NotificarPedidoEnviadoCocina::class,
        ],
        PedidoListoServir::class => [
            NotificarPedidoListoServir::class,
        ],
        PagoProcesado::class => [
            NotificarPagoProcesado::class,
        ],
        StockBajoAlert::class => [
            NotificarStockBajo::class,
        ],
    ];

    public function boot(): void
    {
        //
    }

    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}