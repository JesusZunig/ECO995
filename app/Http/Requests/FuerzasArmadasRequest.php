<?php

namespace App\Http\Requests;

use App\Rules\ValidarSelect;
use Illuminate\Foundation\Http\FormRequest;

class FuerzasArmadasRequest extends FormRequest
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
            'Institucion' => ['required', new ValidarSelect],
            'Grado' => 'required',
            'Antig' => 'required|numeric|between:1,50',
            'Arm_Serv' => 'nullable|max:100',
            'motivBaja' => 'required|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'Institucion.required' => 'Seleccione la institucion.',
            'Grado.required' => 'El grado es requerido.',
            'Antig.required' => 'El antiguedad es requerida.',
            'Antig.numeric' => 'Campo numerico.',
            'Antig.between' => 'La antiguedad debe de estar entre 1 a 50 años.',
            'Arm_Serv.max' => 'Armas/Servicio no puede ser mayor a 100 caracteres.',
            'motivBaja.required' => 'Motivo de baja es requerida.',
            'motivBaja.max' => 'Motivo de baja no puede ser mayor a 255 caracteres.',
        ];
    }
}
