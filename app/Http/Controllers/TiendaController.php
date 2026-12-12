<?php

namespace App\Http\Controllers;

use App\Models\Tienda;
use Illuminate\View\View;

class TiendaController extends Controller
{
    public function index(): View
    {
        $tiendas = Tienda::where('activa', true)
            ->withCount(['productos as productos_activos' => fn ($consulta) => $consulta->where('activo', true)])
            ->orderBy('nombre')
            ->get();

        return view('tienda.index', [
            'tiendas' => $tiendas,
        ]);
    }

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
