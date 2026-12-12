<?php

use App\Http\Controllers\AutenticacionController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\CuentaController;
use App\Http\Controllers\DireccionController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\PerfilController;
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
Route::middleware('auth')->group(function () {
    Route::get('/cuenta', [CuentaController::class, 'index'])->name('cuenta');
    Route::get('/cuenta/perfil', [PerfilController::class, 'mostrar'])->name('cuenta.perfil');
    Route::patch('/cuenta/perfil', [PerfilController::class, 'actualizar'])->name('cuenta.perfil.actualizar');
    Route::patch('/cuenta/contrasena', [PerfilController::class, 'actualizarContrasena'])->name('cuenta.contrasena.actualizar');
    Route::get('/cuenta/direcciones', [DireccionController::class, 'index'])->name('cuenta.direcciones.index');
    Route::get('/cuenta/direcciones/crear', [DireccionController::class, 'crear'])->name('cuenta.direcciones.crear');
    Route::post('/cuenta/direcciones', [DireccionController::class, 'guardar'])->name('cuenta.direcciones.guardar');
    Route::get('/cuenta/direcciones/{direccion}/editar', [DireccionController::class, 'editar'])->name('cuenta.direcciones.editar');
    Route::patch('/cuenta/direcciones/{direccion}', [DireccionController::class, 'actualizar'])->name('cuenta.direcciones.actualizar');
    Route::delete('/cuenta/direcciones/{direccion}', [DireccionController::class, 'eliminar'])->name('cuenta.direcciones.eliminar');
    Route::post('/cuenta/direcciones/{direccion}/predeterminada', [DireccionController::class, 'predeterminada'])->name('cuenta.direcciones.predeterminada');
});

Route::get('/aviso-legal', [LegalController::class, 'avisoLegal'])->name('aviso-legal');
Route::get('/privacidad', [LegalController::class, 'privacidad'])->name('privacidad');
Route::get('/terminos', [LegalController::class, 'terminos'])->name('terminos');
Route::get('/cookies', [LegalController::class, 'cookies'])->name('cookies');
