<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContrasenaRequest;
use App\Http\Requests\PerfilRequest;
use App\Servicios\RegistroActividadServicio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PerfilController extends Controller
{
    public function mostrar(Request $peticion): View
    {
        return view('cuenta.perfil', ['usuario' => $peticion->user()]);
    }

    public function actualizar(PerfilRequest $peticion): RedirectResponse
    {
        $usuario = $peticion->user();
        $nombreAnterior = $usuario->name;
        $correoCambiado = $usuario->email !== $peticion->validated('email');
        $nombreCambiado = $nombreAnterior !== $peticion->validated('nombre');

        $usuario->name = $peticion->validated('nombre');
        $usuario->email = $peticion->validated('email');

        if ($correoCambiado) {
            $usuario->email_verified_at = null;
        }

        $usuario->save();

        if ($nombreCambiado || $correoCambiado) {
            $campos = array_values(array_filter([
                $nombreCambiado ? 'nombre' : null,
                $correoCambiado ? 'correo electrónico' : null,
            ]));
            RegistroActividadServicio::registrar(
                'editar',
                'perfil',
                $usuario->id,
                $usuario->name.' actualizó su perfil ('.implode(' y ', $campos).').',
                ['campos_cambiados' => $campos],
                $usuario
            );
        }

        $mensaje = $correoCambiado
            ? 'Perfil actualizado. Has cambiado tu correo electrónico y queda pendiente de verificar; la verificación por correo se activará cuando el envío de correos esté en marcha.'
            : 'Perfil actualizado.';

        return redirect()->route('cuenta.perfil')->with('mensaje', $mensaje);
    }

    public function actualizarContrasena(ContrasenaRequest $peticion): RedirectResponse
    {
        $usuario = $peticion->user();

        if (! Hash::check($peticion->validated('contrasena_actual'), $usuario->password)) {
            throw ValidationException::withMessages([
                'contrasena_actual' => 'La contraseña actual no es correcta.',
            ]);
        }

        $usuario->password = Hash::make($peticion->validated('contrasena_nueva'));
        $usuario->save();

        RegistroActividadServicio::registrar(
            'cambiar_contrasena',
            'perfil',
            $usuario->id,
            $usuario->name.' cambió su contraseña.',
            [],
            $usuario
        );

        $peticion->session()->regenerate();

        return redirect()->route('cuenta.perfil')->with('mensaje', 'Contraseña actualizada.');
    }
}
