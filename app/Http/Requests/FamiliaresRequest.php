<?php

namespace App\Http\Requests;

use App\Rules\selectVacio;
use Illuminate\Foundation\Http\FormRequest;
use App\Rules\ValidarSelect;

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
            /* 'parentesco' => new selectVacio, */
            'name' => 'required',
            'apellido_ma' => 'required',

            'estado' => ['required', new ValidarSelect],
            'municipio' => ['required', new ValidarSelect],
            'local' => ['required', new ValidarSelect],
            'colonia' => ['required', new ValidarSelect],
            'calle' => 'required|max:50',
            'n_exterior' => 'required',
            'n_interior' => 'max:10',
            'calle_1' => 'required|max:50',
            'calle_2' => 'max:50',
            'referencias_c' => 'required|max:100',
            'coordenadas_x' => ['required', 'regex:/^(1[4-9]|[2][0-9]|[3][0-2])\.\d{6,15}$/'],
            'coordenadas_y' => ['required', 'regex:/^-(8[6-9]|9[0-9]|10[0-9]|11[0-7])\.\d{6,15}$/'],
            'codigo_postal' => 'required|max:6|min:4',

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

            'estado.required' => 'El ESTADO en el que vive es requerido',
            'municipio.required' => 'El MUNICIPIO en el que vive es requerido',
            'local.required' => 'La LOCALIDAD en la que vive es requerida',
            'colonia.required' => 'La COLONIA en la que vive es requerida',
            'calle.required' => 'La CALLE donde vive es requerida',
            'calle.max' => 'Solo puede poner 50 caracteres',
            'n_exterior.required' => 'EL NUMERO EXTERIOR de su vivienda es requerido',
            'n_interior.max' => 'Maximo 10 caracteres',
            'calle_1.required' => 'Se requiere 1 calle aledaña a su domicilio',
            'calle_1.max' => 'Solo puede poner 50 caracteres',
            'calle_2.max' => 'Solo puede poner 50 caracteres',
            'referencias_c.required' => 'Referencias requeridas',
            'referencias_c.max' => 'Solo puede poner 100 caracteres',
            'coordenadas_x.required' => 'La Coordenada X es Requerida',
            'coordenadas_x.regex' => 'Debe iniciar entre 14 y 32 seguido de . y 6 entre 15 digitos.',
            'coordenadas_y.required' => 'la Coordenada Y es Requerida',
            'coordenadas_y.regex' => 'Debe iniciar entre -86 y -117 seguido de . y 6 entre 15 digitos.',
            'codigo_postal.required' => 'El Codigo Postal el Requerido',
            'codigo_postal.max' => 'Se requiere poner maximo 6 caracteres ',
            'codigo_postal.min' => 'Se requiere poner minimo 4 caracteres',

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
