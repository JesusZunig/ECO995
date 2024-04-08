<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HabilidadesRequest extends FormRequest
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
            'funcion_que_domina' => 'nullable|max:255',
            'equipo_que_maneja' => 'nullable|max:255',
            'software_que_maneja' => 'nullable|max:255',
            'Habilidad_que_maneja' => 'required|max:255',
        ];
    }

    public function messages()
    {
        return [
            'funcion_que_domina.max' => 'El dato no puede ser mayor a 255 caracteres.',
            'equipo_que_maneja.max' => 'El dato no puede ser mayor a 255 caracteres.',
            'software_que_maneja.max' => 'El dato no puede ser mayor a 255 caracteres.',
            'Habilidad_que_maneja.required' => 'Este dato es requerido.',
            'Habilidad_que_maneja.max' => 'El dato no puede ser mayor a 255 caracteres.',
        ];
    }
}
