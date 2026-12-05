<?php

namespace App\Http\Requests;

use App\Models\Acceso;
use App\Models\Mensaje;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

class StoreMensajeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Normaliza el código del destinatario a su forma canónica antes de validar.
     *
     * La colación de MariaDB no distingue mayúsculas de minúsculas, pero las
     * comparaciones en PHP sí. Guardar el código tal como está en la tabla
     * evita que un código escrito en minúsculas esquive la regla del autoenvío
     * o deje un mensaje que el destinatario no pueda abrir.
     */
    protected function prepareForValidation(): void
    {
        $destinatarios = $this->input('destinatarios', $this->input('destinatario'));

        if (is_string($destinatarios)) {
            $destinatarios = [$destinatarios];
        }

        if (! is_array($destinatarios)) {
            return;
        }

        $canonicos = collect($destinatarios)
            ->filter(fn ($codigo) => is_string($codigo) && trim($codigo) !== '')
            ->map(function (string $codigo): string {
                $codigo = trim($codigo);

                return Acceso::where('codAcceso', $codigo)->value('codAcceso')
                    ?? mb_strtoupper($codigo, 'UTF-8');
            })
            ->values()
            ->all();

        $this->merge([
            'destinatarios' => $canonicos,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Se conserva para aceptar formularios antiguos durante la transición.
            'destinatario' => ['nullable', 'string', 'max:9', $this->validarDestinatario()],
            'destinatarios' => ['required', 'array', 'min:1', 'max:20'],
            'destinatarios.*' => ['required', 'string', 'max:9', 'distinct:strict', $this->validarDestinatario()],
            'asunto' => ['nullable', 'string', 'max:'.Mensaje::ASUNTO_MAXIMO],
            'cuerpo' => ['required', 'string', 'max:'.Mensaje::CUERPO_MAXIMO],
            'adjuntos' => ['array', 'max:'.Mensaje::ADJUNTOS_MAXIMOS, self::reglaPesoTotal()],
            'adjuntos.*' => [
                'file',
                'mimes:'.implode(',', Mensaje::EXTENSIONES),
                'max:'.Mensaje::PESO_ARCHIVO_KB,
            ],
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
            'destinatarios.required' => 'Selecciona al menos un destinatario.',
            'destinatarios.array' => 'Los destinatarios no son válidos.',
            'destinatarios.min' => 'Selecciona al menos un destinatario.',
            'destinatarios.max' => 'Puedes seleccionar como máximo 20 destinatarios.',
            'destinatarios.*.required' => 'El destinatario no es válido.',
            'destinatarios.*.string' => 'El destinatario no es válido.',
            'destinatarios.*.max' => 'El código del destinatario no es válido.',
            'asunto.string' => 'El asunto no es válido.',
            'asunto.max' => sprintf('El asunto no debe superar los %d caracteres.', Mensaje::ASUNTO_MAXIMO),
            'cuerpo.required' => 'Escribe el mensaje.',
            'cuerpo.string' => 'El mensaje no es válido.',
            'cuerpo.max' => sprintf('El mensaje no debe superar los %d caracteres.', Mensaje::CUERPO_MAXIMO),
            'adjuntos.array' => 'Los adjuntos no son válidos.',
            'adjuntos.max' => sprintf('Puedes adjuntar como máximo %d archivos.', Mensaje::ADJUNTOS_MAXIMOS),
            'adjuntos.*.file' => 'Cada adjunto debe ser un archivo válido.',
            'adjuntos.*.mimes' => sprintf('Solo se permiten imágenes %s.', Mensaje::extensionesLegibles()),
            'adjuntos.*.max' => sprintf('Cada archivo debe pesar como máximo %d MB.', Mensaje::PESO_ARCHIVO_KB / 1024),
        ];
    }

    /**
     * Comprueba que el destinatario exista, esté activo y no sea uno mismo.
     */
    private function validarDestinatario(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            if (! is_string($value) || $value === '') {
                return;
            }

            if ($this->user() !== null && strcasecmp($value, $this->user()->codAcceso) === 0) {
                $fail('No puedes enviarte un mensaje a ti mismo.');

                return;
            }

            $existe = Acceso::where('codAcceso', $value)
                ->where('activo', true)
                ->exists();

            if (! $existe) {
                $fail('El destinatario no existe o está desactivado.');
            }
        };
    }

    /**
     * Regla del peso total de los adjuntos.
     *
     * Se expone como método estático para poder probarla por separado con
     * Validator::make, sin depender de los demás campos del formulario.
     */
    public static function reglaPesoTotal(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            if (! is_array($value)) {
                return;
            }

            $total = 0;

            foreach ($value as $archivo) {
                if ($archivo instanceof UploadedFile) {
                    $total += $archivo->getSize();
                }
            }

            if ($total > Mensaje::PESO_TOTAL_MB * 1024 * 1024) {
                $fail(sprintf('Los archivos no deben superar los %d MB en total.', Mensaje::PESO_TOTAL_MB));
            }
        };
    }
}
