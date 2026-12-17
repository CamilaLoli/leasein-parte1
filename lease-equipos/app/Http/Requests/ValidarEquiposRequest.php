<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ValidarEquiposRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {   // no hay login
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'codigos' => ['required', 'array', 'min:1', 'max:1000'],
            'codigos.*' => ['required', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'codigos.required' => 'Envía al menos un código.',
            'codigos.array' => '"codigos" debe ser una lista.',
            'codigos.max' => 'Puedes validar como máximo 1000 códigos a la vez.',
        ];
    }
}
