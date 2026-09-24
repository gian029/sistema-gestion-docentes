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
        $familiar->delete();

        return response()->json(['message' => 'Familiar eliminado correctamente.']);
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
            'tipo' => ['required', 'string', 'in:PROFESIONAL,POSTGRADO,BACHILLER,TECNICA,CURSO,DIPLOMADO,DOCTORADO,MAESTRIA,OTRO'],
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
        ];
    }
}
