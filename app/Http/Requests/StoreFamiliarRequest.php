<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreFamiliarRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'parentesco' => ['required', 'in:PADRE,MADRE,CONYUGE,HIJO,HERMANO,OTRO'],
            'fechaNacimiento' => ['required', 'date', 'before_or_equal:today'],
            'estadoCivil' => ['required', 'in:S,C,D,V'],
            'nivelEstudios' => ['required', 'in:PRIMARIA,SECUNDARIA,TECNICO,UNIVERSITARIO,POSGRADO'],
            'ocupacion' => ['required', 'in:DOCENTE,ESTUDIANTE,EMPLEADO,INDEPENDIENTE,HOGAR,OTRO'],
            'depende' => ['required', 'in:S,N'],
        ];
    }
}
