<?php

namespace App\Http\Controllers\Artesano;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductoArtesanoRequest;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Tienda;
use App\Servicios\RegistroActividadServicio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductosController extends Controller
{
    public function index(Request $peticion): View
    {
        $tienda = $peticion->user()->tienda;

        return view('artesano.productos.index', [
            'tienda' => $tienda,
            'productos' => $tienda->productos()->with('categoria')->orderBy('nombre')->get(),
            'limiteProductos' => $tienda->limiteProductos(),
            'puedeAnadir' => $tienda->puedeAnadirProducto(),
        ]);
    }

    public function crear(Request $peticion): View|RedirectResponse
    {
        $tienda = $peticion->user()->tienda;

        if (! $tienda->puedeAnadirProducto()) {
            return redirect()->route('mi-tienda.productos.index')
                ->with('error', $this->mensajeLimite($tienda));
        }

        return view('artesano.productos.formulario', [
            'tienda' => $tienda,
            'producto' => new Producto(['activo' => true, 'existencias' => 0]),
            'categorias' => Categoria::orderBy('nombre')->get(),
            'precioTexto' => '',
        ]);
    }

    public function guardar(ProductoArtesanoRequest $peticion): RedirectResponse
    {
        $tienda = $peticion->user()->tienda;

        if (! $tienda->puedeAnadirProducto()) {
            return redirect()->route('mi-tienda.productos.index')
                ->with('error', $this->mensajeLimite($tienda));
        }

        $datos = $this->datosProducto($peticion);

        if ($peticion->hasFile('imagen')) {
            $datos['imagen'] = 'storage/'.$peticion->file('imagen')->store('productos', 'public');
        }

        $producto = $tienda->productos()->create($datos);

        RegistroActividadServicio::registrar('crear', 'producto', $producto->id, RegistroActividadServicio::nombreAutor().' creó el producto '.$producto->nombre.' en su tienda '.$tienda->nombre.'.', ['nombre' => $producto->nombre, 'tienda' => $tienda->nombre, 'precio_centimos' => $producto->precio_centimos, 'existencias' => $producto->existencias, 'activo' => $producto->activo]);

        return redirect()->route('mi-tienda.productos.index')
            ->with('mensaje', 'Producto creado correctamente en tu tienda.');
    }

    public function editar(Request $peticion, int $producto): View
    {
        $tienda = $peticion->user()->tienda;
        $productoPropio = $this->productoPropio($tienda, $producto);

        return view('artesano.productos.formulario', [
            'tienda' => $tienda,
            'producto' => $productoPropio,
            'categorias' => Categoria::orderBy('nombre')->get(),
            'precioTexto' => number_format($productoPropio->precio_centimos / 100, 2, ',', ''),
        ]);
    }

    public function actualizar(ProductoArtesanoRequest $peticion, int $producto): RedirectResponse
    {
        $tienda = $peticion->user()->tienda;
        $productoPropio = $this->productoPropio($tienda, $producto);
        $datos = $this->datosProducto($peticion);

        if ($peticion->hasFile('imagen')) {
            $this->borrarFotoSubida($productoPropio);
            $datos['imagen'] = 'storage/'.$peticion->file('imagen')->store('productos', 'public');
        }

        $productoPropio->update($datos);

        RegistroActividadServicio::registrar('editar', 'producto', $productoPropio->id, RegistroActividadServicio::nombreAutor().' editó el producto '.$productoPropio->nombre.' en su tienda '.$tienda->nombre.'.', ['nombre' => $productoPropio->nombre, 'tienda' => $tienda->nombre, 'precio_centimos' => $productoPropio->precio_centimos, 'existencias' => $productoPropio->existencias, 'activo' => $productoPropio->activo]);

        return redirect()->route('mi-tienda.productos.index')
            ->with('mensaje', 'Producto actualizado correctamente.');
    }

    public function alternar(Request $peticion, int $producto): RedirectResponse
    {
        $productoPropio = $this->productoPropio($peticion->user()->tienda, $producto);
        $productoPropio->update(['activo' => ! $productoPropio->activo]);

        RegistroActividadServicio::registrar($productoPropio->activo ? 'activar' : 'desactivar', 'producto', $productoPropio->id, RegistroActividadServicio::nombreAutor().($productoPropio->activo ? ' activó el producto ' : ' desactivó el producto ').$productoPropio->nombre.' en su tienda.', ['nombre' => $productoPropio->nombre, 'activo' => $productoPropio->activo]);

        return back()->with('mensaje', $productoPropio->activo
            ? 'Producto activado: ya se ve en tu tienda y en el catálogo.'
            : 'Producto desactivado: ya no se ve en tu tienda ni en el catálogo.');
    }

    public function eliminar(Request $peticion, int $producto): RedirectResponse
    {
        $productoPropio = $this->productoPropio($peticion->user()->tienda, $producto);
        $nombre = $productoPropio->nombre;
        $identificador = $productoPropio->id;
        $this->borrarFotoSubida($productoPropio);
        $productoPropio->delete();

        RegistroActividadServicio::registrar('eliminar', 'producto', $identificador, RegistroActividadServicio::nombreAutor().' eliminó el producto '.$nombre.' de su tienda.', ['nombre' => $nombre]);

        return redirect()->route('mi-tienda.productos.index')
            ->with('mensaje', 'Producto eliminado correctamente.');
    }

    private function productoPropio(Tienda $tienda, int $producto): Producto
    {
        return $tienda->productos()->findOrFail($producto);
    }

    private function mensajeLimite(Tienda $tienda): string
    {
        return 'Has alcanzado el límite de '.$tienda->limiteProductos().' productos del plan '.$tienda->plan_formateado.'. Revisa los planes de ArteLocal si tu taller necesita más espacio.';
    }

    private function datosProducto(ProductoArtesanoRequest $peticion): array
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
