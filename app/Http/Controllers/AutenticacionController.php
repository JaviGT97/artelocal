<?php

namespace App\Http\Controllers;

use App\Http\Requests\AccesoRequest;
use App\Http\Requests\RegistroRequest;
use App\Models\User;
use App\Servicios\RegistroActividadServicio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AutenticacionController extends Controller
{
    public function mostrarRegistro(): View
    {
        return view('autenticacion.registro');
    }

    public function registrar(RegistroRequest $peticion): RedirectResponse
    {
        $usuario = User::create([
            'name' => $peticion->validated('nombre'),
            'email' => $peticion->validated('email'),
            'password' => Hash::make($peticion->validated('contrasena')),
            'rol' => 'cliente',
        ]);

        RegistroActividadServicio::registrar(
            'registrar_usuario',
            'usuario',
            $usuario->id,
            $usuario->name.' se registró en ArteLocal como cliente.',
            ['nombre' => $usuario->name, 'correo' => $usuario->email, 'rol' => $usuario->rol],
            $usuario
        );

        Auth::login($usuario);
        $peticion->session()->regenerate();

        return redirect()->route('cuenta')->with('mensaje', 'Bienvenido a ArteLocal, '.$usuario->name.'. Tu cuenta ya está creada.');
    }

    public function mostrarAcceso(): View
    {
        return view('autenticacion.acceso');
    }

    public function acceder(AccesoRequest $peticion): RedirectResponse
    {
        $credenciales = [
            'email' => $peticion->validated('email'),
            'password' => $peticion->validated('contrasena'),
        ];

        if (! Auth::attempt($credenciales)) {
            throw ValidationException::withMessages([
                'email' => 'El correo electrónico o la contraseña no son correctos.',
            ]);
        }

        $peticion->session()->regenerate();

        RegistroActividadServicio::registrar(
            'iniciar_sesion',
            'sesion',
            Auth::id(),
            Auth::user()->name.' inició sesión en ArteLocal.',
            ['rol' => Auth::user()->rol],
            Auth::user()
        );

        return redirect()->intended(route('cuenta'))->with('mensaje', 'Hola de nuevo, '.Auth::user()->name.'.');
    }

    public function salir(Request $peticion): RedirectResponse
    {
        $usuario = $peticion->user();

        if ($usuario !== null) {
            RegistroActividadServicio::registrar(
                'cerrar_sesion',
                'sesion',
                $usuario->id,
                $usuario->name.' cerró sesión en ArteLocal.',
                ['rol' => $usuario->rol],
                $usuario
            );
        }

        Auth::logout();
        $peticion->session()->invalidate();
        $peticion->session()->regenerateToken();

        return redirect('/')->with('mensaje', 'Has cerrado sesión. Hasta pronto.');
    }
}
