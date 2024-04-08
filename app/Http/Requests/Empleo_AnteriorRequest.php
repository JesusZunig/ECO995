<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Empleo_AnteriorRequest extends FormRequest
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
            'fecha_inicio' => 'required',
            'fecha_terminacion' => 'required',
            'nombre_compania' => 'required|max:50',
            'tel_compania' => 'nullable|numeric|max_digits:10|min_digits:10',
            'd_compania' => 'nullable|max:50',
            'puesto' => 'required|max:50',
            'sueldo_inicial' => 'numeric|nullable|max_digits:10',
            'sueldo_final' => 'numeric|nullable|max_digits:10',
            'separacion' => 'nullable|max:255',
            'n_jefe' => 'required|max:100',
            'puesto_jefe' => 'nullable|max:100',
        ];
    }
    public function messages()
    {
        return [
            'fecha_inicio.required' => 'Se requiere poner la fecha cuando inició su trabajo',
            'fecha_terminacion.required' => 'Se requiere poner la fecha cuando terminó su trabajo',
            'nombre_compania.required' => 'Se requiere el nombre de la compañía',
            'nombre_compania.max' => 'El nombre de la compañía no puede exceder de 50 caracteres',
            //'tel_compania.required' => 'Se requiere el teléfono de la compañía',
            'tel_compania.numeric' => 'El teléfono de la compañía debe ser númerico',
            'tel_compania.max_digits' => 'El teléfono de la compañía debe ser máximo de 10 digitos',
            'tel_compania.min_digits' => 'El teléfono de la compañía debe ser mínimo de 10 digitos',
            'd_compania.max' => 'La dirección de la compañía no puede exceder de 50 caracteres',
            'puesto.required' => 'El puesto de trabajo es requerido',
            'puesto.max' => 'El puesto de trabajo no puede exceder de 50 caracteres',
            'sueldo_inicial.numeric' => 'El sueldo inicial debe ser númerico',
            'sueldo_inicial.max_digits' => 'El sueldo inicial no puede exceder de 10 digitos',
            'sueldo_final.numeric' => 'El sueldo final debe ser númerico',
            'sueldo_final.max_digits' => 'El sueldo final no puede exceder de 10 digitos',
            'separacion.max' => 'La separación no puede exceder de 255 caracteres',
            'n_jefe.required' => 'El nombre del jefe es requerido',
            'n_jefe.max' => 'El nombre del jefe no puede exceder de 100 caracteres',
            'puesto_jefe.max' => 'El puesto del jefe no puede exceder de 100 caracteres',
        ];
    }
}
