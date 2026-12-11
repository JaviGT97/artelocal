<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogoController extends Controller
{
    public function index(Request $peticion): View
    {
        $slugCategoria = $peticion->query('categoria');

        $categoriaActiva = $slugCategoria !== null
            ? Categoria::where('slug', $slugCategoria)->first()
            : null;

        abort_if($slugCategoria !== null && $categoriaActiva === null, 404);

        $categorias = Categoria::orderBy('nombre')->get();

        $productos = Producto::with('categoria')
            ->where('activo', true)
            ->when($categoriaActiva !== null, fn ($consulta) => $consulta->where('categoria_id', $categoriaActiva->id))
            ->join('categorias', 'categorias.id', '=', 'productos.categoria_id')
            ->orderBy('categorias.nombre')
            ->orderBy('productos.nombre')
            ->select('productos.*')
            ->get();

        return view('catalogo.index', [
            'productos' => $productos,
            'categorias' => $categorias,
            'categoriaActiva' => $categoriaActiva,
        ]);
    }
}
