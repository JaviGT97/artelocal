<?php

use App\Http\Controllers\AutenticacionController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\CuentaController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/catalogo', [CatalogoController::class, 'index'])->name('catalogo.index');
Route::get('/producto/{producto}', [ProductoController::class, 'mostrar'])->name('producto.mostrar');

Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
Route::post('/carrito/anadir/{producto}', [CarritoController::class, 'anadir'])->name('carrito.anadir');
Route::patch('/carrito/actualizar/{producto}', [CarritoController::class, 'actualizar'])->name('carrito.actualizar');
Route::post('/carrito/quitar/{producto}', [CarritoController::class, 'quitar'])->name('carrito.quitar');
Route::post('/carrito/vaciar', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');

Route::middleware('guest')->group(function () {
    Route::get('/registro', [AutenticacionController::class, 'mostrarRegistro'])->name('registro');
    Route::post('/registro', [AutenticacionController::class, 'registrar']);
    Route::get('/acceso', [AutenticacionController::class, 'mostrarAcceso'])->name('acceso');
    Route::post('/acceso', [AutenticacionController::class, 'acceder'])->middleware('throttle:5,1');
});

Route::post('/salir', [AutenticacionController::class, 'salir'])->middleware('auth')->name('salir');
Route::get('/cuenta', [CuentaController::class, 'index'])->middleware('auth')->name('cuenta');

Route::get('/aviso-legal', [LegalController::class, 'avisoLegal'])->name('aviso-legal');
Route::get('/privacidad', [LegalController::class, 'privacidad'])->name('privacidad');
Route::get('/terminos', [LegalController::class, 'terminos'])->name('terminos');
Route::get('/cookies', [LegalController::class, 'cookies'])->name('cookies');
