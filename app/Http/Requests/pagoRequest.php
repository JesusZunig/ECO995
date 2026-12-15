<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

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
        return [
            'Folio' => 'required|max:10',
            'fecha_pago' => 'required',
            'Mes_pagado' => 'required',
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
            'Mes_pagado.required' => 'El campo Mes Pagado es obligatorio.',
            'Monto.required' => 'El campo Monto es obligatorio.',
            'Monto.numeric' => 'El campo Monto debe ser un número.',
            'Monto.in' => 'El campo Monto debe ser igual a 300.',
            'Forma_pago.required' => 'El campo Forma de Pago es obligatorio.',
            'Quien_cobra.required' => 'El campo Quien Cobra es obligatorio.',
            'Quien_cobra.max' => 'El campo Quien Cobra no debe exceder los 50 caracteres.'
        ];
    }
}
