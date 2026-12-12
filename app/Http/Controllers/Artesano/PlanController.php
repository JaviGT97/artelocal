<?php

namespace App\Http\Controllers\Artesano;

use App\Http\Controllers\Controller;
use App\Models\Tienda;
use App\Servicios\RegistroActividadServicio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlanController extends Controller
{
    public function index(Request $peticion): View
    {
        $tienda = $peticion->user()->tienda;

        return view('artesano.plan.index', [
            'tienda' => $tienda,
            'planes' => Tienda::planes(),
            'totalProductos' => $tienda->productos()->count(),
        ]);
    }

    public function actualizar(Request $peticion): RedirectResponse
    {
        $datos = $peticion->validate([
            'plan' => ['required', 'in:semilla,taller,cooperativa'],
        ], [
            'plan.required' => 'Elige el plan al que quieres cambiar.',
            'plan.in' => 'Ese plan no existe en ArteLocal.',
        ]);

        $tienda = $peticion->user()->tienda;
        $planDestino = Tienda::planes()[$datos['plan']];

        if ($tienda->plan === $datos['plan']) {
            return back()->with('error', 'Tu tienda ya está en el plan '.$planDestino['nombre'].'.');
        }

        $totalProductos = $tienda->productos()->count();
        $limiteDestino = $planDestino['limite'];

        if ($limiteDestino !== null && $totalProductos > $limiteDestino) {
            $sobran = $totalProductos - $limiteDestino;

            return back()->with('error', 'No puedes bajar al plan '.$planDestino['nombre'].' todavía: tienes '.$totalProductos.' productos y ese plan permite '.$limiteDestino.'. Te sobran '.$sobran.' '.($sobran === 1 ? 'producto' : 'productos').'; retira los que no necesites y vuelve a intentarlo. No se ha cambiado nada.');
        }

        $planAnterior = $tienda->plan;
        $tienda->update([
            'plan' => $datos['plan'],
            'plan_actualizado_en' => now(),
        ]);

        RegistroActividadServicio::registrar('cambiar_plan', 'tienda', $tienda->id, RegistroActividadServicio::nombreAutor().' cambió el plan de '.$tienda->nombre.' de '.Tienda::planes()[$planAnterior]['nombre'].' a '.$planDestino['nombre'].'.', ['nombre' => $tienda->nombre, 'plan_anterior' => $planAnterior, 'plan_nuevo' => $datos['plan']]);

        return redirect()->route('mi-tienda.plan.index')
            ->with('mensaje', 'Tu tienda está ahora en el plan '.$planDestino['nombre'].'. En esta fase de pruebas el cambio se aplica sin cobro; el pago real llegará con Stripe.');
    }
}
