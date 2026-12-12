<?php

namespace App\Http\Controllers\Administracion;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoriaAdministracionRequest;
use App\Models\Categoria;
use App\Servicios\RegistroActividadServicio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoriasController extends Controller
{
    public function index(): View
    {
        return view('administracion.categorias.index', [
            'categorias' => Categoria::withCount('productos')->orderBy('nombre')->get(),
        ]);
    }

    public function crear(): View
    {
        return view('administracion.categorias.formulario', [
            'categoria' => new Categoria(),
        ]);
    }

    public function guardar(CategoriaAdministracionRequest $peticion): RedirectResponse
    {
        $validados = $peticion->validated();

        $categoria = Categoria::create([
            'nombre' => $validados['nombre'],
            'slug' => $this->slugUnico($validados['nombre']),
            'descripcion' => $validados['descripcion'] ?? null,
        ]);

        RegistroActividadServicio::registrar('crear', 'categoria', $categoria->id, RegistroActividadServicio::nombreAutor().' creó la categoría '.$categoria->nombre.'.', ['nombre' => $categoria->nombre, 'slug' => $categoria->slug]);

        return redirect()->route('administracion.categorias.index')
            ->with('mensaje', 'Categoría creada correctamente.');
    }

    public function editar(Categoria $categoria): View
    {
        return view('administracion.categorias.formulario', [
            'categoria' => $categoria,
        ]);
    }

    public function actualizar(CategoriaAdministracionRequest $peticion, Categoria $categoria): RedirectResponse
    {
        $validados = $peticion->validated();

        $categoria->update([
            'nombre' => $validados['nombre'],
            'slug' => $validados['nombre'] === $categoria->nombre
                ? $categoria->slug
                : $this->slugUnico($validados['nombre'], $categoria->id),
            'descripcion' => $validados['descripcion'] ?? null,
        ]);

        RegistroActividadServicio::registrar('editar', 'categoria', $categoria->id, RegistroActividadServicio::nombreAutor().' editó la categoría '.$categoria->nombre.'.', ['nombre' => $categoria->nombre, 'slug' => $categoria->slug]);

        return redirect()->route('administracion.categorias.index')
            ->with('mensaje', 'Categoría actualizada correctamente.');
    }

    public function eliminar(Categoria $categoria): RedirectResponse
    {
        if ($categoria->productos()->exists()) {
            return back()->with('error', 'No se puede eliminar «'.$categoria->nombre.'» porque tiene productos. Mueve o elimina antes esos productos.');
        }

        $nombre = $categoria->nombre;
        $identificador = $categoria->id;
        $categoria->delete();

        RegistroActividadServicio::registrar('eliminar', 'categoria', $identificador, RegistroActividadServicio::nombreAutor().' eliminó la categoría '.$nombre.'.', ['nombre' => $nombre]);

        return redirect()->route('administracion.categorias.index')
            ->with('mensaje', 'Categoría eliminada correctamente.');
    }

    private function slugUnico(string $nombre, ?int $categoriaIgnorada = null): string
    {
        $base = Str::slug($nombre);
        $slug = $base !== '' ? $base : 'categoria';
        $sufijo = 2;

        while (Categoria::where('slug', $slug)
            ->when($categoriaIgnorada !== null, fn ($consulta) => $consulta->where('id', '!=', $categoriaIgnorada))
            ->exists()) {
            $slug = ($base !== '' ? $base : 'categoria').'-'.$sufijo;
            $sufijo++;
        }

        return $slug;
    }
}
