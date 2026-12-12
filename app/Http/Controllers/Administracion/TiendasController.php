<?php

namespace App\Http\Controllers\Administracion;

use App\Http\Controllers\Controller;
use App\Http\Requests\TiendaAdministracionRequest;
use App\Models\Tienda;
use App\Models\User;
use App\Servicios\RegistroActividadServicio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TiendasController extends Controller
{
    public function index(Request $peticion): View
    {
        $buscar = trim((string) $peticion->query('buscar', ''));
        $plan = $peticion->query('plan', 'todos');
        $estado = $peticion->query('estado', 'todos');

        if (! in_array($plan, ['todos', 'semilla', 'taller', 'cooperativa'], true)) {
            $plan = 'todos';
        }

        if (! in_array($estado, ['todos', 'activas', 'inactivas'], true)) {
            $estado = 'todos';
        }

        $tiendas = Tienda::query()
            ->with('usuario')
            ->withCount([
                'productos',
                'productos as productos_activos' => fn ($consulta) => $consulta->where('activo', true),
            ])
            ->when($buscar !== '', function ($consulta) use ($buscar) {
                $consulta->where(function ($consulta) use ($buscar) {
                    $consulta->where('nombre', 'like', '%'.$buscar.'%')
                        ->orWhere('localidad', 'like', '%'.$buscar.'%');
                });
            })
            ->when($plan !== 'todos', fn ($consulta) => $consulta->where('plan', $plan))
            ->when($estado === 'activas', fn ($consulta) => $consulta->where('activa', true))
            ->when($estado === 'inactivas', fn ($consulta) => $consulta->where('activa', false))
            ->orderBy('nombre')
            ->get();

        return view('administracion.tiendas.index', [
            'tiendas' => $tiendas,
            'buscar' => $buscar,
            'plan' => $plan,
            'estado' => $estado,
            'planes' => Tienda::planes(),
        ]);
    }

    public function crear(): View
    {
        return view('administracion.tiendas.formulario', [
            'tienda' => null,
            'usuariosDisponibles' => $this->usuariosDisponibles(),
            'planes' => Tienda::planes(),
        ]);
    }

    public function guardar(TiendaAdministracionRequest $peticion): RedirectResponse
    {
        $datos = $peticion->validated();
        $dueno = User::findOrFail($datos['usuario_id']);
        $error = $this->errorAlAsignarDueno($dueno);

        if ($error !== null) {
            return back()->withInput()->with('error', $error);
        }

        $tienda = Tienda::create([
            'user_id' => $dueno->id,
            'nombre' => $datos['nombre'],
            'slug' => Tienda::slugUnico($datos['nombre']),
            'descripcion' => $datos['descripcion'] ?? null,
            'localidad' => $datos['localidad'] ?? null,
            'plan' => $datos['plan'],
            'plan_actualizado_en' => now(),
            'activa' => $peticion->boolean('activa'),
        ]);

        if ($dueno->esCliente()) {
            $dueno->update(['rol' => 'artesano']);
        }

        RegistroActividadServicio::registrar(
            'crear',
            'tienda',
            $tienda->id,
            RegistroActividadServicio::nombreAutor().' creó la tienda '.$tienda->nombre.' para '.$dueno->name.' con el plan '.Tienda::planes()[$tienda->plan]['nombre'].'.',
            ['nombre' => $tienda->nombre, 'dueno' => $dueno->name, 'plan' => $tienda->plan, 'activa' => $tienda->activa]
        );

        return redirect()->route('administracion.tiendas.index')
            ->with('mensaje', 'Tienda '.$tienda->nombre.' creada para '.$dueno->name.'.');
    }

    public function editar(Tienda $tienda): View
    {
        return view('administracion.tiendas.formulario', [
            'tienda' => $tienda->load('usuario'),
            'usuariosDisponibles' => $this->usuariosDisponibles($tienda),
            'planes' => Tienda::planes(),
        ]);
    }

    public function actualizar(TiendaAdministracionRequest $peticion, Tienda $tienda): RedirectResponse
    {
        $datos = $peticion->validated();
        $dueno = User::findOrFail($datos['usuario_id']);

        if ($dueno->id !== $tienda->user_id) {
            $error = $this->errorAlAsignarDueno($dueno);

            if ($error !== null) {
                return back()->withInput()->with('error', $error);
            }
        }

        $planAnterior = $tienda->plan;
        $duenoAnterior = $tienda->usuario?->name;
        $limiteDestino = Tienda::planes()[$datos['plan']]['limite'];
        $totalProductos = $tienda->productos()->count();

        if ($datos['plan'] !== $planAnterior && $limiteDestino !== null && $totalProductos > $limiteDestino) {
            $sobran = $totalProductos - $limiteDestino;

            return back()->withInput()->with('error', 'No se puede bajar '.$tienda->nombre.' al plan '.Tienda::planes()[$datos['plan']]['nombre'].' todavía: tiene '.$totalProductos.' productos y ese plan permite '.$limiteDestino.'. Sobran '.$sobran.' '.($sobran === 1 ? 'producto' : 'productos').'; no se ha cambiado nada.');
        }

        $tienda->update([
            'user_id' => $dueno->id,
            'nombre' => $datos['nombre'],
            'slug' => $datos['nombre'] === $tienda->nombre
                ? $tienda->slug
                : Tienda::slugUnico($datos['nombre'], $tienda->id),
            'descripcion' => $datos['descripcion'] ?? null,
            'localidad' => $datos['localidad'] ?? null,
            'plan' => $datos['plan'],
            'plan_actualizado_en' => $datos['plan'] !== $planAnterior ? now() : $tienda->plan_actualizado_en,
            'activa' => $peticion->boolean('activa'),
        ]);

        if ($dueno->esCliente()) {
            $dueno->update(['rol' => 'artesano']);
        }

        if ($datos['plan'] !== $planAnterior) {
            RegistroActividadServicio::registrar(
                'cambiar_plan',
                'tienda',
                $tienda->id,
                RegistroActividadServicio::nombreAutor().' cambió el plan de '.$tienda->nombre.' de '.Tienda::planes()[$planAnterior]['nombre'].' a '.Tienda::planes()[$datos['plan']]['nombre'].'.',
                ['nombre' => $tienda->nombre, 'plan_anterior' => $planAnterior, 'plan_nuevo' => $datos['plan']]
            );
        }

        RegistroActividadServicio::registrar(
            'editar',
            'tienda',
            $tienda->id,
            RegistroActividadServicio::nombreAutor().' editó la tienda '.$tienda->nombre.'.',
            ['nombre' => $tienda->nombre, 'dueno_anterior' => $duenoAnterior, 'dueno' => $dueno->name, 'plan' => $tienda->plan, 'activa' => $tienda->activa]
        );

        return redirect()->route('administracion.tiendas.index')
            ->with('mensaje', 'Tienda '.$tienda->nombre.' actualizada correctamente.');
    }

    public function alternar(Tienda $tienda): RedirectResponse
    {
        $tienda->update(['activa' => ! $tienda->activa]);

        RegistroActividadServicio::registrar(
            $tienda->activa ? 'activar' : 'desactivar',
            'tienda',
            $tienda->id,
            RegistroActividadServicio::nombreAutor().($tienda->activa ? ' activó la tienda ' : ' desactivó la tienda ').$tienda->nombre.'.',
            ['nombre' => $tienda->nombre, 'activa' => $tienda->activa]
        );

        return back()->with('mensaje', $tienda->activa
            ? 'Tienda activada: ya se ve en el directorio y en su página pública.'
            : 'Tienda desactivada: ya no se ve en el directorio ni en su página pública.');
    }

    public function eliminar(Tienda $tienda): RedirectResponse
    {
        $nombre = $tienda->nombre;
        $identificador = $tienda->id;
        $totalProductos = $tienda->productos()->count();
        $tienda->delete();

        RegistroActividadServicio::registrar(
            'eliminar',
            'tienda',
            $identificador,
            RegistroActividadServicio::nombreAutor().' eliminó la tienda '.$nombre.' con sus '.$totalProductos.' productos.',
            ['nombre' => $nombre, 'productos_eliminados' => $totalProductos]
        );

        return redirect()->route('administracion.tiendas.index')
            ->with('mensaje', 'Tienda '.$nombre.' eliminada con sus '.$totalProductos.' productos.');
    }

    private function usuariosDisponibles(?Tienda $tienda = null)
    {
        return User::query()
            ->where('rol', '!=', 'administrador')
            ->where(function ($consulta) use ($tienda) {
                $consulta->whereDoesntHave('tienda');

                if ($tienda !== null) {
                    $consulta->orWhere('id', $tienda->user_id);
                }
            })
            ->orderBy('name')
            ->get();
    }

    private function errorAlAsignarDueno(User $dueno): ?string
    {
        if ($dueno->esAdministrador()) {
            return 'La administración no puede ser dueña de una tienda.';
        }

        if ($dueno->tienda !== null) {
            return $dueno->name.' ya tiene una tienda: en ArteLocal cada artesano gestiona una sola tienda.';
        }

        return null;
    }
}
