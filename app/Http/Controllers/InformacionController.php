<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFamiliarRequest;
use App\Models\Docente;
use App\Models\Domicilio;
use App\Models\Familiar;
use App\Models\Formacion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InformacionController extends Controller
{
    public function index(): View
    {
        return view('informacion.docente');
    }

    public function datos(): JsonResponse
    {
        $docente = $this->docenteAutenticado();

        if (! $docente) {
            return response()->json([
                'datosPersonales' => [],
                'domicilios' => [],
                'familiares' => [],
                'formacion' => [],
            ]);
        }

        return response()->json([
            'datosPersonales' => $this->datosPersonales($docente),
            'domicilios' => $docente->domicilios()->orderBy('orden')->get(),
            'familiares' => $docente->familiares()->orderBy('id')->get(),
            'formacion' => $docente->formaciones()->orderBy('id')->get(),
        ]);
    }

    public function storeFamiliar(StoreFamiliarRequest $request): JsonResponse
    {
        $docente = $this->docenteAutenticado();

        if (! $docente) {
            return response()->json(['message' => 'No se encontró el docente autenticado.'], 404);
        }

        $familiar = $docente->familiares()->create($request->validated());

        return response()->json([
            'message' => 'Familiar registrado correctamente.',
            'data' => $familiar,
        ], 201);
    }

    public function destroyFamiliar(Familiar $familiar): JsonResponse
    {
        $this->autorizarRegistro($familiar);

        $familiar->delete();

        return response()->json(['message' => 'Familiar eliminado correctamente.']);
    }

    public function updateDatos(Request $request): JsonResponse
    {
        $docente = $this->docenteAutenticado();

        if (! $docente) {
            return response()->json(['message' => 'No se encontró el docente autenticado.'], 404);
        }

        $validated = $request->validate([
            'sexo' => ['nullable', 'in:M,F'],
            'fechaNacimiento' => ['nullable', 'date', 'before_or_equal:today'],
            'dni' => ['nullable', 'digits:8'],
            'telefonoFijo' => ['nullable', 'string', 'max:20'],
            'celular' => ['nullable', 'string', 'max:9'],
            'ruc' => ['nullable', 'digits:11'],
            'libMilitar' => ['nullable', 'string', 'max:20'],
            'brevete' => ['nullable', 'string', 'max:20'],
            'categoria' => ['nullable', 'in:PRINCIPAL,ASOCIADO,AUXILIAR,SIN_CATEGORIA'],
            'tieneVehiculo' => ['nullable', 'in:S,N'],
            'vehiculo' => ['nullable', 'array'],
            'vehiculo.modelo' => ['nullable', 'string', 'max:50'],
            'vehiculo.placa' => ['nullable', 'string', 'max:10'],
            'vehiculo.anio' => ['nullable', 'integer', 'between:1900,2099'],
            'vehiculo.color' => ['nullable', 'string', 'max:30'],
            'estadoCivil' => ['nullable', 'in:S,C,D,V,U'],
            'fechaMatrimonio' => ['nullable', 'date'],
            'grupoSanguineo' => ['nullable', 'in:A+,A-,B+,B-,AB+,AB-,O+,O-'],
            'email' => ['nullable', 'email', 'max:255'],
            'lugarNacimiento' => ['nullable', 'array'],
            'lugarNacimiento.pais' => ['nullable', 'string', 'max:30'],
            'lugarNacimiento.departamento' => ['nullable', 'string', 'max:50'],
            'lugarNacimiento.provincia' => ['nullable', 'string', 'max:50'],
            'lugarNacimiento.distrito' => ['nullable', 'string', 'max:50'],
            'lugarNacimiento.direccionExtranjera' => ['nullable', 'string', 'max:255'],
        ]);

        $lugarNacimiento = array_filter(
            (array) $request->input('lugarNacimiento', []),
            fn ($valor) => ! is_null($valor) && $valor !== ''
        );

        $vehiculo = array_filter(
            (array) $request->input('vehiculo', []),
            fn ($valor) => ! is_null($valor) && $valor !== ''
        );

        $docente->datos()->updateOrCreate(
            ['codDocente_fk' => $docente->codDocente_fk],
            [
                'sexo' => $validated['sexo'] ?? null,
                'fechaNacimiento' => $validated['fechaNacimiento'] ?? null,
                'dni' => $validated['dni'] ?? null,
                'telefonoFijo' => $validated['telefonoFijo'] ?? null,
                'celular' => $validated['celular'] ?? null,
                'ruc' => $validated['ruc'] ?? null,
                'libMilitar' => $validated['libMilitar'] ?? null,
                'brevete' => $validated['brevete'] ?? null,
                'categoria' => $validated['categoria'] ?? null,
                'tieneVehiculo' => $validated['tieneVehiculo'] ?? 'N',
                'vehiculo' => $vehiculo ?: null,
                'estadoCivil' => $validated['estadoCivil'] ?? null,
                'fechaMatrimonio' => $validated['fechaMatrimonio'] ?? null,
                'grupoSanguineo' => $validated['grupoSanguineo'] ?? null,
                'lugarNacimiento' => $lugarNacimiento ?: null,
            ]
        );

        if (! empty($validated['email'])) {
            $docente->update(['email' => $validated['email']]);
        }

        return response()->json(['message' => 'Datos personales actualizados correctamente.']);
    }

    public function updateFoto(Request $request): JsonResponse
    {
        $docente = $this->docenteAutenticado();

        if (! $docente) {
            return response()->json(['message' => 'No se encontró el docente autenticado.'], 404);
        }

        $validated = $request->validate([
            'foto' => [
                'required',
                'string',
                'max:1000000',
                'regex:/^data:image\/(png|jpe?g|webp);base64,[A-Za-z0-9+\/=]+$/',
            ],
        ], [
            'foto.regex' => 'La foto debe ser una imagen PNG, JPG o WEBP válida.',
        ]);

        $docente->datos()->updateOrCreate(
            ['codDocente_fk' => $docente->codDocente_fk],
            ['foto' => $validated['foto']]
        );

        return response()->json(['message' => 'Foto guardada correctamente.']);
    }

    public function storeDomicilio(Request $request): JsonResponse
    {
        $docente = $this->docenteAutenticado();

        if (! $docente) {
            return response()->json(['message' => 'No se encontró el docente autenticado.'], 404);
        }

        $validated = $request->validate([
            'orden' => ['nullable', 'integer', 'min:1'],
            'pais' => ['nullable', 'string', 'max:30'],
            'dirExtranjera' => ['nullable', 'string', 'max:255'],
            'departamento' => ['nullable', 'string', 'max:50'],
            'provincia' => ['nullable', 'string', 'max:50'],
            'distrito' => ['nullable', 'string', 'max:50'],
            'tipoVia' => ['nullable', 'string', 'max:2'],
            'nombreVia' => ['nullable', 'string', 'max:255'],
            'tipo' => ['nullable', 'string', 'max:1'],
            'numeroInmueble' => ['nullable', 'string', 'max:255'],
        ]);

        $ultimoOrden = $docente->domicilios()->max('orden') ?? 0;

        $domicilio = $docente->domicilios()->create([
            ...$validated,
            'orden' => $validated['orden'] ?? $ultimoOrden + 1,
        ]);

        return response()->json([
            'message' => 'Domicilio registrado correctamente.',
            'data' => $domicilio,
        ], 201);
    }

    public function destroyDomicilio(Domicilio $domicilio): JsonResponse
    {
        $this->autorizarRegistro($domicilio);

        $domicilio->delete();

        return response()->json(['message' => 'Domicilio eliminado correctamente.']);
    }

    public function storeFormacion(Request $request): JsonResponse
    {
        $docente = $this->docenteAutenticado();

        if (! $docente) {
            return response()->json(['message' => 'No se encontró el docente autenticado.'], 404);
        }

        $validated = $request->validate([
            'tipo' => ['required', 'string', 'in:PROFESIONAL,TECNICO,TECNOLOGO,POSTGRADO,BACHILLER,TECNICA,CURSO,DIPLOMADO,DOCTORADO,MAESTRIA,OTRO'],
            'pais' => ['nullable', 'string', 'max:30'],
            'universidad' => ['nullable', 'string', 'max:255'],
            'especialidad' => ['nullable', 'string', 'max:255'],
            'fechaInicio' => ['nullable', 'date'],
            'fechaFinal' => ['nullable', 'date', 'after_or_equal:fechaInicio'],
            'grado' => ['nullable', 'string', 'max:30'],
            'documento' => ['nullable', 'string', 'max:255'],
            'observacion' => ['nullable', 'string', 'max:255'],
        ]);

        $formacion = $docente->formaciones()->create($validated);

        return response()->json([
            'message' => 'Formación registrada correctamente.',
            'data' => $formacion,
        ], 201);
    }

    public function destroyFormacion(Formacion $formacion): JsonResponse
    {
        $this->autorizarRegistro($formacion);

        $formacion->delete();

        return response()->json(['message' => 'Formación eliminada correctamente.']);
    }

    private function docenteAutenticado(): ?Docente
    {
        $user = auth()->user();

        if (! $user) {
            return null;
        }

        return Docente::with(['domicilios', 'familiares', 'formaciones', 'datos'])
            ->where('codDocente_fk', $user->codAcceso)
            ->first();
    }

    /**
     * Evita que un docente elimine registros que no le pertenecen.
     */
    private function autorizarRegistro(Domicilio|Familiar|Formacion $registro): void
    {
        $docente = $this->docenteAutenticado();

        abort_unless($docente && $registro->codDocente_fk === $docente->codDocente_fk, 403);
    }

    private function datosPersonales(Docente $d): array
    {
        return [
            'nombre' => trim($d->apePaterno.' '.$d->apeMaterno.', '.$d->nombres),
            'sexo' => $d->datos?->sexo ?? $d->sexo,
            'fechaNacimiento' => ($d->datos?->fechaNacimiento ?? $d->fecNacimiento)?->format('Y-m-d'),
            'dni' => $d->datos?->dni,
            'telefonoFijo' => $d->datos?->telefonoFijo ?? $d->telefono,
            'celular' => $d->datos?->celular ?? $d->celular,
            'ruc' => $d->datos?->ruc,
            'libMilitar' => $d->datos?->libMilitar,
            'brevete' => $d->datos?->brevete,
            'categoria' => $d->datos?->categoria,
            'tieneVehiculo' => $d->datos?->tieneVehiculo,
            'vehiculo' => $d->datos?->vehiculo,
            'estadoCivil' => $d->datos?->estadoCivil,
            'fechaMatrimonio' => $d->datos?->fechaMatrimonio?->format('Y-m-d'),
            'grupoSanguineo' => $d->datos?->grupoSanguineo,
            'email' => $d->email,
            'lugarNacimiento' => $d->datos?->lugarNacimiento,
            'foto' => $d->datos?->foto,
        ];
    }
}
