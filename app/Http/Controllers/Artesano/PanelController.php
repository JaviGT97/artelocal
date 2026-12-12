<?php

namespace App\Http\Controllers\Artesano;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PanelController extends Controller
{
    public function index(Request $peticion): View
    {
        $tienda = $peticion->user()->tienda;

        return view('artesano.resumen', [
            'tienda' => $tienda,
            'totalProductos' => $tienda->productos()->count(),
            'productosActivos' => $tienda->productos()->where('activo', true)->count(),
            'productosAgotados' => $tienda->productos()->where('existencias', 0)->count(),
            'limiteProductos' => $tienda->limiteProductos(),
        ]);
    }
}
