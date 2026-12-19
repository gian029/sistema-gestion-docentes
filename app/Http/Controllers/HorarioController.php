<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Docente;
use App\Models\Horario;
use App\Models\Matricula;
use App\Models\Semestre;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HorarioController extends Controller
{
    public function index(): View
    {
        return view('horario.docente');
    }

    public function horarios(Request $request): JsonResponse
    {
        $docente = $this->docenteAutenticado();

        if (! $docente) {
            return response()->json([]);
        }

        $numeroDocente = $this->numeroDocente($docente);

        if ($numeroDocente === null) {
            return response()->json([]);
        }

        $query = Horario::where('codDocente', $numeroDocente);

        if ($request && $request->filled('semestre')) {
            $query->where('semestre', $request->integer('semestre'));
        }

        if ($request && $request->filled('codCurso')) {
            $query->where('codCurso', $request->string('codCurso'));
        }

        return response()->json($query->orderBy('semestre')->orderBy('dia')->orderBy('hora')->get());
    }

    /** Fechas de los semestres que aparecen en el horario del docente. */
    public function semestres(): JsonResponse
    {
        $docente = $this->docenteAutenticado();
        $numeroDocente = $docente ? $this->numeroDocente($docente) : null;

        if ($numeroDocente === null) {
            return response()->json([]);
        }

        $codigos = Horario::where('codDocente', $numeroDocente)
            ->distinct()
            ->pluck('semestre')
            ->map(fn ($codigo) => (string) $codigo);

        $semestres = Semestre::whereIn('codPeriodo', $codigos)
            ->orderByDesc('codPeriodo')
            ->get()
            ->map(fn (Semestre $semestre) => [
                'codPeriodo' => (string) $semestre->codPeriodo,
                'fecInicio' => $semestre->fecInicio?->format('Y-m-d'),
                'fecFinal' => $semestre->fecFinal?->format('Y-m-d'),
                'periodoActual' => $semestre->periodoActual,
            ]);

        return response()->json($semestres->values());
    }

    public function alumnos(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'semestre' => ['required', 'integer'],
            'codCurso' => ['required', 'string'],
            'secCurso' => ['required', 'string'],
        ]);

        $docente = $this->docenteAutenticado();

        if (! $docente) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        // Horario.codDocente guarda el número sin el prefijo D del acceso.
        $codDocente = $this->numeroDocente($docente);

        if ($codDocente === null) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        $horario = Horario::where('semestre', $validated['semestre'])
            ->where('codCurso', $validated['codCurso'])
            ->where('secCurso', $validated['secCurso'])
            ->where('codDocente', $codDocente)
            ->first();

        // Sin esta comprobación cualquier docente podía pedir alumnos de una
        // sección ajena cambiando los parámetros de la URL (IDOR).
        if (! $horario) {
            return response()->json(['message' => 'No tienes acceso a los alumnos de esta sección.'], 403);
        }

        $matriculas = Matricula::where('semestre', $validated['semestre'])
            ->where('codCurso', $validated['codCurso'])
            ->where('secCurso', $validated['secCurso'])
            ->pluck('codAlumno_fk');

        $alumnos = Alumno::with('datos')
            ->whereIn('codAlumno_fk', $matriculas)
            ->orderBy('apePaterno')
            ->orderBy('apeMaterno')
            ->get()
            ->map(fn (Alumno $a) => [
                'cod' => $a->codAlumno_fk,
                'apellidos' => trim($a->apePaterno.' '.$a->apeMaterno),
                'nombres' => $a->nombres,
                'condicion' => $a->datos?->condicion,
                'especialidad' => $a->especialidad,
                'email' => $a->email,
            ]);

        return response()->json([
            'codCurso' => $validated['codCurso'],
            'secCurso' => $validated['secCurso'],
            'codAula' => $horario->codAula,
            'semestre' => $validated['semestre'],
            'alumnos' => $alumnos,
        ]);
    }

    private function numeroDocente(Docente $docente): ?int
    {
        $codigo = (string) $docente->codDocente_fk;
        $numero = strlen($codigo) > 1 ? substr($codigo, 1) : '';

        return ctype_digit($numero) ? (int) $numero : null;
    }

    private function docenteAutenticado(): ?Docente
    {
        $user = auth()->user();

        if (! $user) {
            return null;
        }

        return Docente::with('datos')->where('codDocente_fk', $user->codAcceso)
            ->first();
    }
}
