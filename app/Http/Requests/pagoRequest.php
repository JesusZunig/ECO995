<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Alumno;
use Illuminate\Validation\Rule;
class pagoRequest extends FormRequest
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
        $alumno = Alumno::find($this->route('id'));
        //dd($alumno);
        return [
            'Folio' => 'required|max:10',
            //'fecha_pago' => 'required',

            'fecha_pago' => [
                'required',
                'date',
                'before_or_equal:today',
                function ($attribute, $value, $fail) use ($alumno) {
                    if ($alumno && $value < $alumno->Fecha_Inscripcion) {
                        $fail('No se puede registrar un pago antes de la fecha de inscripción del alumno.');
                    }
                }
            ],

            'Mes_pagado' => [
                'required',
                Rule::unique('pagos', 'Mes_pagado')
                    ->where('id_alumno', $this->route('id'))
                    ->where('Anio_pagado', $this->Anio_pagado),
            ],

            'Anio_pagado' => [
                'required',
                'integer',
                'min:2020',
                'max:' . now()->year,
            ],

            'Monto' => 'required|numeric|in:300',
            'Forma_pago' => 'required',
            'Quien_cobra' => 'required|max:50'
        ];
    }
    public function messages(): array
    {
        return [
            'Folio.required' => 'El campo Folio es obligatorio.',
            'Folio.max' => 'El campo Folio no debe exceder los 10 caracteres.',
            'fecha_pago.required' => 'El campo Fecha de Pago es obligatorio.',
            'fecha_pago.before_or_equal' => 'No puedes registrar pagos con fechas futuras.',
            'Mes_pagado.required' => 'El campo Mes Pagado es obligatorio.',
            'Mes_pagado.unique' => 'Este alumno ya tiene registrado un pago  este mes.',

            'Anio_pagado.required' => 'Debes indicar el año del pago.',
            'Anio_pagado.integer' => 'El año debe ser un número entero.',
            'Anio_pagado.min' => 'El año del pago no es válido.',
            'Anio_pagado.max' => 'No puedes registrar pagos de años futuros.',

            'Monto.required' => 'El campo Monto es obligatorio.',
            'Monto.numeric' => 'El campo Monto debe ser un número.',
            'Monto.in' => 'El campo Monto debe ser igual a 300.',
            'Forma_pago.required' => 'El campo Forma de Pago es obligatorio.',
            'Quien_cobra.required' => 'El campo Quien Cobra es obligatorio.',
            'Quien_cobra.max' => 'El campo Quien Cobra no debe exceder los 50 caracteres.'
        ];
    }
}
