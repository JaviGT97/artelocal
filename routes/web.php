<?php

use App\Http\Controllers\Administracion\CategoriasController;
use App\Http\Controllers\Administracion\PanelController;
use App\Http\Controllers\Administracion\ProductosController;
use App\Http\Controllers\Administracion\RegistrosController;
use App\Http\Controllers\Administracion\TiendasController;
use App\Http\Controllers\Administracion\UsuariosController;
use App\Http\Controllers\Artesano\PanelController as PanelArtesanoController;
use App\Http\Controllers\Artesano\PlanController as PlanArtesanoController;
use App\Http\Controllers\Artesano\ProductosController as ProductosArtesanoController;
use App\Http\Controllers\Artesano\TiendaController as TiendaArtesanoController;
use App\Http\Controllers\AutenticacionController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\CuentaController;
use App\Http\Controllers\DireccionController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\TiendaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [InicioController::class, 'index'])->name('inicio');

Route::get('/catalogo', [CatalogoController::class, 'index'])->name('catalogo.index');
Route::get('/producto/{producto}', [ProductoController::class, 'mostrar'])->name('producto.mostrar');
Route::get('/tiendas', [TiendaController::class, 'index'])->name('tiendas.index');
Route::get('/tienda/{slug}', [TiendaController::class, 'mostrar'])->name('tienda.mostrar');

Route::middleware('comprador')->group(function () {
    Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
    Route::post('/carrito/anadir/{producto}', [CarritoController::class, 'anadir'])->name('carrito.anadir');
    Route::patch('/carrito/actualizar/{producto}', [CarritoController::class, 'actualizar'])->name('carrito.actualizar');
    Route::post('/carrito/quitar/{producto}', [CarritoController::class, 'quitar'])->name('carrito.quitar');
    Route::post('/carrito/vaciar', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');
});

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

Route::middleware(['auth', 'administrador'])->prefix('administracion')->name('administracion.')->group(function () {
    Route::get('/', [PanelController::class, 'index'])->name('resumen');
    Route::get('/productos', [ProductosController::class, 'index'])->name('productos.index');
    Route::get('/productos/crear', [ProductosController::class, 'crear'])->name('productos.crear');
    Route::post('/productos', [ProductosController::class, 'guardar'])->name('productos.guardar');
    Route::get('/productos/{producto}/editar', [ProductosController::class, 'editar'])->name('productos.editar');
    Route::patch('/productos/{producto}', [ProductosController::class, 'actualizar'])->name('productos.actualizar');
    Route::post('/productos/{producto}/alternar', [ProductosController::class, 'alternar'])->name('productos.alternar');
    Route::delete('/productos/{producto}', [ProductosController::class, 'eliminar'])->name('productos.eliminar');
    Route::get('/categorias', [CategoriasController::class, 'index'])->name('categorias.index');
    Route::get('/categorias/crear', [CategoriasController::class, 'crear'])->name('categorias.crear');
    Route::post('/categorias', [CategoriasController::class, 'guardar'])->name('categorias.guardar');
    Route::get('/categorias/{categoria}/editar', [CategoriasController::class, 'editar'])->name('categorias.editar');
    Route::patch('/categorias/{categoria}', [CategoriasController::class, 'actualizar'])->name('categorias.actualizar');
    Route::delete('/categorias/{categoria}', [CategoriasController::class, 'eliminar'])->name('categorias.eliminar');
    Route::get('/usuarios', [UsuariosController::class, 'index'])->name('usuarios.index');
    Route::get('/usuarios/crear', [UsuariosController::class, 'crear'])->name('usuarios.crear');
    Route::post('/usuarios', [UsuariosController::class, 'guardar'])->name('usuarios.guardar');
    Route::get('/usuarios/{usuario}/editar', [UsuariosController::class, 'editar'])->name('usuarios.editar');
    Route::patch('/usuarios/{usuario}', [UsuariosController::class, 'actualizar'])->name('usuarios.actualizar');
    Route::delete('/usuarios/{usuario}', [UsuariosController::class, 'eliminar'])->name('usuarios.eliminar');
    Route::patch('/usuarios/{usuario}/rol', [UsuariosController::class, 'actualizarRol'])->name('usuarios.rol');
    Route::get('/tiendas', [TiendasController::class, 'index'])->name('tiendas.index');
    Route::get('/tiendas/crear', [TiendasController::class, 'crear'])->name('tiendas.crear');
    Route::post('/tiendas', [TiendasController::class, 'guardar'])->name('tiendas.guardar');
    Route::get('/tiendas/{tienda}/editar', [TiendasController::class, 'editar'])->name('tiendas.editar');
    Route::patch('/tiendas/{tienda}', [TiendasController::class, 'actualizar'])->name('tiendas.actualizar');
    Route::post('/tiendas/{tienda}/alternar', [TiendasController::class, 'alternar'])->name('tiendas.alternar');
    Route::delete('/tiendas/{tienda}', [TiendasController::class, 'eliminar'])->name('tiendas.eliminar');
    Route::get('/registros', [RegistrosController::class, 'index'])->name('registros.index');
    Route::get('/registros/{registro}', [RegistrosController::class, 'mostrar'])->name('registros.mostrar');
});

Route::middleware('auth')->group(function () {
    Route::get('/mi-tienda/crear', [TiendaArtesanoController::class, 'crear'])->name('mi-tienda.crear');
    Route::post('/mi-tienda', [TiendaArtesanoController::class, 'guardar'])->name('mi-tienda.guardar');
});

Route::middleware(['auth', 'artesano'])->prefix('mi-tienda')->name('mi-tienda.')->group(function () {
    Route::get('/', [PanelArtesanoController::class, 'index'])->name('resumen');
    Route::get('/plan', [PlanArtesanoController::class, 'index'])->name('plan.index');
    Route::patch('/plan', [PlanArtesanoController::class, 'actualizar'])->name('plan.actualizar');
    Route::get('/editar-tienda', [TiendaArtesanoController::class, 'editar'])->name('tienda.editar');
    Route::patch('/tienda', [TiendaArtesanoController::class, 'actualizar'])->name('tienda.actualizar');
    Route::get('/productos', [ProductosArtesanoController::class, 'index'])->name('productos.index');
    Route::get('/productos/crear', [ProductosArtesanoController::class, 'crear'])->name('productos.crear');
    Route::post('/productos', [ProductosArtesanoController::class, 'guardar'])->name('productos.guardar');
    Route::get('/productos/{producto}/editar', [ProductosArtesanoController::class, 'editar'])->name('productos.editar');
    Route::patch('/productos/{producto}', [ProductosArtesanoController::class, 'actualizar'])->name('productos.actualizar');
    Route::post('/productos/{producto}/alternar', [ProductosArtesanoController::class, 'alternar'])->name('productos.alternar');
    Route::delete('/productos/{producto}', [ProductosArtesanoController::class, 'eliminar'])->name('productos.eliminar');
});
