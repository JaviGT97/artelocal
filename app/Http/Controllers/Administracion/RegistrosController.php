<?php

namespace App\Http\Controllers\Administracion;

use App\Http\Controllers\Controller;
use App\Models\RegistroActividad;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegistrosController extends Controller
{
    public function index(Request $peticion): View
    {
        $accion = $peticion->query('accion', 'todas');
        $entidad = $peticion->query('entidad', 'todas');
        $buscar = trim((string) $peticion->query('buscar', ''));

        if (! array_key_exists($accion, RegistroActividad::acciones()) && $accion !== 'todas') {
            $accion = 'todas';
        }

        if (! array_key_exists($entidad, RegistroActividad::entidades()) && $entidad !== 'todas') {
            $entidad = 'todas';
        }

        $registros = RegistroActividad::query()
            ->with('usuario')
            ->when($accion !== 'todas', fn ($consulta) => $consulta->where('accion', $accion))
            ->when($entidad !== 'todas', fn ($consulta) => $consulta->where('entidad', $entidad))
            ->when($buscar !== '', function ($consulta) use ($buscar) {
                $consulta->where(function ($consulta) use ($buscar) {
                    $consulta->where('descripcion', 'like', '%'.$buscar.'%')
                        ->orWhereHas('usuario', fn ($consulta) => $consulta->where('name', 'like', '%'.$buscar.'%'));
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $hoy = now()->startOfDay();
        $haceSieteDias = now()->subDays(6)->startOfDay();

        return view('administracion.registros.index', [
            'registros' => $registros,
            'accion' => $accion,
            'entidad' => $entidad,
            'buscar' => $buscar,
            'acciones' => RegistroActividad::acciones(),
            'entidades' => RegistroActividad::entidades(),
            'totalHoy' => RegistroActividad::where('created_at', '>=', $hoy)->count(),
            'totalSieteDias' => RegistroActividad::where('created_at', '>=', $haceSieteDias)->count(),
            'porAccion' => RegistroActividad::query()
                ->where('created_at', '>=', $haceSieteDias)
                ->selectRaw('accion, count(*) as total')
                ->groupBy('accion')
                ->pluck('total', 'accion'),
            'porEntidad' => RegistroActividad::query()
                ->where('created_at', '>=', $haceSieteDias)
                ->selectRaw('entidad, count(*) as total')
                ->groupBy('entidad')
                ->pluck('total', 'entidad'),
        ]);
    }

    public function mostrar(RegistroActividad $registro): View
    {
        return view('administracion.registros.mostrar', [
            'registro' => $registro->load('usuario'),
        ]);
    }
}
