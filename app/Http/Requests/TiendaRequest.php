<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TiendaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && ! $this->user()->esAdministrador();
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string', 'max:2000'],
            'localidad' => ['nullable', 'string', 'max:255'],
            'activa' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Escribe el nombre de tu tienda.',
            'nombre.max' => 'El nombre de la tienda es demasiado largo.',
            'descripcion.max' => 'La descripción es demasiado larga.',
            'localidad.max' => 'La localidad es demasiado larga.',
        ];
    }
}
