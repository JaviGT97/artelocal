<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CatalogoController extends Controller
{
    public function index(Request $peticion): View
    {
        $slugCategoria = $peticion->query('categoria');
        $buscar = trim((string) $peticion->query('buscar', ''));
        $orden = $peticion->query('orden', 'relevancia');

        if (! in_array($orden, ['relevancia', 'nombre', 'precio-menor', 'precio-mayor'], true)) {
            $orden = 'relevancia';
        }

        $categoriaActiva = $slugCategoria !== null
            ? Categoria::where('slug', $slugCategoria)->first()
            : null;

        abort_if($slugCategoria !== null && $categoriaActiva === null, 404);

        $categorias = Categoria::orderBy('nombre')->get();
        $termino = $this->terminoNormalizado($buscar);

        $consulta = Producto::with(['categoria', 'tienda'])
            ->join('categorias', 'categorias.id', '=', 'productos.categoria_id')
            ->where('productos.activo', true)
            ->when($categoriaActiva !== null, fn ($consulta) => $consulta->where('productos.categoria_id', $categoriaActiva->id))
            ->when($termino !== '', function ($consulta) use ($termino) {
                $patron = '%'.$termino.'%';

                $consulta->where(function ($consulta) use ($patron) {
                    $consulta
                        ->whereRaw($this->columnaNormalizada('productos.nombre').' like ?', [$patron])
                        ->orWhereRaw($this->columnaNormalizada('productos.descripcion').' like ?', [$patron])
                        ->orWhereRaw($this->columnaNormalizada('categorias.nombre').' like ?', [$patron]);
                });
            });

        match ($orden) {
            'nombre' => $consulta->orderBy('productos.nombre'),
            'precio-menor' => $consulta->orderBy('productos.precio_centimos')->orderBy('productos.nombre'),
            'precio-mayor' => $consulta->orderByDesc('productos.precio_centimos')->orderBy('productos.nombre'),
            default => $consulta->orderBy('categorias.nombre')->orderBy('productos.nombre'),
        };

        $productos = $consulta->select('productos.*')->get();

        return view('catalogo.index', [
            'productos' => $productos,
            'categorias' => $categorias,
            'categoriaActiva' => $categoriaActiva,
            'buscar' => $buscar,
            'orden' => $orden,
        ]);
    }

    private function terminoNormalizado(string $buscar): string
    {
        $termino = Str::lower(Str::ascii(trim($buscar)));

        return str_replace(['%', '_', '\\'], '', $termino);
    }

    private function columnaNormalizada(string $columna): string
    {
        $expresion = "lower(coalesce($columna, ''))";
        $sustituciones = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
            'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u', 'Ü' => 'u', 'Ñ' => 'n',
        ];

        foreach ($sustituciones as $conAcento => $sinAcento) {
            $expresion = "replace($expresion, '$conAcento', '$sinAcento')";
        }

        return $expresion;
    }
}
