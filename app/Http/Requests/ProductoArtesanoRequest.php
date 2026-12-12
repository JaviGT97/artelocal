<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductoArtesanoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $usuario = $this->user();

        return $usuario !== null && $usuario->esArtesano() && $usuario->tienda !== null;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string', 'max:2000'],
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'precio' => ['required', 'string', 'regex:/^\d{1,6}([.,]\d{1,2})?$/'],
            'existencias' => ['required', 'integer', 'min:0', 'max:100000'],
            'activo' => ['nullable', 'boolean'],
            'imagen' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Escribe el nombre del producto.',
            'categoria_id.required' => 'Elige una categoría.',
            'categoria_id.exists' => 'La categoría elegida no existe.',
            'precio.required' => 'Escribe el precio en euros.',
            'precio.regex' => 'Escribe el precio en euros con hasta dos decimales, por ejemplo 18,50.',
            'existencias.required' => 'Escribe las existencias.',
            'existencias.integer' => 'Las existencias deben ser un número entero.',
            'existencias.min' => 'Las existencias no pueden ser negativas.',
            'imagen.mimes' => 'La foto debe ser JPG, PNG o WebP.',
            'imagen.max' => 'La foto no puede superar 2 MB.',
        ];
    }

    public function precioEnCentimos(): int
    {
        $precio = str_replace(',', '.', trim((string) $this->validated('precio')));
        $partes = explode('.', $precio);
        $euros = (int) $partes[0];
        $centimos = isset($partes[1]) ? (int) str_pad($partes[1], 2, '0') : 0;

        return $euros * 100 + $centimos;
    }
}
