<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class alumnoRequest extends FormRequest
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
            'Nombre_Alumno' => 'required|max:50',
            'Telefono' => 'required|numeric|max_digits:10',
            'Correo' => 'nullable|max:50',
            'Nivel' => 'required',
            'Fecha_Inscripcion' => 'required|date|before_or_equal:today'
        ];
    }
    public function messages(): array
    {
        return [
            'Nombre_Alumno.required' => 'El campo Nombre del Alumno es obligatorio.',
            'Nombre_Alumno.max' => 'El campo Nombre del Alumno no debe exceder los 50 caracteres.',
            'Telefono.required' => 'El campo Teléfono es obligatorio.',
            'Telefono.numeric' => 'El campo Teléfono debe ser un número.',
            'Telefono.digits' => 'El campo Teléfono debe tener exactamente 10 dígitos.',
            'Correo.max' => 'El campo Correo no debe exceder los 50 caracteres.',
            'Nivel.required' => 'El campo Nivel es obligatorio.',
            'Fecha_Inscripcion.required' => 'El campo Fecha de Inscripción es obligatorio.',
            'Fecha_Inscripcion.before_or_equal' => 'La Fecha de Inscripción no puede ser posterior al día actual.'
        ];
    }
}
