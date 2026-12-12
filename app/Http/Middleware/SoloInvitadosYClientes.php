<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SoloInvitadosYClientes
{
    public function handle(Request $peticion, Closure $siguiente): Response
    {
        $usuario = $peticion->user();

        abort_unless($usuario === null || $usuario->esCliente(), 403, 'El carrito y la compra son solo para clientes.');

        return $siguiente($peticion);
    }
}
