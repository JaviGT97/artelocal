<?php

namespace App\Http\Controllers\Administracion;

use App\Http\Controllers\Controller;
use App\Http\Requests\RolUsuarioRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UsuariosController extends Controller
{
    public function index(Request $peticion): View
    {
        $buscar = trim((string) $peticion->query('buscar', ''));

        $usuarios = User::query()
            ->when($buscar !== '', function ($consulta) use ($buscar) {
                $consulta->where(function ($consulta) use ($buscar) {
                    $consulta->where('name', 'like', '%'.$buscar.'%')
                        ->orWhere('email', 'like', '%'.$buscar.'%');
                });
            })
            ->orderBy('name')
            ->get();

        return view('administracion.usuarios.index', [
            'usuarios' => $usuarios,
            'buscar' => $buscar,
        ]);
    }

    public function actualizarRol(RolUsuarioRequest $peticion, User $usuario): RedirectResponse
    {
        $rolNuevo = $peticion->validated('rol');

        if ($usuario->id === $peticion->user()->id && $rolNuevo !== 'administrador') {
            return back()->with('error', 'No puedes quitarte a ti mismo el rol de administrador.');
        }

        if ($usuario->esAdministrador()
            && $rolNuevo !== 'administrador'
            && User::where('rol', 'administrador')->count() <= 1) {
            return back()->with('error', 'La tienda no puede quedarse sin administradores.');
        }

        $usuario->update(['rol' => $rolNuevo]);

        return back()->with('mensaje', 'Rol de '.$usuario->name.' actualizado a '.$rolNuevo.'.');
    }
}
