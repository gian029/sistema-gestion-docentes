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

    /**
     * Mensajes de validación en español.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre no debe superar los 255 caracteres.',
            'parentesco.required' => 'Seleccione el parentesco.',
            'parentesco.in' => 'El parentesco seleccionado no es válido.',
            'fechaNacimiento.required' => 'La fecha de nacimiento es obligatoria.',
            'fechaNacimiento.date' => 'Ingrese una fecha de nacimiento válida.',
            'fechaNacimiento.before_or_equal' => 'La fecha de nacimiento no puede ser futura.',
            'estadoCivil.required' => 'Seleccione el estado civil.',
            'estadoCivil.in' => 'El estado civil seleccionado no es válido.',
            'nivelEstudios.required' => 'Seleccione el nivel de estudios.',
            'nivelEstudios.in' => 'El nivel de estudios seleccionado no es válido.',
            'ocupacion.required' => 'Seleccione la ocupación.',
            'ocupacion.in' => 'La ocupación seleccionada no es válida.',
            'depende.required' => 'Indique si el familiar depende del docente.',
            'depende.in' => 'La respuesta para "depende" no es válida.',
        ];
    }
}
