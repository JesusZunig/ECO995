<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;
use App\Rules\ValidarSelect;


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
            'name' => 'required|max:50',
            'apellido_paterno' => 'max:50',
            'apellido_materno' => 'max:50',
            'fecha_de_nacimiento' => 'required|date',
            'estado_de_nacimiento' => ['required', new ValidarSelect],
            'nacionalidad' => ['required', new ValidarSelect],
            'sexo' => ['required', new ValidarSelect],
            'peso' => 'required|numeric|between:30,200',
            'estatura' => 'required|numeric|regex:/^([1-2]{1}(\.[0-9]{1,2})?)$/',
            'tipo_de_sangre' => ['required', new ValidarSelect],
            'vive_estado' => ['required', new ValidarSelect],
            'estado_civil' => ['required', new ValidarSelect],
            'indigena' => ['required', new ValidarSelect],
            'img_usuario' => 'file|mimes:jpg,jpeg,png|required',
        ];
    }
    public function messages()
    {
        return [
            'name.required' => 'El nombre es requerido.',
            'name.max' => 'El nombre no puede ser mayor a 50 caracteres.',

            'apellido_materno.max' => 'El apellido Materno no puede ser mayor a 50 caracteres.',

            'apellido_paterno.max' => 'El apellido Paterno no puede ser mayor a 50 caracteres.',

            'fecha_de_nacimiento.required' => 'Fecha de Nacimiento requerida',

            'estado_de_nacimiento.required' => 'Estado de Nacimiento requerida',

            'nacionalidad.required' => 'la Nacionalidad es Requerida',

            'sexo.required' => 'El sexo es requerido',

            'peso.required' => 'El Peso es requerido',
            'peso.numeric' => 'El Peso debe ser númerico',
            'peso.between' => 'El peso debe estar entre 30 y 200',


            'estatura.required' => 'la Estatura es requerido',
            'estatura.numeric' => 'la Estatura debe ser numerica',
            'estatura.regex' => 'La estatura debe estar entre 1.00 y 2.99',

            'tipo_de_sangre.required' => 'El Tipo de Sangre es requerido',

            'vive_estado.required' => 'Es necesario saber con quien vive',

            'estado_civil.required' => 'El estado civil es requerido',

            'indigena.required' => 'El Grupo Indigena es requerido',

            'img_usuario.required' => 'La Foto no puede estar Vacio o la extension es incorrecta',

        ];
    }
}
