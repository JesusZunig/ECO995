<?php

namespace App\Http\Requests;

use App\Rules\selectVacio;
use Illuminate\Foundation\Http\FormRequest;

class FamiliaresRequest extends FormRequest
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
            'parentesco' => new selectVacio,
            'name' => 'required',
            'apellido_ma' => 'required',

            'Entidad_de_nacimiento' => 'required',
            'MuNa' => 'required',
            'localidad_de_nacimientos' => 'required',
            'calle' => 'required|max:50',
            'n_interior' => 'nullable|number',
            'n_exterior' => 'required|number',
            'calle_1' => 'required',
            'coordenadas_x' => ['nullable', 'regex:/^(1[4-9]|[2][0-9]|[3][0-2])\.\d{6}$/'],
            'coordenadas_y' => ['nullable', 'regex:/^(1[4-9]|[2][0-9]|[3][0-2])\.\d{6}$/'],
            'codigo_postal' => 'nullable|max:5|min:5',

            'celular' => 'required|max_digits:10|min_digits:10|numeric',
            't_casa' => 'nullable|max_digits:10|min_digits:10|numeric',
            't_alterno' => 'nullable|max_digits:10|min_digits:10|numeric',
        ];
    }
    public function messages()
    {
        return [
            'name.required' => 'Este campo es obligatorio',
            'apellido_ma.required' => 'Este campo es obligatorio',

            'Entidad_de_nacimiento.required' => 'Este campo es obligatorio',
            'MuNa.required' => 'Este campo es obligatorio',
            'localidad_de_nacimientos.required' => 'Este campo es obligatorio',
            'calle.required' => 'Este campo es obligatorio',
            'n_interior.number' => 'Ingrese solo numeros',
            'n_exterior.number' => 'Ingrese solo numeros',
            'calle_1.required' => 'Este campo es obligatorio',
            'coordenadas_x.regex' => 'Debe iniciar entre 14 y 32 seguido de . y 6 digitos.',
            'coordenadas_y.regex' => 'Debe iniciar entre -86 y -117 seguido de . y 6 digitos.',
            'codigo_postal.max' => 'Maximo 5 numeros',
            'codigo_postal.,im' => 'Mionimo 5 numeros',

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
