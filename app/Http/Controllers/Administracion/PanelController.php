<?php

namespace App\Http\Controllers\Administracion;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\User;
use Illuminate\View\View;

class PanelController extends Controller
{
    public function index(): View
    {
        return view('administracion.resumen', [
            'productosActivos' => Producto::where('activo', true)->count(),
            'productosInactivos' => Producto::where('activo', false)->count(),
            'totalCategorias' => Categoria::count(),
            'usuariosPorRol' => [
                'cliente' => User::where('rol', 'cliente')->count(),
                'artesano' => User::where('rol', 'artesano')->count(),
                'administrador' => User::where('rol', 'administrador')->count(),
            ],
            'productosAgotados' => Producto::where('existencias', 0)->count(),
            'productosStockBajo' => Producto::whereBetween('existencias', [1, 5])->count(),
            'productosARevisar' => Producto::with('categoria')
                ->where('existencias', '<=', 5)
                ->orderBy('existencias')
                ->orderBy('nombre')
                ->limit(8)
                ->get(),
        ]);
    }
}
