<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\ValidarSelect;

class ReferenciasPersonalesRequest extends FormRequest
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
            'parentesco' => ['required', new ValidarSelect],
            'nombre_p' => 'required|max:50',
            'domicilio_p' => 'nullable|max:100',
            'telefono_p' => 'required|numeric|max_digits:10|min_digits:10',
            'ocupacion_p' => 'nullable|max:255',
            'conocerlo' => 'required|numeric|between:1,100',
        ];
    }

    public function messages()
    {
        return [
            'nombre_p.required' => 'El nombre es requerido.',
            'nombre_p.max' => 'El nombre no puede ser mayor a 50 caracteres.',
            'domicilio_p.max' => 'La direccion no puede ser mayor a 100 caracteres.',
            'telefono_p.required' => 'El telefono es requerdo.',
            'telefono_p.numeric' => 'El telefono debe de ser numerico.',
            'telefono_p.max_digits' => 'El telefono no puede ser mayor a 10 digitos.',
            'telefono_p.min_digits' => 'El telefono no puede ser manor a 10 digitos.',
            'ocupacion_p.max' => 'La ocupacion no puede ser mayor a 255 caracteres.',
            'conocerlo.required' => 'El tiempo de conocerlo es requerido.',
            'conocerlo.numeric' => 'El tiempo de conocerlo debe de ser numerico.',
            'conocerlo.between' => 'El tiempo de conocerlo debe estar entre 1 a 100.',
        ];
    }
}
