<?php

use App\Http\Controllers\AutenticacionController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\CuentaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/catalogo', [CatalogoController::class, 'index'])->name('catalogo.index');

Route::middleware('guest')->group(function () {
    Route::get('/registro', [AutenticacionController::class, 'mostrarRegistro'])->name('registro');
    Route::post('/registro', [AutenticacionController::class, 'registrar']);
    Route::get('/acceso', [AutenticacionController::class, 'mostrarAcceso'])->name('acceso');
    Route::post('/acceso', [AutenticacionController::class, 'acceder'])->middleware('throttle:5,1');
});

Route::post('/salir', [AutenticacionController::class, 'salir'])->middleware('auth')->name('salir');
Route::get('/cuenta', [CuentaController::class, 'index'])->middleware('auth')->name('cuenta');
