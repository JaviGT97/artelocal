<?php

namespace App\Http\Controllers;

use App\Http\Requests\DireccionRequest;
use App\Models\Direccion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DireccionController extends Controller
{
    public function index(Request $peticion): View
    {
        $direcciones = $peticion->user()->direcciones()
            ->orderByDesc('predeterminada')
            ->orderBy('created_at')
            ->get();

        return view('cuenta.direcciones.index', ['direcciones' => $direcciones]);
    }

    public function crear(): View
    {
        return view('cuenta.direcciones.crear');
    }

    public function guardar(DireccionRequest $peticion): RedirectResponse
    {
        $usuario = $peticion->user();
        $datos = $peticion->safe()->except('predeterminada');
        $seraPredeterminada = $peticion->boolean('predeterminada') || $usuario->direcciones()->doesntExist();

        DB::transaction(function () use ($usuario, $datos, $seraPredeterminada) {
            if ($seraPredeterminada) {
                $usuario->direcciones()->update(['predeterminada' => false]);
            }

            $usuario->direcciones()->create([
                ...$datos,
                'predeterminada' => $seraPredeterminada,
            ]);
        });

        return redirect()->route('cuenta.direcciones.index')->with('mensaje', 'Dirección guardada.');
    }

    public function editar(Request $peticion, int $direccion): View
    {
        return view('cuenta.direcciones.editar', [
            'direccion' => $this->direccionPropia($peticion, $direccion),
        ]);
    }

    public function actualizar(DireccionRequest $peticion, int $direccion): RedirectResponse
    {
        $usuario = $peticion->user();
        $direccionPropia = $this->direccionPropia($peticion, $direccion);
        $datos = $peticion->safe()->except('predeterminada');
        $seraPredeterminada = $peticion->boolean('predeterminada');

        DB::transaction(function () use ($usuario, $direccionPropia, $datos, $seraPredeterminada) {
            if ($seraPredeterminada) {
                $usuario->direcciones()->whereKeyNot($direccionPropia->id)->update(['predeterminada' => false]);
            }

            $direccionPropia->update([
                ...$datos,
                'predeterminada' => $seraPredeterminada,
            ]);
        });

        return redirect()->route('cuenta.direcciones.index')->with('mensaje', 'Dirección actualizada.');
    }

    public function eliminar(Request $peticion, int $direccion): RedirectResponse
    {
        $usuario = $peticion->user();
        $direccionPropia = $this->direccionPropia($peticion, $direccion);
        $eraPredeterminada = $direccionPropia->predeterminada;

        DB::transaction(function () use ($usuario, $direccionPropia, $eraPredeterminada) {
            $direccionPropia->delete();

            if ($eraPredeterminada) {
                $siguiente = $usuario->direcciones()->latest()->first();
                $siguiente?->update(['predeterminada' => true]);
            }
        });

        return redirect()->route('cuenta.direcciones.index')->with('mensaje', 'Dirección eliminada.');
    }

    public function predeterminada(Request $peticion, int $direccion): RedirectResponse
    {
        $usuario = $peticion->user();
        $direccionPropia = $this->direccionPropia($peticion, $direccion);

        DB::transaction(function () use ($usuario, $direccionPropia) {
            $usuario->direcciones()->whereKeyNot($direccionPropia->id)->update(['predeterminada' => false]);
            $direccionPropia->update(['predeterminada' => true]);
        });

        return redirect()->route('cuenta.direcciones.index')->with('mensaje', 'Dirección predeterminada actualizada.');
    }

    private function direccionPropia(Request $peticion, int $direccion): Direccion
    {
        return $peticion->user()->direcciones()->findOrFail($direccion);
    }
}
