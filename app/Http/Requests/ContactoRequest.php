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
            'email' => 'nullable|email',
            'facebook' => 'nullable|max:50',
            'instagram' => 'nullable|max:50',
            'twitter' => 'nullable|max:50'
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
            'email.email' => 'No cumple con el formato',
            'facebook.max' => 'La cuenta no puede ser mayor a 50 caracteres.',
            'twitter.max' => 'La cuenta no puede ser mayor a 50 caracteres.',
            'instagram.max' => 'La cuenta no puede ser mayor a 50 caracteres.',
        ];
    }
}
