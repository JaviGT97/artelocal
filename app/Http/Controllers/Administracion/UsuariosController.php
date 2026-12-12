<?php

namespace App\Http\Controllers\Administracion;

use App\Http\Controllers\Controller;
use App\Http\Requests\RolUsuarioRequest;
use App\Http\Requests\UsuarioAdministracionRequest;
use App\Models\User;
use App\Servicios\RegistroActividadServicio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UsuariosController extends Controller
{
    public function index(Request $peticion): View
    {
        $buscar = trim((string) $peticion->query('buscar', ''));

        $usuarios = User::query()
            ->with('tienda')
            ->withCount('direcciones')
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

    public function crear(): View
    {
        return view('administracion.usuarios.formulario', ['usuario' => null]);
    }

    public function guardar(UsuarioAdministracionRequest $peticion): RedirectResponse
    {
        $datos = $peticion->validated();

        $usuario = User::create([
            'name' => $datos['nombre'],
            'email' => $datos['correo'],
            'rol' => $datos['rol'],
            'password' => Hash::make($datos['contrasena']),
        ]);

        RegistroActividadServicio::registrar('crear', 'usuario', $usuario->id, RegistroActividadServicio::nombreAutor().' creó el usuario '.$usuario->name.' con rol '.$usuario->rol.'.', ['nombre' => $usuario->name, 'correo' => $usuario->email, 'rol' => $usuario->rol]);

        return redirect()->route('administracion.usuarios.index')
            ->with('mensaje', 'Usuario '.$usuario->name.' creado con rol '.$usuario->rol.'.');
    }

    public function editar(User $usuario): View
    {
        return view('administracion.usuarios.formulario', ['usuario' => $usuario]);
    }

    public function actualizar(UsuarioAdministracionRequest $peticion, User $usuario): RedirectResponse
    {
        $datos = $peticion->validated();
        $error = $this->errorAlCambiarRol($peticion, $usuario, $datos['rol']);

        if ($error !== null) {
            return back()->withInput()->with('error', $error);
        }

        $cambios = [
            'name' => $datos['nombre'],
            'email' => $datos['correo'],
            'rol' => $datos['rol'],
        ];

        if (! empty($datos['contrasena'])) {
            $cambios['password'] = Hash::make($datos['contrasena']);
        }

        $rolAnterior = $usuario->rol;
        $usuario->update($cambios);

        if ($rolAnterior !== $usuario->rol) {
            RegistroActividadServicio::registrar('cambiar_rol', 'usuario', $usuario->id, RegistroActividadServicio::nombreAutor().' cambió el rol de '.$usuario->name.' de '.$rolAnterior.' a '.$usuario->rol.'.', ['nombre' => $usuario->name, 'rol_anterior' => $rolAnterior, 'rol_nuevo' => $usuario->rol]);
        }

        RegistroActividadServicio::registrar('editar', 'usuario', $usuario->id, RegistroActividadServicio::nombreAutor().' editó el usuario '.$usuario->name.'.', ['nombre' => $usuario->name, 'correo' => $usuario->email, 'rol' => $usuario->rol]);

        return redirect()->route('administracion.usuarios.index')
            ->with('mensaje', 'Usuario '.$usuario->name.' actualizado.');
    }

    public function eliminar(Request $peticion, User $usuario): RedirectResponse
    {
        if ($usuario->id === $peticion->user()->id) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta de administrador.');
        }

        if ($usuario->esAdministrador() && User::where('rol', 'administrador')->count() <= 1) {
            return back()->with('error', 'La tienda no puede quedarse sin administradores.');
        }

        $nombre = $usuario->name;
        $identificador = $usuario->id;
        $rol = $usuario->rol;
        $usuario->delete();

        RegistroActividadServicio::registrar('eliminar', 'usuario', $identificador, RegistroActividadServicio::nombreAutor().' eliminó el usuario '.$nombre.'.', ['nombre' => $nombre, 'rol' => $rol]);

        return redirect()->route('administracion.usuarios.index')
            ->with('mensaje', 'Usuario '.$nombre.' eliminado.');
    }

    public function actualizarRol(RolUsuarioRequest $peticion, User $usuario): RedirectResponse
    {
        $rolNuevo = $peticion->validated('rol');
        $error = $this->errorAlCambiarRol($peticion, $usuario, $rolNuevo);

        if ($error !== null) {
            return back()->with('error', $error);
        }

        $rolAnterior = $usuario->rol;
        $usuario->update(['rol' => $rolNuevo]);

        RegistroActividadServicio::registrar('cambiar_rol', 'usuario', $usuario->id, RegistroActividadServicio::nombreAutor().' cambió el rol de '.$usuario->name.' de '.$rolAnterior.' a '.$rolNuevo.'.', ['nombre' => $usuario->name, 'rol_anterior' => $rolAnterior, 'rol_nuevo' => $rolNuevo]);

        return back()->with('mensaje', 'Rol de '.$usuario->name.' actualizado a '.$rolNuevo.'.');
    }

    private function errorAlCambiarRol(Request $peticion, User $usuario, string $rolNuevo): ?string
    {
        if ($usuario->id === $peticion->user()->id && $rolNuevo !== 'administrador') {
            return 'No puedes quitarte a ti mismo el rol de administrador.';
        }

        if ($usuario->esAdministrador()
            && $rolNuevo !== 'administrador'
            && User::where('rol', 'administrador')->count() <= 1) {
            return 'La tienda no puede quedarse sin administradores.';
        }

        return null;
    }
}
