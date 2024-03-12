<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactoRequest extends FormRequest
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
            'celular' => 'required',
            't_casa'=> 'required',
            't_alterno'=> 'required',
            'email'=> 'required',
            'facebook'=> 'required',
        ];
    }
    public function messages()
    {
        return[
        'celular.required' => 'Número de Celular Requerido',
        't_casa.required' => 'Número Telefonico de casa Requerido',
        't_alterno' => 'Número Alterno Requerido',
        'email.required' => 'Email Personal Requerido',
        'Facebook.required' => 'Link de facebook requerido ',
        ];
    }
}
