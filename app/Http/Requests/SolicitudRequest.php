<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;


class SolicitudRequest extends FormRequest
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
            'name'=>'required|max:50',
            'apellido_materno'=>'nullable|max:50',
            'apellido_paterno'=>'nullable|max:50',
            'fecha_de_nacimiento'=>'required',
            /* 'enntidad_de_nacimiento' =>'required|max:100',
            'municipio_de_nacimiento'=>'required|max:100',
            'localidad_de_nacimiento'=>'required|max:100', */
            'nacionalidad'=>'nullable|max:100',
            'sexo'=>'required',
            'peso'=>'nullable|numeric|between:30,200',
            'estatura'=>'nullable|numeric|regex:/^([1-2]{1}(\.[0-9]{1,2})?)$/',
            'tipo_de_sangre'=>'required',
            'vive_estado'=>'required',
            'estado_civil'=>'required',
            'foto'=> File::types(['jpeg','png','jpg']),
        ];
    }
    public function messages()
    {
        return [
            'name.required' => 'El nombre es requerido.',
            'name.max' => 'El nombre no puede ser mayor a 50 caracteres.',
            'apellido_materno.nullable'=>'El apellido es requerido.',
            'fecha_de_nacimiento.required'=>'Fecha de Nacimiento requerida',
            'tipo_de_sangre.required'=>'El sangre es requerido',
            'sexo.required'=>'El sexo es requerido',
            'vive_estado.required'=>'Es necesario saber con quien vive',
            'estado_civil.required'=>'El estado civil es requerido',
        ];
    }
}
