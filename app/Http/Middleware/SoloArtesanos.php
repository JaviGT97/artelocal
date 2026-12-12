<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SoloArtesanos
{
    public function handle(Request $peticion, Closure $siguiente): Response
    {
        $usuario = $peticion->user();

        if ($usuario?->esArtesano() && $usuario->tienda === null) {
            return redirect()->route('mi-tienda.crear')
                ->with('mensaje', 'Crea tu tienda para empezar a vender en ArteLocal.');
        }

        abort_unless($usuario?->esArtesano() && $usuario->tienda !== null, 403, 'Esta zona es solo para artesanos con tienda.');

        return $siguiente($peticion);
    }
}
