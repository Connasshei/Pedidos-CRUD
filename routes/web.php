<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\EmpleadoController;

use App\Http\Controllers\PedidoController;
use App\Http\Controllers\DetallePedidoController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('categorias', App\Http\Controllers\CategoriaController::class);

Route::resource('clientes', App\Http\Controllers\ClienteController::class);

Route::resource('empleados', App\Http\Controllers\EmpleadoController::class);

Route::resource('pedidos', App\Http\Controllers\PedidoController::class);

Route::resource('productos', App\Http\Controllers\ProductoController::class);

Route::resource('detalle-pedidos', App\Http\Controllers\DetallePedidoController::class);