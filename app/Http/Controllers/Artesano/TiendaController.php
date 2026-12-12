<?php

namespace App\Http\Controllers\Artesano;

use App\Http\Controllers\Controller;
use App\Http\Requests\TiendaRequest;
use App\Models\Tienda;
use App\Servicios\RegistroActividadServicio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TiendaController extends Controller
{
    public function crear(Request $peticion): View|RedirectResponse
    {
        $usuario = $peticion->user();

        if ($usuario->tienda !== null) {
            return $usuario->esArtesano()
                ? redirect()->route('mi-tienda.resumen')
                : redirect()->route('cuenta')->with('error', 'Ya tienes una tienda creada.');
        }

        abort_if($usuario->esAdministrador(), 403, 'La administración no necesita una tienda propia.');

        return view('artesano.tienda.formulario', ['tienda' => new Tienda(['activa' => true])]);
    }

    public function guardar(TiendaRequest $peticion): RedirectResponse
    {
        $usuario = $peticion->user();

        if ($usuario->tienda !== null) {
            return redirect()->route('mi-tienda.resumen')
                ->with('error', 'Ya tienes una tienda: en ArteLocal cada artesano gestiona una sola tienda.');
        }

        $validados = $peticion->validated();

        $tienda = $usuario->tienda()->create([
            'nombre' => $validados['nombre'],
            'slug' => Tienda::slugUnico($validados['nombre']),
            'descripcion' => $validados['descripcion'] ?? null,
            'localidad' => $validados['localidad'] ?? null,
            'plan' => 'semilla',
            'activa' => true,
        ]);

        if ($usuario->esCliente()) {
            $usuario->update(['rol' => 'artesano']);
        }

        RegistroActividadServicio::registrar('crear', 'tienda', $tienda->id, $usuario->name.' creó su tienda '.$tienda->nombre.' con el plan Semilla.', ['nombre' => $tienda->nombre, 'plan' => $tienda->plan, 'activa' => $tienda->activa], $usuario);

        return redirect()->route('mi-tienda.resumen')
            ->with('mensaje', 'Tu tienda está creada. Ya puedes añadir tus primeros productos.');
    }

    public function editar(Request $peticion): View
    {
        return view('artesano.tienda.formulario', ['tienda' => $peticion->user()->tienda]);
    }

    public function actualizar(TiendaRequest $peticion): RedirectResponse
    {
        $tienda = $peticion->user()->tienda;
        $validados = $peticion->validated();

        $tienda->update([
            'nombre' => $validados['nombre'],
            'slug' => $validados['nombre'] === $tienda->nombre
                ? $tienda->slug
                : Tienda::slugUnico($validados['nombre'], $tienda->id),
            'descripcion' => $validados['descripcion'] ?? null,
            'localidad' => $validados['localidad'] ?? null,
            'activa' => $peticion->boolean('activa'),
        ]);

        RegistroActividadServicio::registrar('editar', 'tienda', $tienda->id, RegistroActividadServicio::nombreAutor().' editó los datos de su tienda '.$tienda->nombre.'.', ['nombre' => $tienda->nombre, 'localidad' => $tienda->localidad, 'activa' => $tienda->activa]);

        return redirect()->route('mi-tienda.resumen')
            ->with('mensaje', 'Datos de tu tienda actualizados correctamente.');
    }
}
