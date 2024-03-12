<?php

namespace App\Http\Requests;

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
            'estado_salud'=>'required',
            'tipo_de_enfermedad'=>'required',
            'cual_enfermedad'=>'|max:40',
            'dep_practica'=>'required',
            'pasatiempo'=>'required|max:100',
            'meta_de_vida'=>'required|max:100',
        ];
    }
    public function messages()
    {
        return[
        'estado_salud.required' => 'Cual es su estado de salud.',
        'tipo_de_enfermedad.required' => 'Tiene alguna enfermedad.',
        'cual_enfermedad.max' => 'Máximo 40 cararteres.',
        'dep_practica.required' => 'que deporte practica.',
        'pasatiempo.required' => 'Cual es su pasatiempo',
        'meta_de_vida.required' => 'Meta de vida requerida',
        ];
    }
}
