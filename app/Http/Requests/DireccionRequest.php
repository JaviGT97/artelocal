<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DireccionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre_completo' => ['required', 'string', 'max:255'],
            'calle' => ['required', 'string', 'max:255'],
            'numero' => ['required', 'string', 'max:20'],
            'piso' => ['nullable', 'string', 'max:50'],
            'codigo_postal' => ['required', 'string', 'regex:/^(0[1-9]|[1-4][0-9]|5[0-2])[0-9]{3}$/'],
            'localidad' => ['required', 'string', 'max:255'],
            'provincia' => ['required', 'string', 'max:255'],
            'telefono' => ['required', 'string', 'regex:/^[+0-9][0-9 ]{8,17}$/'],
            'predeterminada' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre_completo.required' => 'Escribe el nombre de quien recibe el pedido.',
            'calle.required' => 'Escribe la calle.',
            'numero.required' => 'Escribe el número.',
            'codigo_postal.required' => 'Escribe el código postal.',
            'codigo_postal.regex' => 'Escribe un código postal español de 5 dígitos.',
            'localidad.required' => 'Escribe la localidad.',
            'provincia.required' => 'Escribe la provincia.',
            'telefono.required' => 'Escribe un teléfono de contacto.',
            'telefono.regex' => 'Escribe un teléfono válido.',
        ];
    }
}
