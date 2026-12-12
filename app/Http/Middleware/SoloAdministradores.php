<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SoloAdministradores
{
    public function handle(Request $peticion, Closure $siguiente): Response
    {
        abort_unless($peticion->user()?->esAdministrador(), 403, 'Esta zona es solo para administradores.');

        return $siguiente($peticion);
    }
}
