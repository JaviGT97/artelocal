<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TiendaAdministracionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->esAdministrador() ?? false;
    }

    public function rules(): array
    {
        return [
            'usuario_id' => ['required', 'integer', 'exists:users,id'],
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string', 'max:2000'],
            'localidad' => ['nullable', 'string', 'max:255'],
            'plan' => ['required', Rule::in(['semilla', 'taller', 'cooperativa'])],
            'activa' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'usuario_id.required' => 'Elige la persona dueña de la tienda.',
            'usuario_id.exists' => 'Esa persona no existe en ArteLocal.',
            'nombre.required' => 'Escribe el nombre de la tienda.',
            'nombre.max' => 'El nombre de la tienda es demasiado largo.',
            'descripcion.max' => 'La descripción es demasiado larga.',
            'localidad.max' => 'La localidad es demasiado larga.',
            'plan.required' => 'Elige el plan de la tienda.',
            'plan.in' => 'Ese plan no existe en ArteLocal.',
        ];
    }
}
