<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EscolaridadRequest extends FormRequest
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
            'nivel_de_estudio'=>'required',
            'proceso'=>'required',
            'nombre_escuela'=>'required',
            'direccion_escuela'=>'required',
            'fecha_inicio_escuela'=>'required',
            //
        ];
    }
    public function messages()
    {
        return[
        'nivel_de_estudio.required' => 'Nivel de estudios requerido',
        'proceso.required' => 'Proceso en que se encuentra requerido',
        'nombre_escuela.required' => 'Nombre de la escuela requerido',
        'direccion_escuela.required' => 'Dirección de la escuela requerido',
        'fecha_inicio_escuela.required' => 'Fecha de Inicio requerida',
        ];
    }
}
