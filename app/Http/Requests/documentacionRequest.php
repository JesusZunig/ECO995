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
        return [
            'folio_ine' => 'required|max:10',
            'Idciu_ine' => 'required|max:13',
            'afore' => 'max:11',
            'curp' => 'required|max:18',
            'rfc_sin_homoclave' => 'required|max:10',
            'homoclave_rfc' => 'max:3',
            'seguro_social' => 'max:20',
            'cartilla_militar' => 'required|max:10',
            'no_pasaporte' => 'max:15',
            'tiene_licencia' => ['required', new ValidarSelect],
            'tipo_licencia' => new ValidarSelect,
            'img_ine' => ['required', File::types(['jpeg', 'png', 'jpg'])],
            'img_ine_rev' => 'required|image|mimes:jpeg,png,jpg',
            'img_curp' => 'required|image|mimes:jpeg,png,jpg',
            'img_cartilla_militar' => 'required|image|mimes:jpeg,png,jpg',
        ];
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

            'img_ine.required' => 'Se requiere la imagen de su INE en archivo jpeg, png o jpg',
            'img_ine_rev.required' => 'Se requiere la imagen del Reverso de su INE en archivo jpeg, png o jpg',
            'img_curp.required' => 'Se requiere la imagen de su curp en archivo jpeg, png o jpg',
            'img_cartilla_militar.required' => 'Se requiere la imagen de su cartilla militar en archivo jpeg, png 0 jpg',

        ];
    }
}
