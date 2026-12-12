<?php

namespace App\Http\Controllers\Administracion;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductoAdministracionRequest;
use App\Models\Categoria;
use App\Models\Producto;
use App\Servicios\RegistroActividadServicio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductosController extends Controller
{
    public function index(Request $peticion): View
    {
        $buscar = trim((string) $peticion->query('buscar', ''));
        $categoriaId = $peticion->query('categoria');
        $estado = $peticion->query('estado', 'todos');

        if (! in_array($estado, ['todos', 'activos', 'inactivos'], true)) {
            $estado = 'todos';
        }

        $productos = Producto::with('categoria')
            ->when($buscar !== '', fn ($consulta) => $consulta->where('nombre', 'like', '%'.$buscar.'%'))
            ->when($categoriaId !== null && $categoriaId !== '', fn ($consulta) => $consulta->where('categoria_id', (int) $categoriaId))
            ->when($estado === 'activos', fn ($consulta) => $consulta->where('activo', true))
            ->when($estado === 'inactivos', fn ($consulta) => $consulta->where('activo', false))
            ->orderBy('nombre')
            ->get();

        return view('administracion.productos.index', [
            'productos' => $productos,
            'categorias' => Categoria::orderBy('nombre')->get(),
            'buscar' => $buscar,
            'categoriaId' => $categoriaId,
            'estado' => $estado,
        ]);
    }

    public function crear(): View
    {
        return view('administracion.productos.formulario', [
            'producto' => new Producto(['activo' => true, 'existencias' => 0]),
            'categorias' => Categoria::orderBy('nombre')->get(),
            'precioTexto' => '',
        ]);
    }

    public function guardar(ProductoAdministracionRequest $peticion): RedirectResponse
    {
        $datos = $this->datosProducto($peticion);

        if ($peticion->hasFile('imagen')) {
            $datos['imagen'] = 'storage/'.$peticion->file('imagen')->store('productos', 'public');
        }

        $producto = Producto::create($datos);

        RegistroActividadServicio::registrar('crear', 'producto', $producto->id, RegistroActividadServicio::nombreAutor().' creó el producto '.$producto->nombre.' en administración.', ['nombre' => $producto->nombre, 'precio_centimos' => $producto->precio_centimos, 'existencias' => $producto->existencias, 'activo' => $producto->activo]);

        return redirect()->route('administracion.productos.index')
            ->with('mensaje', 'Producto creado correctamente.');
    }

    public function editar(Producto $producto): View
    {
        return view('administracion.productos.formulario', [
            'producto' => $producto,
            'categorias' => Categoria::orderBy('nombre')->get(),
            'precioTexto' => number_format($producto->precio_centimos / 100, 2, ',', ''),
        ]);
    }

    public function actualizar(ProductoAdministracionRequest $peticion, Producto $producto): RedirectResponse
    {
        $datos = $this->datosProducto($peticion);

        if ($peticion->hasFile('imagen')) {
            $this->borrarFotoSubida($producto);
            $datos['imagen'] = 'storage/'.$peticion->file('imagen')->store('productos', 'public');
        }

        $producto->update($datos);

        RegistroActividadServicio::registrar('editar', 'producto', $producto->id, RegistroActividadServicio::nombreAutor().' editó el producto '.$producto->nombre.' en administración.', ['nombre' => $producto->nombre, 'precio_centimos' => $producto->precio_centimos, 'existencias' => $producto->existencias, 'activo' => $producto->activo]);

        return redirect()->route('administracion.productos.index')
            ->with('mensaje', 'Producto actualizado correctamente.');
    }

    public function alternar(Producto $producto): RedirectResponse
    {
        $producto->update(['activo' => ! $producto->activo]);

        RegistroActividadServicio::registrar($producto->activo ? 'activar' : 'desactivar', 'producto', $producto->id, RegistroActividadServicio::nombreAutor().($producto->activo ? ' activó el producto ' : ' desactivó el producto ').$producto->nombre.' en administración.', ['nombre' => $producto->nombre, 'activo' => $producto->activo]);

        return back()->with('mensaje', $producto->activo
            ? 'Producto activado: ya se ve en el catálogo.'
            : 'Producto desactivado: ya no se ve en el catálogo.');
    }

    public function eliminar(Producto $producto): RedirectResponse
    {
        $nombre = $producto->nombre;
        $identificador = $producto->id;
        $this->borrarFotoSubida($producto);
        $producto->delete();

        RegistroActividadServicio::registrar('eliminar', 'producto', $identificador, RegistroActividadServicio::nombreAutor().' eliminó el producto '.$nombre.' en administración.', ['nombre' => $nombre]);

        return redirect()->route('administracion.productos.index')
            ->with('mensaje', 'Producto eliminado correctamente.');
    }

    private function datosProducto(ProductoAdministracionRequest $peticion): array
    {
        $validados = $peticion->validated();

        return [
            'nombre' => $validados['nombre'],
            'descripcion' => $validados['descripcion'] ?? null,
            'categoria_id' => (int) $validados['categoria_id'],
            'precio_centimos' => $peticion->precioEnCentimos(),
            'existencias' => (int) $validados['existencias'],
            'activo' => $peticion->boolean('activo'),
        ];
    }

    private function borrarFotoSubida(Producto $producto): void
    {
        if ($producto->imagen !== null && str_starts_with($producto->imagen, 'storage/productos/')) {
            Storage::disk('public')->delete(substr($producto->imagen, strlen('storage/')));
        }
    }
}
