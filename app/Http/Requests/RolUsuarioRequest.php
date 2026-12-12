<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RolUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->esAdministrador() ?? false;
    }

    public function rules(): array
    {
        return [
            'rol' => ['required', Rule::in(['cliente', 'artesano', 'administrador'])],
        ];
    }

    public function messages(): array
    {
        return [
            'rol.required' => 'Elige un rol.',
            'rol.in' => 'El rol elegido no es válido.',
        ];
    }
}
