<?php

namespace App\Http\Controllers;

use App\Models\Tienda;
use Illuminate\View\View;

class TiendaController extends Controller
{
    public function mostrar(string $slug): View
    {
        $tienda = Tienda::where('slug', $slug)->where('activa', true)->firstOrFail();

        $productos = $tienda->productos()
            ->with('categoria')
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('tienda.mostrar', [
            'tienda' => $tienda,
            'productos' => $productos,
        ]);
    }
}
