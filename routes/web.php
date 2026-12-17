<?php

use App\Http\Controllers\CartaController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\NormasController;
use App\Http\Controllers\PedidoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name("inicio");


Route::get('/carta/create', [CartaController::class, 'create'])->name('carta.create');
Route::get('/carta', [CartaController::class, 'index'])->name('carta.index');
Route::post('/carta', [CartaController::class, 'store'])->name('carta.store');

Route::get('/carta/{codigo}/view', [CartaController::class, 'view'])->name('vista_producto');
Route::get('/carta/{producto}/edit', [CartaController::class, 'edit'])->name('carta.edit');
Route::put('/carta/{producto}/update', [CartaController::class, 'update'])->name('carta.update');
Route::get('/carta/{producto}/delete', [CartaController::class, 'deleteForm'])->name('carta.delete_form');
Route::delete('/carta/{producto}', [CartaController::class, 'delete'])->name('carta.delete');


Route::get('/horario', [HorarioController::class, 'index'])->name('horario');

Route::get('/horario/{codigo}', [HorarioController::class, 'view'])->name('vista_horario');


Route::get('/normas', [NormasController::class, 'index'])->name('normas');


Route::get('/pedido', [PedidoController::class, 'index'])->name('pedido');
Route::post('/pedido/guardar', [PedidoController::class, 'create'])->name('pedido.guardar');
Route::get('/pedido/ok', [PedidoController::class, 'ok'])->name('pedido.ok');
