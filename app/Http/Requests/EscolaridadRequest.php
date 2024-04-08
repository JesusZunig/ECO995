<?php

namespace App\Http\Requests;

use App\Rules\selectVacio;
use Illuminate\Foundation\Http\FormRequest;

class EscolaridadRequest extends FormRequest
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
            'nivel_de_estudio' => new selectVacio,
            'proceso' => new selectVacio,
        ];
    }
    public function messages()
    {
        return [
            
        ];
    }
}
