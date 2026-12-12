<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Tienda;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InicioController extends Controller
{
    public function index(Request $peticion): View
    {
        $usuario = $peticion->user();

        return view('welcome', [
            'tiendasDestacadas' => Tienda::where('activa', true)
                ->withCount(['productos as productos_activos' => fn ($consulta) => $consulta->where('activo', true)])
                ->orderByDesc('productos_activos')
                ->orderBy('nombre')
                ->limit(6)
                ->get(),
            'productosDestacados' => Producto::with(['categoria', 'tienda'])
                ->where('activo', true)
                ->latest()
                ->limit(4)
                ->get(),
            'miTienda' => $usuario?->tienda,
            'totalTiendas' => $usuario?->esAdministrador() ? Tienda::count() : 0,
            'totalProductos' => $usuario?->esAdministrador() ? Producto::count() : 0,
            'totalUsuarios' => $usuario?->esAdministrador() ? User::count() : 0,
        ]);
    }
}
