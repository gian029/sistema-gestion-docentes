<?php

namespace App\Http\Requests;

use App\Models\Acceso;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * El nombre de un docente solo lo puede cambiar el administrador, así que
     * para el rol 'D' ni siquiera se valida: al no formar parte de los datos
     * validados, una petición manipulada tampoco puede modificarlo.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $reglas = [
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(Acceso::class)->ignore($this->user()->codAcceso, 'codAcceso'),
            ],
        ];

        if (! $this->user()->esDocente()) {
            $reglas['name'] = ['required', 'string', 'max:255'];
        }

        return $reglas;
    }
}
