<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContrasenaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'contrasena_actual' => ['required', 'string'],
            'contrasena_nueva' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'contrasena_actual.required' => 'Escribe tu contraseña actual.',
            'contrasena_nueva.required' => 'Escribe la nueva contraseña.',
            'contrasena_nueva.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'contrasena_nueva.confirmed' => 'Las contraseñas no coinciden.',
        ];
    }
}
