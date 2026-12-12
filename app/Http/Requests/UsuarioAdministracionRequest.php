<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UsuarioAdministracionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->esAdministrador() ?? false;
    }

    public function rules(): array
    {
        $usuario = $this->route('usuario');
        $esEdicion = $usuario instanceof User;

        return [
            'nombre' => ['required', 'string', 'max:255'],
            'correo' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($esEdicion ? $usuario->id : null)],
            'rol' => ['required', Rule::in(['cliente', 'artesano', 'administrador'])],
            'contrasena' => [$esEdicion ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Escribe el nombre del usuario.',
            'correo.required' => 'Escribe el correo del usuario.',
            'correo.email' => 'El correo no tiene un formato válido.',
            'correo.unique' => 'Ya existe una cuenta con ese correo.',
            'rol.required' => 'Elige un rol.',
            'rol.in' => 'El rol elegido no es válido.',
            'contrasena.required' => 'Escribe una contraseña inicial.',
            'contrasena.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'contrasena.confirmed' => 'La confirmación de la contraseña no coincide.',
        ];
    }
}
