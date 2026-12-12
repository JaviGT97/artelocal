<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\View\View;

class ProductoController extends Controller
{
    public function mostrar(Producto $producto): View
    {
        abort_if(! $producto->activo, 404);

        $producto->load(['categoria', 'tienda']);

        $relacionados = Producto::with(['categoria', 'tienda'])
            ->where('categoria_id', $producto->categoria_id)
            ->where('activo', true)
            ->whereKeyNot($producto->id)
            ->orderBy('nombre')
            ->limit(3)
            ->get();

        return view('producto.mostrar', [
            'producto' => $producto,
            'relacionados' => $relacionados,
        ]);
    }
}
