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
            'fecha_inicio'=>'required',
            'fecha_terminacion'=>'required',
            'nombre_compania'=>'required',
            'tel_compania'=>'required',
            'd_compania'=>'required',
            'puesto'=>'required',
            'sueldo_inicial'=>'required',
            'sueldo_final'=>'required',
            'separacion'=>'required',
            'n_jefe'=>'required',
            'puesto_jefe'=>'required',
            //
        ];
    }
    public function messages()
    {
        return[
            'fecha_inicio.required' => 'Se requiere poner la fecha cuando inició su trabajo',
            'fecha_terminacion.required' => 'Se requiere poner la fecha cuando terminó su trabajo',
            'nombre_compania.required' => 'Se requiere el nombre de la compañía',
            'tel_compania.required' => 'Se requiere el teléfono de la compañía',
            'd_compania.required' => 'Se requiere la dirección de la compañía',
            'puesto.required' => 'Se requiere especificar el puesto de trabajo',
            'sueldo_inicial.required' => 'Se requiere especificar el sueldo inicial',
            'sueldo_final.required' => 'Se requiere especificar el sueldo final',
            'separacion.required' => 'Se requiere especificar la causa de la separación',
            'n_jefe.required' => 'Se requiere especificar el nombre del jefe',
            'puesto_jefe.required' => 'Se requiere especificar el puesto del jefe',
             ];
    }
}
