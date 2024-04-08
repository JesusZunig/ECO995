<?php

namespace App\Http\Requests;
use App\Rules\ValidarSelect;
use Illuminate\Foundation\Http\FormRequest;

class SaludRequest extends FormRequest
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
            'estado_salud' => ['required', new ValidarSelect],
            'tipo_de_enfermedad' => ['required', new ValidarSelect],
            'cual_enfermedad' => '|max:100',
            'dep_practica' =>  ['required', new ValidarSelect],
            'pasatiempo' => 'required|max:100',
            'meta_de_vida' => 'required|max:100',
        ];
    }
    public function messages()
    {
        return [
            'estado_salud.required' => 'Campo Obligatorio.',
            'tipo_de_enfermedad.required' => 'Campo Obligatorio.',
            'cual_enfermedad.max' => 'Máximo 100 cararteres.',
            'dep_practica.required' => 'Campo Obligatorio.',
            'pasatiempo.required' => 'Campo Obligatorio.',
            'meta_de_vida.required' => 'Campo Obligatorio.',
        ];
    }
}
