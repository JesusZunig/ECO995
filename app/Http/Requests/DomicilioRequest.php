<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DomicilioRequest extends FormRequest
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
        'MuNa' => 'required',
        'localidad_de_nacimientos' =>'required',
        /* $domicilio->colonia = $request->colonia; */
        'calle' => 'required|max:50',
    /*  'n_interior' => 'required', */
        'n_exterior' => 'required|min:5',
        'calle_1' => 'required',
        'calle_2' => 'required',
        'referencias_c' => 'required',
        'coordenadas_x' => 'required|max:10|min:10',
        'coordenadas_y' => 'required|max:10|min:10',
        'codigo_postal' => 'required|max:5|min:5',
            //
        ];
    }
    public function messages()
    {
        return[
        'MuNa.required' => 'El municipio en el que vive es requerido',
        'localidad_de_nacimientos.required' =>'ESnecesario poner la lcalidad donde vive',
        /* $domicilio->colonia = $request->colonia; */
        'calle.required' => 'Se requiere poner la calle donde vive',
        'calle.max' => 'Solo puede poner 50 caracteres',
     /* 'n_interior.required' => 'required', */
        'n_exterior.required' => 'required',
        'n_exterior.min'=>'Minimo 5 caracteres',
        'calle_1.required' => 'Se requiere poner la calle donde vive',
        'calle_1.max' => 'Solo puede poner 50 caracteres',
        'calle_2.required' => 'Se requiere poner la calle donde vive',
        'calle_2.max' => 'Solo puede poner 50 caracteres',
        'referencias_c.required' => 'Referencias requeridas',
        'coordenadas_x.required' => 'Require poner las coredenadas ',
        'coordenadas_x.max' => 'Se requiere poner maximo 10 caracteres ',
        'coordenadas_x.min' => 'Se requiere poner maximo 10 caracteres',
        'coordenadas_y.required' => 'Require poner las coredenadas ',
        'coordenadas_y.max' => 'Se requiere poner maximo 10 caracteres ',
        'coordenadas_y.min' => 'Se requiere poner maximo 10 caracteres',
        'codigo_postal.required' => 'Se requiere 5 digitos para el codigo postal',  
        'codigo_postal.max' => 'Se requieren 5 digitos para el codigo postal',   

        ];
    }
}
