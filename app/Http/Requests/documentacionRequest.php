<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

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
            'folio_ine'=>'required|max:9',
            'afore'=>'required|max:11',
            'curp'=>'required|max:18',
            'rfc_sin_homoclave'=>'required|max:10',
            'homoclave_rfc'=>'required|max:3',
            'seguro_social'=>'required|max:10 ',
            'cartilla_militar'=>'required',
         /*    'no_pasaporte'=>'required|max:8', */
            'tiene_licencia'=>'required',
          /*   'img_ine'=> 'required|image|mimes:jpeg,png,jpg,pdf',
            'img_curp'=> 'required|image|mimes:jpeg,png,jpg,pdf',
            'img_cartilla_militar'=> 'required|image|mimes:jpeg,png,jpg,pdf', */
        ];
    }
    public function messages()
    {
        return[
        'folio_ine.required' => 'Folio de ine requerido despues de idmex.',
        'folio_ine.max' => 'El folio no puede ser mayor a caracteres.',
        'afore.required' => 'N.o. de AFORE requerido.',
        'afore.max' => 'El N.O. no puede ser mayor a 11 caracteres.',
        'curp.required' => 'CURP requerida.',
        'curp.max' => 'La CURP no puede ser mayor a 18 caracteres.',
        'rfc_sin_homoclave.required'=>'Se requiere el N.o de RFC sin homoclave',
        'rfc_sin_homoclave.max'=>'El RFC no puede ser mayor a 10 caracteres',
        'homoclave_rfc.required'=>'Se requiere el N.o de RFC sin homoclave',
        'homoclave_rfc.max'=>'La Homoclave no puede ser mayor a 3 caracteres',
        'seguro_social.required'=>'Se requiere el N.o de seguro social',
        'rfc_sin_homoclave.max'=>'El N.o de seguro social no puede ser mayor a 10 caracteres',
        'cartilla_militar.required'=>'Se requiere el N.o de Cartilla Militar',
      /*   'no_pasaporte.required'=>'Se requiere el N.o del Pasaporte',
        'no_pasaporte.max'=>'El N.o de pasaporte no puede ser mayor a 8 caracteres', */
        'tiene_licencia.required'=>'Se requiere saber si cuenta con licencia',
   /*      'img_ine.required'=> 'Se requiere la imagen de su ine en archivo jpeg,png,jpg o pdf',
        'img_curp.required'=> 'Se requiere la imagen de su curp en archivo jpeg,png,jpg o pdf',
        'img_cartilla_militar.required'=> 'Se requiere la imagen de su cartilla militar en archivo jpeg,png,jpg o pdf', */

        
        ];
    }
}
