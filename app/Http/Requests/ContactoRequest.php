<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactoRequest extends FormRequest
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
            'celular' => 'required|max_digits:10|min_digits:10|numeric',
            't_casa' => 'nullable|max_digits:10|min_digits:10|numeric',
            't_alterno' => 'nullable|max_digits:10|min_digits:10|numeric',
        ];
    }
    public function messages()
    {
        return [
            'celular.required' => 'El número de celular es requerido',
            'celular.max_digits' => 'Maximo 10 digitos',
            'celular.min_digits' => 'Minimo 10 digitos',
            'celular.numeric' => 'Ingrese solo numeros',
            't_casa.max_digits' => 'Maximo 10 digitos',
            't_casa.min_digits' => 'Minimo 10 digitos',
            't_casa.numeric' => 'Ingrese solo numeros',
            't_alterno.max_digits' => 'Maximo 10 digitos',
            't_alterno.min_digits' => 'Minimo 10 digitos',
            't_alterno.numeric' => 'Ingrese solo numeros',
        ];
    }
}
