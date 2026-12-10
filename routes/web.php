<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\CajaController;
use App\Http\Controllers\CocinaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IngredienteController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\MesaController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/caja', [DashboardController::class, 'caja'])->name('dashboard.caja');
    Route::get('/dashboard/mesero', [DashboardController::class, 'mesero'])->name('dashboard.mesero');
    Route::get('/dashboard/cocina', [DashboardController::class, 'cocina'])->name('dashboard.cocina');

    Route::get('/mesas', [MesaController::class, 'index'])->name('mesas.index');

    Route::middleware('role:admin')->group(function () {
        Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
        Route::get('/usuarios/create', [UsuarioController::class, 'create'])->name('usuarios.create');
        Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
        Route::get('/usuarios/{usuario}/edit', [UsuarioController::class, 'edit'])->name('usuarios.edit');
        Route::put('/usuarios/{usuario}', [UsuarioController::class, 'update'])->name('usuarios.update');
        Route::delete('/usuarios/{usuario}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');

        Route::resource('mesas', MesaController::class)->except(['show', 'index']);
        Route::resource('categorias', CategoriaController::class)->except(['show']);
        Route::resource('categorias', CategoriaController::class)->except(['show']);
        Route::resource('productos', MenuController::class)->except(['show']);
        Route::post('/productos/{producto}/toggle', [MenuController::class, 'toggleDisponibilidad'])->name('productos.toggle');
        Route::get('/pedidos-todos', [PedidoController::class, 'index'])->name('pedidos.admin.index');
        Route::get('/pedidos/historial', [PedidoController::class, 'historial'])->name('pedidos.historial');

        Route::resource('ingredientes', IngredienteController::class)->except(['show']);
        Route::resource('proveedores', ProveedorController::class)->except(['show']);
        Route::get('/inventario', [InventarioController::class, 'index'])->name('inventario.index');
        Route::post('/inventario/entrada', [InventarioController::class, 'entrada'])->name('inventario.entrada');
        Route::post('/inventario/salida', [InventarioController::class, 'salida'])->name('inventario.salida');

        Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
        Route::get('/reportes/ventas', [ReporteController::class, 'ventas'])->name('reportes.ventas');
        Route::get('/reportes/ventas/pdf', [ReporteController::class, 'ventasPdf'])->name('reportes.ventas.pdf');
        Route::get('/reportes/ventas/excel', [ReporteController::class, 'ventasExcel'])->name('reportes.ventas.excel');
        Route::get('/reportes/inventario', [ReporteController::class, 'inventario'])->name('reportes.inventario');
        Route::get('/reportes/inventario/pdf', [ReporteController::class, 'inventarioPdf'])->name('reportes.inventario.pdf');
        Route::get('/reportes/inventario/excel', [ReporteController::class, 'inventarioExcel'])->name('reportes.inventario.excel');
        Route::get('/reportes/productos', [ReporteController::class, 'productos'])->name('reportes.productos');
        Route::get('/reportes/productos/pdf', [ReporteController::class, 'productosPdf'])->name('reportes.productos.pdf');
        Route::get('/reportes/productos/excel', [ReporteController::class, 'productosExcel'])->name('reportes.productos.excel');
        Route::get('/reportes/meseros', [ReporteController::class, 'meseros'])->name('reportes.meseros');
        Route::get('/reportes/resumen', [ReporteController::class, 'resumen'])->name('reportes.resumen');
    });

    Route::middleware('role:cocina')->group(function () {
        Route::get('/cocina', [CocinaController::class, 'index'])->name('cocina.index');
        Route::post('/cocina/pedido/{pedido}/aceptar', [CocinaController::class, 'aceptar'])->name('cocina.aceptar');
        Route::post('/cocina/item/{detalle}/listo', [CocinaController::class, 'marcarListo'])->name('cocina.marcar-listo');
        Route::post('/cocina/item/{detalle}/toggle', [CocinaController::class, 'toggleItem'])->name('cocina.toggle-item');
    });

    Route::middleware('role:cajero')->group(function () {
        Route::get('/caja', [CajaController::class, 'index'])->name('caja.index');
        Route::post('/caja/abrir', [CajaController::class, 'abrir'])->name('caja.abrir');
        Route::get('/caja/cerrar', [CajaController::class, 'cerrarForm'])->name('caja.cerrar.form');
        Route::post('/caja/cerrar', [CajaController::class, 'cerrar'])->name('caja.cerrar');
        Route::get('/caja/cobrar/{pedido}', [CajaController::class, 'cobrar'])->name('caja.cobrar');
        Route::post('/caja/cobrar/{pedido}', [CajaController::class, 'procesarCobro'])->name('caja.procesar-cobro');
        Route::get('/caja/factura/{factura}', [CajaController::class, 'factura'])->name('caja.factura');
        Route::get('/caja/factura/{factura}/pdf', [CajaController::class, 'facturaPdf'])->name('caja.factura-pdf');
        Route::get('/caja/movimientos', [CajaController::class, 'movimientos'])->name('caja.movimientos');
        Route::get('/caja/historia', [CajaController::class, 'historia'])->name('caja.historia');
        Route::post('/caja/factura/{factura}/anular', [CajaController::class, 'anular'])->name('caja.anular');
    });

    Route::middleware('role:mesero')->group(function () {
        Route::get('/menu', [MenuController::class, 'vistaMesero'])->name('menu.vista-mesero');
        Route::resource('pedidos', PedidoController::class)->except(['show']);
        Route::get('/pedidos/{pedido}', [PedidoController::class, 'show'])->name('pedidos.show');
        Route::post('/pedidos/{pedido}/enviar-cocina', [PedidoController::class, 'enviarCocina'])->name('pedidos.enviar-cocina');
        Route::get('/pedidos/mesa/{mesa}', [PedidoController::class, 'porMesa'])->name('pedidos.por-mesa');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';