<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResolverRetoRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'respuesta' => ['required', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'respuesta.required' => 'Escribe una respuesta para abrir la puerta.',
            'respuesta.string' => 'La respuesta debe ser un texto.',
            'respuesta.max' => 'La respuesta no puede superar los 2000 caracteres.',
        ];
    }
}
