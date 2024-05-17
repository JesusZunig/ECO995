<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;
use App\Rules\ValidarSelect;

class documentacionRequest extends FormRequest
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

        $reglas = [
            'folio_ine' => 'required|max:10',
            'Idciu_ine' => 'required|max:13',
            'afore' => 'max:11',
            'curp' => 'required|max:18',
            'rfc_sin_homoclave' => 'required|max:10',
            'homoclave_rfc' => 'max:3',
            'seguro_social' => 'max:20',
            'no_pasaporte' => 'max:15',
            'tiene_licencia' => ['required', new ValidarSelect],
            'img_ine' => ['required', File::types(['jpeg', 'png', 'jpg', 'pdf'])],
            'img_ine_rev' => ['required', File::types(['jpeg', 'png', 'jpg', 'pdf'])],
            'img_curp' => ['required', File::types(['jpeg', 'png', 'jpg', 'pdf'])],
            'extranjero_documento' => 'max:255',
        ];
        $tiene = $this->input('sexo'); // si hombre
        if ($tiene == "Masculino") {
            $reglas['cartilla_militar'] = 'required|max:10';
            $reglas['img_cartilla_militar'] = ['required', File::types(['jpeg', 'png', 'jpg', 'pdf'])];
        } else {
            $this->merge(['cartilla_militar' => '', 'img_cartilla_militar' => '']);
        }

        $licencia = $this->input('tiene_licencia'); // si tiene licencia
        if ($licencia == "SI") {
            $reglas['tipo_licencia'] = new ValidarSelect;
            $reglas['FecVenLic'] = 'required';
        } else {
            $this->merge(['tipo_licencia' => '', 'FecVenLic' => NULL]);
        }
        return $reglas;
    }
    public function messages()
    {
        return [
            'folio_ine.required' => 'Folio de INE (CIC) es requerido',
            'folio_ine.max' => 'El Folio de INE (CIC) no puede ser mayor a 10 caracteres.',

            'Idciu_ine.required' => 'Identificador Ciudadano de INE requerido',
            'Idciu_ine.max' => 'El Identificador Ciudadano de INE no puede ser mayor a 13 caracteres.',

            'afore.max' => 'la Afore no puede ser mayor a 11 caracteres.',

            'curp.required' => 'CURP requerida.',
            'curp.max' => 'La CURP no puede ser mayor a 18 caracteres.',

            'rfc_sin_homoclave.required' => 'Se requiere RFC sin homoclave',
            'rfc_sin_homoclave.max' => 'El RFC no puede ser mayor a 10 caracteres',

            'homoclave_rfc.max' => 'La Homoclave no puede ser mayor a 3 caracteres',

            'seguro_social.max' => 'El No. de Seguridad Social no puede ser mayor a 20 caracteres',

            'cartilla_militar.required' => 'Se requiere la Cartilla Militar',
            'cartilla_militar.max' => 'La Matricula no puede ser mayor  a 10 caracteres.',

            'no_pasaporte.max' => 'El Numero de Pasaporte no puede ser mayor a 20 caracteres',

            'tiene_licencia.required' => 'Se requiere saber si cuenta con licencia de Manejo',
            'FecVenLic.required' => 'Se requiere saber la fecha de vencimiento de la licencia',

            'img_ine.required' => 'Se requiere la imagen de su INE en archivo jpeg, png o jpg',
            'img_ine_rev.required' => 'Se requiere la imagen del Reverso de su INE en archivo jpeg, png o jpg',
            'img_curp.required' => 'Se requiere la imagen de su curp en archivo jpeg, png o jpg',
            'img_cartilla_militar.required' => 'Se requiere la imagen de su cartilla militar en archivo jpeg, png 0 jpg',

            'extranjero_documento.max' => 'No puede exceder de 255 caracteres.'
        ];
    }
}
