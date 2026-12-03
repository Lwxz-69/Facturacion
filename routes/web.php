<?php

use App\Http\Controllers\ArticuloController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DevolucionController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\ProveedorController;
use Illuminate\Support\Facades\Route;

// Públicas
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Protegidas
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('inicio');

    Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');
    Route::get('/clientes/crear', [ClienteController::class, 'create'])->name('clientes.create');
    Route::post('/clientes', [ClienteController::class, 'store'])->name('clientes.store');
        Route::get('/clientes/{cliente}/editar', [ClienteController::class, 'edit'])->name('clientes.edit');
    Route::put('/clientes/{cliente}', [ClienteController::class, 'update'])->name('clientes.update');
    Route::delete('/clientes/{cliente}', [ClienteController::class, 'destroy'])->name('clientes.destroy');

    Route::get('/proveedores', [ProveedorController::class, 'index'])->name('proveedores.index');
    Route::get('/proveedores/crear', [ProveedorController::class, 'create'])->name('proveedores.create');
    Route::post('/proveedores', [ProveedorController::class, 'store'])->name('proveedores.store');
        Route::get('/proveedores/{proveedor}/editar', [ProveedorController::class, 'edit'])->name('proveedores.edit');
    Route::put('/proveedores/{proveedor}', [ProveedorController::class, 'update'])->name('proveedores.update');
    Route::delete('/proveedores/{proveedor}', [ProveedorController::class, 'destroy'])->name('proveedores.destroy');

    Route::get('/articulos', [ArticuloController::class, 'index'])->name('articulos.index');
    Route::get('/articulos/crear', [ArticuloController::class, 'create'])->name('articulos.create');
    Route::post('/articulos', [ArticuloController::class, 'store'])->name('articulos.store');
    Route::get('/articulos/{articulo}/editar', [ArticuloController::class, 'edit'])->name('articulos.edit');
    Route::put('/articulos/{articulo}', [ArticuloController::class, 'update'])->name('articulos.update');
    Route::get('/articulos/{articulo}/stock', [ArticuloController::class, 'editStock'])->name('articulos.stock');
    Route::put('/articulos/{articulo}/stock', [ArticuloController::class, 'updateStock'])->name('articulos.stock.update');
        Route::delete('/articulos/{articulo}', [ArticuloController::class, 'destroy'])->name('articulos.destroy');

    Route::get('/facturas', [FacturaController::class, 'index'])->name('facturas.index');
    Route::get('/facturas/crear', [FacturaController::class, 'create'])->name('facturas.create');
    Route::post('/facturas', [FacturaController::class, 'store'])->name('facturas.store');
        Route::get('/facturas/{numero}/pdf', [FacturaController::class, 'pdf'])->name('facturas.pdf');
    Route::get('/facturas/{numero}', [FacturaController::class, 'show'])->name('facturas.show');

    Route::get('/devoluciones', [DevolucionController::class, 'index'])->name('devoluciones.index');
    Route::get('/devoluciones/crear', [DevolucionController::class, 'create'])->name('devoluciones.create');
    Route::get('/devoluciones/factura/{numero}', [DevolucionController::class, 'detallesDeFactura'])->name('devoluciones.detalles');
    Route::post('/devoluciones', [DevolucionController::class, 'store'])->name('devoluciones.store');

    Route::get('/consultas', [ConsultaController::class, 'index'])->name('consultas.index');

        Route::get('/catalogos/{tipo}', [CatalogoController::class, 'index'])->name('catalogos.index');
    Route::post('/catalogos/{tipo}', [CatalogoController::class, 'store'])->name('catalogos.store');
    Route::get('/catalogos/{tipo}/{id}/editar', [CatalogoController::class, 'edit'])->name('catalogos.edit');
    Route::put('/catalogos/{tipo}/{id}', [CatalogoController::class, 'update'])->name('catalogos.update');
    Route::delete('/catalogos/{tipo}/{id}', [CatalogoController::class, 'destroy'])->name('catalogos.destroy');
});
