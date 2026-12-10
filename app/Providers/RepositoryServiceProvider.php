<?php

namespace App\Providers;

use App\Repositories\Interfaces\CategoriaRepositoryInterface;
use App\Repositories\Interfaces\IngredienteRepositoryInterface;
use App\Repositories\Interfaces\MesaRepositoryInterface;
use App\Repositories\Interfaces\MenuRepositoryInterface;
use App\Repositories\Interfaces\PedidoRepositoryInterface;
use App\Repositories\Interfaces\ProveedorRepositoryInterface;
use App\Repositories\Interfaces\UsuarioRepositoryInterface;
use App\Repositories\CategoriaRepository;
use App\Repositories\IngredienteRepository;
use App\Repositories\MesaRepository;
use App\Repositories\MenuRepository;
use App\Repositories\PedidoRepository;
use App\Repositories\ProveedorRepository;
use App\Repositories\UsuarioRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UsuarioRepositoryInterface::class, UsuarioRepository::class);
        $this->app->bind(MesaRepositoryInterface::class, MesaRepository::class);
        $this->app->bind(CategoriaRepositoryInterface::class, CategoriaRepository::class);
        $this->app->bind(MenuRepositoryInterface::class, MenuRepository::class);
        $this->app->bind(PedidoRepositoryInterface::class, PedidoRepository::class);
        $this->app->bind(IngredienteRepositoryInterface::class, IngredienteRepository::class);
        $this->app->bind(ProveedorRepositoryInterface::class, ProveedorRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
