<?php

use App\Http\Middleware\SoloAdministradores;
use App\Http\Middleware\SoloInvitadosYClientes;
use App\Http\Middleware\SoloArtesanos;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->redirectGuestsTo(fn () => route('acceso'));
        $middleware->redirectUsersTo('/cuenta');
        $middleware->alias(['administrador' => SoloAdministradores::class, 'artesano' => SoloArtesanos::class, 'comprador' => SoloInvitadosYClientes::class]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
    })->create();
