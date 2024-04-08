<?php

namespace App\Http\Requests;

use App\Rules\selectVacio;
use Illuminate\Foundation\Http\FormRequest;

class IdiomaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'estado_idioma_maneja' => new selectVacio,
            'nivel_idioma' => 'nullable|numeric|between:1,100',
            'nivel_idioma_l' => 'nullable|numeric|between:1,100',
            'nivel_idioma_e' => 'nullable|numeric|between:1,100',
        ];
    }
    public function messages()
    {
        return [
            'nivel_idioma.numeric' => 'Ingrese solo numeros',
            'nivel_idioma.between' => 'Ingrese solo numeros del 1 al 100',
            'nivel_idioma_l.numeric' => 'Ingrese solo numeros',
            'nivel_idioma_l.between' => 'Ingrese solo numeros del 1 al 100',
            'nivel_idioma_e.numeric' => 'Ingrese solo numeros',
            'nivel_idioma_e.between' => 'Ingrese solo numeros del 1 al 100'
        ];

    }
}
