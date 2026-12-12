<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContrasenaRequest;
use App\Http\Requests\PerfilRequest;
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
        $correoCambiado = $usuario->email !== $peticion->validated('email');

        $usuario->name = $peticion->validated('nombre');
        $usuario->email = $peticion->validated('email');

        if ($correoCambiado) {
            $usuario->email_verified_at = null;
        }

        $usuario->save();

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

        $peticion->session()->regenerate();

        return redirect()->route('cuenta.perfil')->with('mensaje', 'Contraseña actualizada.');
    }
}
